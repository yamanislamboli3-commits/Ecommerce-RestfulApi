<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
   
    public function index()
    {
        return response()->json(User::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return response()->json($user, 201);
    }

    
    public function show($id)
    {
        $user = User::findOrFail($id);

        return response()->json($user);
    }

  
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

       $validate = $request->validate([
            'name' => 'sometimes',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'password' => 'sometimes|min:6'
        ]);
if(isset($validate['password'])){$validate['password'] = Hash::make($validate['password']);}
        $user->update($validate);

       

        return response()->json($user);
    }

    
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully'
        ]);
    }

    
   public function products($userId)
{
    $user = User::findOrFail($userId);

    return response()->json($user->products);
}
}