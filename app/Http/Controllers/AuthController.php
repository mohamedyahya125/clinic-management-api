<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = $request->user();
        $validated = $request->validated();
        $user->update($validated);
        return response()->json([
            'message' => 'تم تعديل البيانات ',
            'user' => $user
        ], 200);
    }
    public function register(RegisterRequest $request)
    {
        $validated =  $request->validated();
        $hash = Hash::make($validated['password']);
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'specialty' => $validated['specialty'] ?? null,
            'password' => $hash
        ]);
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'user' => $user,
            'token' => $token

        ], 201);
    }
    public function login(LoginRequest $request)
    {
        $logindata = $request->validated();
        $user = User::where('email', $logindata['email'])->first();
        if (!$user || !Hash::check($logindata['password'], $user->password)) {
            return response()->json([
                'message' => 'الدخول غير صحيح'
            ], 401);
        }
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'message' => 'تم تسجيل الدخول با نجاح',
            'user' => $user,
            'token' => $token
        ], 200);
    }
    public function logout(Request $request)
    {
        $user = $request->user()->currentAccessToken();
        $user->delete();
        return response()->json([
            'message' => 'تم تسجيل الخروج با نجاح'
        ], 200);
    }
}
