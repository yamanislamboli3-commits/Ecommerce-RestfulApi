<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterUserRequest;
use Auth;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller
{
     public function register(RegisterUserRequest $request){
    $validated = $request->validated();
    $validated["password"] = Hash::make($validated["password"]);
     $user = User::create($validated);
     $user->assignRole("customer");
     return response()->json([
        'message'=>'registered succesfully',
        'user'=>$user
     ],201);
   }
    public function login(Request $request){
        $validated = request()->validate([
            'email'=> 'string|email|required',
            'password'=>'required|string'
        ]);
        if(!Auth::attempt($validated)){
            return response()->json([
                'message'=> 'email or password wrong'],401);}
                $user=Auth::user();
                $token=$user->createToken('token')->plainTextToken;
                return response()->json([
                    'message'=> 'logged in succesfully',
                    'user'=>$user,
                    'token'=>$token
                ],201); }
public function logout(){
    $user=Auth::user();
    $user->currentAccessToken()->delete();
    return response()->json([
        'message'=> 'logged out'
    ]);
}







    
   }
 