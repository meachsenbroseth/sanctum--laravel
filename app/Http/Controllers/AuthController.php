<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);

        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return response()->json($data, 200);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);


        if(!Auth::attempt(['email' => $data['email'], 'password' => $data['password']])){
            return response()->json(null , 201);
        }
        $token = Auth::user()->createToken('token-name')->plainTextToken;
        return response()->json([
            'token' => $token
        ],200);
    }
}
