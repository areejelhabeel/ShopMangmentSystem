<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // List all users
    public function index()
    {
        return response()->json(User::all());
    }

    // Show single user
    public function show($id)
    {
        return response()->json(User::findOrFail($id));
    }

    // Create a new user
     public function store(Request $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return response()->json($user);
    }


    // Update user
    

public function update(Request $request, $id)
{
    $user = \App\Models\User::findOrFail($id);

    $user->update([
        'name' => $request->name ?? $user->name,
        'email' => $request->email ?? $user->email,
        'password' => $request->password ? bcrypt($request->password) : $user->password,
    ]);

    return response()->json([
        'message' => 'User updated successfully',
        'user' => $user
    ]);
}



    // Delete user
   public function destroy($id)
{
    $user = \App\Models\User::findOrFail($id);

    $user->delete();

    return response()->json([
        'message' => 'User deleted successfully'
    ]);
}


   

}