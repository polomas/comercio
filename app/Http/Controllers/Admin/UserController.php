<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserFilterRequest;
use App\Http\Requests\Admin\UserRequest; // ← Nuevo Request
use App\Models\ColumnPreference;
use App\Services\Admin\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class UserController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Display a listing of the users.
     */
    public function index(UserFilterRequest $request)
    {
        Session::put('page', 'users');

        $result = $this->userService->users($request->validated());
        if (isset($result['status']) && $result['status'] === 'error') {
            return redirect('admin/dashboard')->with('error_message', $result['message']);
        }

        $users = $result['users'];
        $usersModule = $result['usersModule'] ?? [];
        $columnPrefs = ColumnPreference::where('admin_id', Auth::guard('admin')->id())
            ->where('table_name', 'users')
            ->first();

        $usersSaveOrder = $columnPrefs ? json_decode($columnPrefs->column_order, true) : null;
        $usersHiddenCols = $columnPrefs ? json_decode($columnPrefs->hidden_columns, true) : [];

        return view('admin.users.index')->with(compact(
            'users',
            'usersModule',
            'usersSaveOrder',
            'usersHiddenCols'
        ));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create(): View
    {
        Session::put('page', 'users');
        return view('admin.users.create');
    }

    /**
     * Store a newly created user.
     */
    public function store(UserRequest $request): RedirectResponse
    {
        try {
            $user = $this->userService->createUser($request->validated());

            return redirect()->route('admin.users.index')
                ->with('success_message', 'User created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error_message', 'Error creating user: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(int $id): View
    {
        Session::put('page', 'users');

        $user = $this->userService->getUserById($id);

        if (!$user) {
            abort(404, 'User not found');
        }

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user.
     */
    public function update(UserRequest $request, int $id): RedirectResponse
    {
        try {
            $user = $this->userService->updateUser($id, $request->validated());

            return redirect()->route('admin.users.index')
                ->with('success_message', 'User updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error_message', 'Error updating user: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified user.
     */
    public function destroy(int $id)
    {
        try {
            $deleted = $this->userService->deleteUser($id);

            if (request()->ajax()) {
                return response()->json([
                    'status' => $deleted,
                    'message' => $deleted
                        ? 'User deleted successfully.'
                        : 'Could not delete user.'
                ]);
            }

            return redirect()->route('admin.users.index')->with(
                $deleted ? 'success_message' : 'error_message',
                $deleted ? 'User deleted successfully.' : 'Could not delete user.'
            );
        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'status' => false,
                    'message' => 'An error occurred while deleting the user.'
                ]);
            }

            return redirect()->route('admin.users.index')->with('error_message', 'An error occurred while deleting the user.');
        }
    }

    /**
     * Update user status via AJAX.
     */
    public function updateUserStatus(Request $request): JsonResponse
    {
        $request->validate(['user_id' => 'required|exists:users,id']);

        if ($request->ajax()) {
            $data = $request->all();
            $status = $this->userService->updateUserStatus($data);
            return response()->json(['status' => $status, 'user_id' => $data['user_id']]);
        }

        abort(400);
    }

    public function export(UserFilterRequest $request)
    {
        // TODO: Implement export functionality
        return redirect()->back()
            ->with('info', 'Export feature coming soon.');
    }
}
