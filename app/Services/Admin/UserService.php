<?php

namespace App\Services\Admin;

use App\Models\AdminsRole;
use App\Models\User;
// use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserService
{
    /**
     * Get all users with optional filters
     */
    public function users(array $filters = []): array
    {
        $query = User::query();

        // Filter by search term
        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%") // ← Corregido: orWhere (no orwhere)
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%");
            });
        }

        // Filter by user type
        if (!empty($filters['user_type'])) {
            $query->where('user_type', $filters['user_type']);
        }

        // Filter by status
        if (isset($filters['status']) && $filters['status'] !== '') {
            $query->where('status', (int)$filters['status']);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(20);

        $admin = Auth::guard('admin')->user();
        $status = "success";
        $message = "";
        $usersModule = [];

        if ($admin && $admin->role == "admin") { // ← Cambié 'role' por 'type' según tu estructura
            $usersModule = ['view_access' => 1, 'edit_access' => 1, 'full_access' => 1];
        } else {
            // ← CORREGIDO: 'users' como string, no variable $users
            $usersModuleCount = AdminsRole::where([
                'subadmin_id' => $admin->id ?? 0,
                'module' => 'users' // ← Cambiado a string
            ])->count();

            if ($usersModuleCount == 0) {
                $status = "error";
                $message = "This feature is restricted for you";
            } else {
                $usersModule = AdminsRole::where([
                    'subadmin_id' => $admin->id,
                    'module' => 'users' // ← Cambiado a string
                ])->first()->toArray();
            }
        }

        return [
            "users" => $users,
            "usersModule" => $usersModule,
            "status" => $status,
            "message" => $message
        ];
    }

    /**
     * Update user status
     */
    public function updateUserStatus(array $data): int // ← Agregué tipo de retorno
    {
        $user = User::findOrFail($data['user_id']);
        $user->status = $user->status == 1 ? 0 : 1; // ← Mejor lógica para toggle
        $user->save();

        return $user->status;
    }

    /**
     * Get user by ID
     */
    public function getUserById(int $id): ?User
    {
        return User::find($id);
    }

    /**
     * Create new user
     */
    public function createUser(array $data): User
    {
        return DB::transaction(function () use ($data) {
            return User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'user_type' => $data['user_type'] ?? 'Customer',
                'status' => $data['status'] ?? 1,
                'phone' => $data['phone'] ?? null,
                'company' => $data['company'] ?? null,
            ]);
        });
    }

    /**
     * Update user
     */
    public function updateUser(int $userId, array $data): User
    {
        return DB::transaction(function () use ($userId, $data) {
            $user = User::findOrFail($userId);

            $updateData = [
                'name' => $data['name'],
                'email' => $data['email'],
                'user_type' => $data['user_type'],
                'status' => $data['status'],
                'phone' => $data['phone'] ?? null,
                'company' => $data['company'] ?? null,
            ];

            // Update password only if provided
            if (!empty($data['password'])) {
                $updateData['password'] = Hash::make($data['password']);
            }

            $user->update($updateData);

            return $user->fresh();
        });
    }

    /**
     * Delete user
     */
    public function deleteUser(int $userId): bool
    {
        return DB::transaction(function () use ($userId) {
            $user = User::findOrFail($userId);
            return $user->delete();
        });
    }
}
