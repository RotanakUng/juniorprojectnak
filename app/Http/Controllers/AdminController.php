<?php

namespace App\Http\Controllers;

use App\Models\OrderActivity;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('admin.users', compact('users'));
    }

    public function activity(Request $request)
    {
        $search = $request->query('search');
        $action = $request->query('action');
        $date = $request->query('date');

        $activities = OrderActivity::query()
            ->when($search, fn ($query) => $query->where(fn ($q) => $q
                ->where('order_number', 'like', "%{$search}%")
                ->orWhere('user_name', 'like', "%{$search}%")))
            ->when($action, fn ($query) => $query->where('action', $action))
            ->when($date, fn ($query) => $query->whereDate('created_at', $date))
            ->orderByDesc('id')
            ->paginate(50)
            ->withQueryString();

        return view('admin.activity', compact('activities', 'search', 'action', 'date'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,worker',
        ], [
            'password.min' => 'Password must be at least 8 characters.',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->username . '@transcent.local',
            'password' => bcrypt($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users')->with('success', 'User created successfully.');
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'role' => 'required|in:admin,worker',
        ]);

        // Prevent admin from changing their own role
        if ($user->id === auth()->id() && $request->role !== $user->role) {
            return redirect()->route('admin.users')->with('error', 'You cannot change your own role.');
        }

        // Prevent demoting the last admin
        if ($user->isAdmin() && $request->role !== 'admin') {
            $adminCount = User::where('role', 'admin')->count();
            if ($adminCount <= 1) {
                return redirect()->route('admin.users')->with('error', 'Cannot demote the last admin account.');
            }
        }

        $data = [
            'name' => $request->name,
            'username' => $request->username,
            'role' => $request->role,
        ];

        // Only update password if provided
        if ($request->filled('password')) {
            $request->validate([
                'password' => 'string|min:8',
            ], [
                'password.min' => 'Password must be at least 8 characters.',
            ]);
            $data['password'] = bcrypt($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users')->with('error', 'You cannot delete your own account.');
        }

        // Prevent deleting the last admin
        if ($user->isAdmin()) {
            $adminCount = User::where('role', 'admin')->count();
            if ($adminCount <= 1) {
                return redirect()->route('admin.users')->with('error', 'Cannot delete the last admin account.');
            }
        }

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }
}
