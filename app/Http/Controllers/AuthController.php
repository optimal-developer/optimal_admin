<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Ramsey\Uuid\Uuid;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    protected $middleware = [];

    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['login', 'register']]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'phone' => 'required|exists:p_members,phone_number',
            'password' => 'required',
        ]);

        $credentials = [
            'phone_number' => $request->phone,
            'password' => $request->password,
        ];

        if (! $token = Auth::guard('api')->attempt($credentials)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return $this->respondWithToken($token);
    }

    public function register(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|max:255',
            'phone' => 'required|string|unique:p_members,phone_number',
            'password' => 'required|string|min:6',
            'institution' => 'required',
            'major' => 'required',
            'position' => 'required',
            'aggreement' => 'required|accepted',
        ]);

        $member = Member::create([
            'slug' => Uuid::uuid4()->toString(),
            'full_name' => $request->fullname,
            'phone_number' => $request->phone,
            'password' => $request->password,
            'institution_id' => $request->institution,
            'major_id' => $request->major,
            'position' => $request->position,
        ]);

        return $this->login($request);
    }

    public function refreshToken()
    {
        $token = JWTAuth::getToken();
        $newToken = JWTAuth::refresh($token);

        return $this->respondWithToken($newToken);
    }

    public function me()
    {
        return response()->json(Auth::guard('api')->user());
    }

    public function logout()
    {
        Auth::guard('api')->logout();

        return response()->json([
            'message' => 'Logout successful',
        ]);
    }

    protected function respondWithToken($token)
    {
        $ttl = JWTAuth::factory()->getTTL();

        return response()->json([
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => $ttl,
            'user' => Auth::guard('api')->user(),
        ]);
    }
}
