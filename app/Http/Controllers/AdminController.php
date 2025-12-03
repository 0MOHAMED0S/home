<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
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

    public function store_category(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'image' => 'required|image|mimes:png,jpg,jpeg'
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('categories', 'public');
        }

        $category = Category::create([
            'name'  => $request->name,
            'image' => $path
        ]);

        return response()->json(['status' => true, 'category' => $category]);
    }
public function update_category(Request $request, $id)
{
    $request->validate([
        'name'  => 'required|string|max:255',
        'image' => 'nullable|image|mimes:png,jpg,jpeg'
    ]);

    $category = Category::find($id);

    if (!$category) {
        return response()->json([
            'status'  => false,
            'message' => 'Category not found.'
        ], 404);
    }

    if ($request->hasFile('image')) {
        $category->image = $request->file('image')->store('categories', 'public');
    }

    $category->name = $request->name;
    $category->save();

    return response()->json([
        'status'   => true,
        'category' => $category
    ]);
}

    public function destroy_category($id)
    {
        Category::findOrFail($id)->delete();
        return response()->json(['status' => true, 'message' => 'Category deleted successfully']);
    }
    public function index_category()
    {
        return response()->json(Category::all());
    }
}
