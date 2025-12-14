<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index()
    {
        try {
            $users = User::orderBy('created_at', 'desc')->paginate(10);
            return view('users.index', compact('users'));
        } catch (\Exception $e) {
            Log::error('Users Index Error: ' . $e->getMessage());
            return back()->with('error', 'Unable to load users.');
        }
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
                'role' => ['required', 'in:admin,staff'],
            ]);

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
                'is_active' => true,
                'email_verified_at' => now(),
            ]);

            // Log activity
            AuditLog::logActivity(
                'create',
                "Created new user: {$user->name} ({$user->role})",
                'User',
                $user->id,
                null,
                $user->toArray()
            );

            return redirect()->route('users.index')
                ->with('success', 'User created successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('User Store Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to create user. Please try again.')->withInput();
        }
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        try {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
                'role' => ['required', 'in:admin,staff'],
                'is_active' => ['required', 'boolean'],
            ]);

            $oldValues = $user->toArray();
            $user->update($validated);

            // Log activity
            AuditLog::logActivity(
                'update',
                "Updated user: {$user->name}",
                'User',
                $user->id,
                $oldValues,
                $user->toArray()
            );

            return redirect()->route('users.index')
                ->with('success', 'User updated successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('User Update Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to update user. Please try again.')->withInput();
        }
    }

    public function destroy(User $user)
    {
        try {
            // Prevent deleting yourself
            if ($user->id === auth()->id()) {
                return back()->with('error', 'You cannot delete your own account!');
            }
            
            // Prevent deleting the last admin
            if ($user->isAdmin()) {
                $adminCount = User::where('role', 'admin')->where('is_active', true)->count();
                if ($adminCount <= 1) {
                    return back()->with('error', 
                        'Cannot delete the last active administrator. ' .
                        'Please create another admin account first.'
                    );
                }
            }

            $userName = $user->name;
            $user->delete();

            // Log activity
            AuditLog::logActivity(
                'delete',
                "Deleted user: {$userName}",
                'User',
                $user->id,
                $user->toArray(),
                null
            );

            return redirect()->route('users.index')
                ->with('success', 'User deleted successfully!');

        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('User Delete Error - Database: ' . $e->getMessage());
            return back()->with('error', 
                'Cannot delete this user due to database constraints. They may have related records.'
            );
        } catch (\Exception $e) {
            Log::error('User Delete Error: ' . $e->getMessage());
            return back()->with('error', 'An unexpected error occurred. Please try again.');
        }
    }

    public function resetPassword(Request $request, User $user)
    {
        try {
            $validated = $request->validate([
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);

            $user->update([
                'password' => Hash::make($validated['password']),
            ]);

            // Log activity
            AuditLog::logActivity(
                'update',
                "Reset password for user: {$user->name}",
                'User',
                $user->id,
                null,
                null
            );

            return back()->with('success', 'Password reset successfully!');

        } catch (\Exception $e) {
            Log::error('Password Reset Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to reset password. Please try again.');
        }
    }
}