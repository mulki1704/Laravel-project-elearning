<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserWebController extends Controller
{
    public function index(Request $request)
    {
        if (! auth()->user()->isAdmin()) {
            abort(403);
        }

        $query = Pengguna::query();

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role_id', $request->role);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        if (! auth()->user()->isAdmin()) {
            abort(403);
        }

        return view('users.create');
    }

    public function store(Request $request)
    {
        if (! auth()->user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'username' => 'required|string|max:255|unique:pengguna',
            'email'    => 'required|string|email|max:255|unique:pengguna',
            'password' => 'required|string|min:8',
            'role_id'  => 'required|in:student,instructor',
        ]);

        Pengguna::create([
            'username' => $request->username,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role_id'  => $request->role_id,
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan!');
    }

    public function edit($id)
    {
        if (! auth()->user()->isAdmin()) {
            abort(403);
        }

        $user = Pengguna::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        if (! auth()->user()->isAdmin()) {
            abort(403);
        }

        $user = Pengguna::findOrFail($id);

        // Prevent editing admin account
        if ($user->role_id === 'admin') {
            $request->validate([
                'username' => 'required|string|max:255|unique:pengguna,username,' . $id,
                'email'    => 'required|string|email|max:255|unique:pengguna,email,' . $id,
                'password' => 'nullable|string|min:8',
                'role_id'  => 'required|in:admin',
            ]);
        } else {
            $request->validate([
                'username' => 'required|string|max:255|unique:pengguna,username,' . $id,
                'email'    => 'required|string|email|max:255|unique:pengguna,email,' . $id,
                'password' => 'nullable|string|min:8',
                'role_id'  => 'required|in:student,instructor',
            ]);
        }

        $user->username = $request->username;
        $user->email    = $request->email;
        $user->role_id  = $request->role_id;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui!');
    }

    public function destroy($id)
    {
        if (! auth()->user()->isAdmin()) {
            abort(403);
        }

        $user = Pengguna::findOrFail($id);

        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'Tidak dapat menghapus akun Anda sendiri!']);
        }

        // Prevent deleting admin account
        if ($user->role_id === 'admin') {
            return back()->withErrors(['error' => 'Akun admin tidak dapat dihapus!']);
        }

        $user->delete();return redirect()->route('users.index')->with('success', 'User berhasil dihapus!');
    }

    public function resetPassword($id)
    {
        if (! auth()->user()->isAdmin()) {
            abort(403);
        }

        $user           = Pengguna::findOrFail($id);
        $newPassword    = 'password123';
        $user->password = Hash::make($newPassword);
        $user->save();

        return back()->with('success', "Password user {$user->username} berhasil direset ke: {$newPassword}");
    }

    public function profile()
    {
        $user = auth()->user();
        return view('profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'username' => 'required|string|max:255|unique:pengguna,username,' . $user->id,
            'email'    => 'required|string|email|max:255|unique:pengguna,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->username = $request->username;
        $user->email    = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
