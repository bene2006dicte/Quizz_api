<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
  public function login(Request $request) {
        $request->validate(['email'=>'required|email']);
        $user = User::where('email',$request->email)->first();
        if (!$user) return response()->json(['message'=>'Utilisateur non trouvé'],404);
        $token = $user->createToken('mobile_token')->plainTextToken;
        return response()->json(['user'=>$user,'token'=>$token]);
    }

    public function register(Request $request) {
        $request->validate([
            'email'=>'required|email|unique:users',
            'name'=>'required|string'
        ]);
        $user = User::create([
            'email' => $request->email,
            'name'  => $request->name
        ]);
        $token = $user->createToken('mobile_token')->plainTextToken;
        return response()->json(['user'=>$user,'token'=>$token],201);
    }  
}
