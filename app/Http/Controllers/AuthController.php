<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Ramsey\Uuid\Uuid;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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

        $check = \App\Models\Member::where('phone_number', '=', $request->phone)->first();
        if (! $check) {
            return response()->json([
                'message' => 'User not found',
            ], 404);
        } else {
            if (! Hash::check($request->password, $check->password)) {
                return response()->json([
                    'message' => 'Password is incorrect',
                ], 400);
            }
            $credentials = [
                'phone_number' => $request->phone,
                'password' => $request->password,
            ];

            if (! $token = Auth::attempt($credentials)) {
                return response()->json([
                    'message' => 'Login failed',
                ], 401);
            } else {
                return response()->json([
                    'message' => 'Login successful',
                    'token' => $token,
                    'user' => [
                        'slug' => $check->slug,
                        'full_name' => $check->full_name,
                        'phone_number' => $check->phone_number,
                        'institution' => $check->institution,
                        'major' => $check->major,
                        'position' => $check->position,
                    ],
                ], 200);

            }

        }

    }

    public function register(Request $request, Response $response)
    {

        if ($request->aggreement == 'false') {
            return response()->json([
                'message' => 'Aggreement is required',
            ], 400);
        }
        $validate = \App\Models\Member::where('phone_number', '=', $request->phone)->first();
        if (! $validate) {

            $user = new \App\Models\Member;
            $user->slug = Uuid::uuid4()->toString();
            $user->full_name = $request->fullname;
            $user->password = Hash::make($request->password);
            $user->phone_number = $request->phone;
            $user->institution = $request->institution;
            $user->major = $request->major;
            $user->position = $request->position;
            $user->save();

            if ($user) {
                return $this->login($request);
            } else {
                return response()->json([
                    'message' => 'Register failed',
                ]);
            }
        } else {
            return $this->login($request);
        }

    }

    public function refresh()
    {
        return $this->respondWithToken(Auth::refresh());
    }

    public function me()
    {
        return response()->json(Auth::user());
    }

    public function logout()
    {
        Auth::logout();

        return response()->json([
            'message' => 'Logout successful',
        ]);
    }

    protected function respondWithToken($token)
    {
        return response()->json([
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => Auth::factory()->getTTL() * 60,
        ]);
    }
}
