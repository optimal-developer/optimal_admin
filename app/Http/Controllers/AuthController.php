<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Ramsey\Uuid\Uuid;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['login', 'register']]);
    }

    public function login(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'phone' => 'required|string',
            'password' => 'required|string',
        ], [
            'phone.required' => 'Nomor Telepon wajib diisi',
            'password.required' => 'Password wajib diisi',
        ], [
            'phone' => 'Nomor Telepon',
            'password' => 'Password',
        ]);

        if ($validate->fails()) {
            $err = [];
            $i = 0;
            foreach ($validate->errors() as $error) {
                $err[$i] = $error;
                $i++;
            }

            return response()->json(['message' => $err], 422);
        }

        $credentials = [
            'phone_number' => $request->phone,
            'password' => $request->password,
        ];

        if (! $token = Auth::guard('api')->attempt($credentials)) {
            return response()->json(['message' => 'No telepon atau password salah'], 401);
        }

        return response()->json($this->respondWithToken($token), 200);
    }

    public function register(Request $request)
    {

        $validate = Validator::make($request->all(), [
            'fullname' => 'required|string',
            'phone' => 'required|string|unique:p_members,phone_number',
            'password' => 'required|string|min:6',
            'institution' => 'required|exists:p_institutions,id',
            'major' => 'required|exists:p_majors,id',
            'position' => 'required|string',
            'aggreement' => 'required|string',
        ], [
            'fullname.required' => 'Nama Lengkap wajib diisi',
            'phone.required' => 'Nomor Telepon wajib diisi',
            'phone.unique' => 'Nomor Telepon sudah terdaftar',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 6 karakter',
            'institution.required' => 'Kampus/Institusi wajib diisi',
            'major.required' => 'Jurusan wajib diisi',
            'position.required' => 'Jabatan wajib diisi',
            'aggreement.required' => 'Kebijakan Privasi wajib diceklis',
        ], [
            'fullname' => 'Nama Lengkap',
            'phone' => 'Nomor Telepon',
            'password' => 'Password',
            'institution' => 'Kampus/Institusi',
            'major' => 'Jurusan',
            'position' => 'Jabatan',
            'aggreement' => 'Kebijakan Privasi',
        ]);
        if ($validate->stopOnFirstFailure()->fails()) {

            return response()->json(['message' => $validate->errors()->first()], 422);
        }

        $member = Member::create([
            'slug' => Uuid::uuid4()->toString(),
            'full_name' => $request->fullname,
            'phone_number' => $request->phone,
            'password' => $request->password, // The model hashes this automatically
            'institution_id' => $request->institution,
            'major_id' => $request->major,
            'position' => $request->position,
        ]);

        // Directly login the new member and get the token
        $token = Auth::guard('api')->login($member);

        return $this->respondWithToken($token);
    }

    public function me()
    {
        return response()->json(Auth::guard('api')->user(), 200);
    }

    public function logout()
    {
        Auth::guard('api')->logout();

        // Optionally, delete the token from the database
        auth('api')->user()->tokens()->delete();

        return response()->json(['message' => 'Silahkan login kembali untuk masuk'], 200);
    }

    public function refresh()
    {

        try {
            $token = JWTAuth::getToken();
            $newToken = JWTAuth::refresh($token);

            return $this->respondWithToken($newToken);
        } catch (\Tymon\JWTAuth\Exceptions\TokenBlacklistedException $e) {
            return response()->json(['message' => 'Token tidak valid atau sudah kadaluarsa'], 401);
        } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    protected function respondWithToken($token)
    {
        return response()->json([
            'message' => 'Terimakasih telah mendaftar sebagai member Optimal.',
            'status' => 'success',
            'code' => 200,
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => JWTAuth::factory()->getTTL() * 60,
            'user' => Auth::guard('api')->user()->only('slug', 'full_name', 'phone_number', 'institution', 'major', 'position', 'is_active'),
        ]);
    }
}
