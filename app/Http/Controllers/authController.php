<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class authController extends Controller
{
  public function register(Request $request){
    $validateData=$request->validate([
       'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
        'role' => 'required|string|in:user,admin',
    ],[
      '*.required' => 'Kolom :attribute wajib diisi.',
        '*.string' => 'Kolom :attribute harus berupa teks.',
        'email.email' => 'Kolom email harus berupa format email yang valid.',
        'email.unique' => 'Email ini sudah terdaftar.',
        'password.min' => 'Password minimal harus :min karakter.',
        'role.in' => 'Kolom role hanya boleh berisi user atau admin.',
    ]);

    $user=User::create([
       'name' =>  $validateData['name'],
        'email' => $validateData['email'],
        'password' => Hash::make($validateData['password']),
          'role' => $validateData['role'] ?? 'user'
    ]);
      return response()->json([
        'message' => 'Berhasil mendaftar.',
        'data' => $user,
         ], 201);
  }
  public function login(Request $request){
    $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
         $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Login gagal, email atau password salah.'
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
  }
  public function logout(Request $request){
     $request->user()->currentAccessToken()->delete();

    return response()->json([
        'message' => 'Logout berhasil.'
    ]);
  }

 
}
