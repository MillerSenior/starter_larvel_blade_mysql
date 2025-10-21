<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {}

    /**
     * Display the user management page.
     */
    public function index(Request $request): View
    {
        $search = $request->input('search', '');
        $users = $this->userService->getAllUsers($search);

        return view('pages.admin.users', compact('users', 'search'));
    }

    /**
     * Update user information.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $this->userService->updateUser($user, $validated);

        return redirect()->back()->with('success', 'User updated successfully!');
    }

    /**
     * Update user role.
     */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => 'required|in:admin,regular',
        ]);

        $role = UserRole::from($validated['role']);
        $this->userService->updateUserRole($user, $role);

        return redirect()->back()->with('success', 'User role updated successfully!');
    }

    /**
     * Delete a user.
     */
    public function destroy(User $user): RedirectResponse
    {
        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'You cannot delete your own account!');
        }

        $this->userService->deleteUser($user);

        return redirect()->back()->with('success', 'User deleted successfully!');
    }
}
