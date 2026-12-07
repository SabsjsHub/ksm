<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderByRaw("FIELD(role, 'super_admin', 'dept_user', 'office_staff')")
            ->orderByDesc('id')
            ->get();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $user = new User([
            'role' => User::ROLE_DEPT_USER,
            'allowed_departments' => array_keys(User::ALL_DEPARTMENTS),
            'is_active' => true,
        ]);

        return view('admin.users.form', [
            'user' => $user,
            'isEdit' => false,
            'departments' => User::ALL_DEPARTMENTS,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateUser($request);
        $departments = $this->resolveDepartments($validated['role'], $validated['allowed_departments'] ?? []);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'allowed_departments' => $departments,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User account created successfully!');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('admin.users.form', [
            'user' => $user,
            'isEdit' => true,
            'departments' => User::ALL_DEPARTMENTS,
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $validated = $this->validateUser($request, $user);

        $role = $validated['role'];
        $isActive = $request->boolean('is_active');

        // Prevent logged-in Super Admin from locking themselves out
        if ($user->id === Auth::id()) {
            $role = User::ROLE_SUPER_ADMIN;
            $isActive = true;
        }

        $departments = $this->resolveDepartments($role, $validated['allowed_departments'] ?? []);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $role,
            'allowed_departments' => $departments,
            'is_active' => $isActive,
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User account updated successfully!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'You cannot delete your own logged-in Super Admin account.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User account deleted successfully.');
    }

    private function validateUser(Request $request, ?User $existing = null): array
    {
        $allDepts = array_keys(User::ALL_DEPARTMENTS);

        return $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($existing?->id),
            ],
            'password' => $existing ? 'nullable|string|min:6|confirmed' : 'required|string|min:6|confirmed',
            'role' => ['required', Rule::in([
                User::ROLE_SUPER_ADMIN,
                User::ROLE_DEPT_USER,
                User::ROLE_OFFICE_STAFF,
                User::ROLE_REPORT_VIEWER,
            ])],
            'allowed_departments' => [
                Rule::requiredIf(fn () => $request->input('role') !== User::ROLE_SUPER_ADMIN),
                'array',
            ],
            'allowed_departments.*' => [Rule::in($allDepts)],
        ]);
    }

    private function resolveDepartments(string $role, array $selected): array
    {
        $all = array_keys(User::ALL_DEPARTMENTS);
        if ($role === User::ROLE_SUPER_ADMIN) {
            return $all;
        }

        $filtered = array_values(array_intersect($all, $selected));
        return empty($filtered) ? $all : $filtered;
    }
}
