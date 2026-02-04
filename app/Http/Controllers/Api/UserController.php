<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Get all users (admin only)
     */
    public function index(Request $request)
    {
        if (! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Admin only.',
            ], 403);
        }

        $query = Pengguna::query();

        // Filter by role
        if ($request->has('role')) {
            $query->where('role_id', $request->role);
        }

        $users = $query->get();

        return response()->json([
            'success' => true,
            'data'    => $users,
        ]);
    }

    /**
     * Get single user
     */
    public function show(Request $request, $id)
    {
        // Users can view their own profile or admin can view all
        if ($request->user()->id != $id && ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $user = Pengguna::findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => $user,
        ]);
    }

    /**
     * Create new user (admin only)
     */
    public function store(Request $request)
    {
        if (! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Admin only.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:255|unique:pengguna',
            'email'    => 'required|string|email|max:255|unique:pengguna',
            'password' => 'required|string|min:8',
            'role_id'  => 'required|in:student,instructor,admin',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $user = Pengguna::create([
            'username' => $request->username,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role_id'  => $request->role_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User created successfully',
            'data'    => $user,
        ], 201);
    }

    /**
     * Update user
     */
    public function update(Request $request, $id)
    {
        // Users can update their own profile or admin can update all
        if ($request->user()->id != $id && ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $user = Pengguna::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'username' => 'sometimes|string|max:255|unique:pengguna,username,' . $id,
            'email'    => 'sometimes|string|email|max:255|unique:pengguna,email,' . $id,
            'password' => 'sometimes|string|min:8',
            'role_id'  => 'sometimes|in:student,instructor,admin',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Only admin can change role
        if ($request->has('role_id') && ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only admin can change user role',
            ], 403);
        }

        if ($request->has('username')) {
            $user->username = $request->username;
        }

        if ($request->has('email')) {
            $user->email = $request->email;
        }

        if ($request->has('password')) {
            $user->password = Hash::make($request->password);
        }

        if ($request->has('role_id') && $request->user()->isAdmin()) {
            $user->role_id = $request->role_id;
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully',
            'data'    => $user,
        ]);
    }

    /**
     * Delete user (admin only)
     */
    public function destroy(Request $request, $id)
    {
        if (! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Admin only.',
            ], 403);
        }

        $user = Pengguna::findOrFail($id);

        // Prevent deleting self
        if ($user->id == $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete your own account',
            ], 422);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully',
        ]);
    }
}
