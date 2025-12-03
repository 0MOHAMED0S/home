<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function login(LoginRequest $request)
    {
        $user = User::where('email', $request->email)->first();
        if (! $user || ! Hash::check($request->password, $user->password) || ! $user->isAdmin()) {
            return response()->json(['message' => 'Invalid admin credentials'], 401);
        }

        $token = $user->createToken('admin-token')->plainTextToken;

        return response()->json([
            'message' => 'Admin logged in',
            'user' => $user,
            'token' => $token
        ]);
    }

    public function pending()
    {
        $pending = User::where('role','freelancer')->where('status','pending')->with('freelancer')->get();
        return response()->json($pending);
    }

    public function approve($id)
    {
        $user = User::find($id);
        if (! $user || $user->role !== 'freelancer') {
            return response()->json(['message' => 'Freelancer not found'], 404);
        }

        $user->status = 'approved';
        $user->save();

        return response()->json(['message' => 'Freelancer approved', 'user' => $user]);
    }

    public function reject($id)
    {
        $user = User::find($id);
        if (! $user || $user->role !== 'freelancer') {
            return response()->json(['message' => 'Freelancer not found'], 404);
        }

        $user->status = 'rejected';
        $user->save();

        return response()->json(['message' => 'Freelancer rejected', 'user' => $user]);
    }
}
