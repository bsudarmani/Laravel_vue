<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    //register
    public function register(Request $request)
    {
         $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            'message' => 'Registration successful!',
            'user' => $user->only(['id', 'name', 'email'])
        ], 201);

    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',

            'password' => 'required',
        ]);

       //verify the user credentials
        if (!Auth::attempt($credentials)) {
            return response()->json([
                'message' => 'Invalid email or password'
            ], 401);
        }

        //change the session id
         $request->session()->regenerate();

        return response()->json([
            'message' => 'Login successful!',
            'user' => Auth::user()->only(['id', 'name', 'email'])
        ]);


    }
}
