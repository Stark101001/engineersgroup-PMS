<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Plant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index()
    {
        $users = User::with('plant')->orderBy('name')->get();
        $plants = Plant::orderBy('name')->get(['id', 'name']);
        
        return Inertia::render('Admin/Users', [
            'users' => $users,
            'plants' => $plants,
            'roles' => [
                ['value' => 'super_admin', 'label' => 'Super Admin'],
                ['value' => 'admin', 'label' => 'Admin'],
                ['value' => 'unit_admin', 'label' => 'Unit Admin'],
                ['value' => 'supervisor', 'label' => 'QC Supervisor'],
                ['value' => 'despatch_manager', 'label' => 'Despatch Manager'],
                ['value' => 'gate_security', 'label' => 'Gate Security'],
                ['value' => 'store_manager', 'label' => 'Store Manager'],
            ],
        ]);
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:5'],
            'role' => ['required', 'string', Rule::in(['super_admin', 'admin', 'unit_admin', 'supervisor', 'despatch_manager', 'gate_security', 'store_manager'])],
            'plant_id' => ['nullable', 'exists:plants,id'],
            'is_active' => ['boolean'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'plant_id' => $validated['plant_id'],
            'is_active' => $validated['is_active'] ?? true,
            'email_verified_at' => now(),
        ]);

        return back()->with('success', 'User created successfully.');
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:5'],
            'role' => ['required', 'string', Rule::in(['super_admin', 'admin', 'unit_admin', 'supervisor', 'despatch_manager', 'gate_security', 'store_manager'])],
            'plant_id' => ['nullable', 'exists:plants,id'],
            'is_active' => ['boolean'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        $user->plant_id = $validated['plant_id'];
        $user->is_active = $validated['is_active'] ?? true;
        
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        
        $user->save();

        return back()->with('success', 'User updated successfully.');
    }

    /**
     * Toggle user active status.
     */
    public function toggleStatus(User $user)
    {
        $user->is_active = !$user->is_active;
        $user->save();

        return back()->with('success', 'User status updated.');
    }

    /**
     * Remove the specified user.
     */
    public function destroy(User $user)
    {
        // Prevent deleting self
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'You cannot delete yourself.']);
        }

        try {
            $user->delete();
            return back()->with('success', 'User deleted successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            // Foreign key constraint violation
            if (str_contains($e->getMessage(), 'FOREIGN KEY constraint failed') || 
                str_contains($e->getMessage(), 'Integrity constraint violation')) {
                // Deactivate the user instead
                $user->is_active = false;
                $user->save();
                
                return back()->with('warning', 'User cannot be deleted because they have associated records. The user has been deactivated instead.');
            }
            throw $e;
        }
    }
}
