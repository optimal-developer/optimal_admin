<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Ramsey\Uuid\Uuid;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['login', 'register', 'validateOrRefreshToken']]);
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

        $user = Member::where('phone_number', $request->phone)->first();
        if (! $user) {
            return response()->json(['message' => 'No telepon atau password salah'], 422);
        }

        if ($user->is_active == 0) {
            return response()->json(['message' => 'Akun anda belum diaktifkan'], 422);
        } else {
            if (! $token = Auth::guard('api')->attempt($credentials)) {
                return response()->json(['message' => 'No telepon atau password salah'], 422);
            } else {
                $user->update(['last_login' => now()]);
                return $this->respondWithToken($token, 'Login berhasil.');
            }
        }
    }

    public function register(Request $request)
    {

        $validate = Validator::make($request->all(), [
            'fullname' => 'required|string',
            'phone' => 'required|string|unique:members,phone_number',
            'password' => 'required|string|min:6',
            'institution' => 'required|exists:institutions,id',
            'major' => 'required|exists:majors,id',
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
            'last_login' => now(),
            'is_active' => 1, // Set to active by default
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

    public function validateOrRefreshToken(Request $request)
    {
        try {
            // Check if a token is present and valid
            if (! $user = JWTAuth::parseToken()->authenticate()) {
                return response()->json(['status' => 'error', 'message' => 'User not found'], 404);
            }

            // If we reach here, the token is valid
            return response()->json(['status' => 'success', 'message' => 'Token is valid'], 200);
        } catch (TokenExpiredException $e) {
            // Token is expired, let's try to refresh it
            try {
                $refreshedToken = JWTAuth::refresh(JWTAuth::getToken());
                $user = JWTAuth::setToken($refreshedToken)->toUser(); // Get user from the new token

                return $this->respondWithToken($refreshedToken, 'Token berhasil diperbarui.', $user);
            } catch (JWTException $e) {
                // Refresh failed (e.g., refresh TTL expired)
                return response()->json(['status' => 'error', 'message' => 'Token tidak bisa diperbarui, silahkan login kembali.'], 401);
            }
        } catch (JWTException $e) {
            // Token is invalid for other reasons (e.g., malformed)
            return response()->json(['status' => 'error', 'message' => 'Token tidak valid, silahkan login kembali.'], 401);
        }
    }

    protected function respondWithToken($token, $message = 'Terimakasih telah mendaftar sebagai member Optimal.', $user = null)
    {
        if (!$user) {
            $user = Auth::guard('api')->user();
        }
        return response()->json([
            'message' => $message,
            'status' => 'success',
            'code' => 200,
            'token' => $token,
            'expires_in' => JWTAuth::factory()->getTTL() * 60,
            'user' => $user ? $user->only('id', 'slug', 'full_name', 'phone_number', 'institution', 'major', 'position', 'is_active') : null,
        ], 200);
    }
}
