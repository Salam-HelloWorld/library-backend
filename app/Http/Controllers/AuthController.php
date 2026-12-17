<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

 

class AuthController extends Controller
{
     public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone'=>'required|integer|min:10|max:10|unique:users,phone',
            'password' => 'required|string|min:8|confirmed'

        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)

        ]);
     
    }


    public function login(Request $request)
    {
        $request->validate([
            'phone' => 'required|integer|min:10|max:10',
            'password' => 'required|string'
        ]);
        if (!Auth::attempt($request->only('phone', 'password')))
        return response()->json(
            [
                'message' => 'invalid email or password'
            ],
            401
        );
       $user= User::where('email',$request->email)->FirstOrFail();
       $token=$user->createToken('auth_Token')->plainTextToken;

        return response()->json([
            'message' => 'Login Successfully',
            'User' => $user,
            'Token'=>$token
        ], 201);

    }


    public function logout(Request $request) 
    {
        $request->user()->currentAccessToken()->delete();
         return response()->json([
            'message' => 'Logout Successfully',
           
        ], 201);


    }
}
