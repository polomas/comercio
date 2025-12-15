<?php

namespace App\Services\Front;  // ← Cambia el namespace

use App\Models\User;
use App\Mail\UserRegistered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class AuthService
{
    /**
     * Register a new user
     */
    public function register(array $data): User
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'user_type' => $data['user_type'] ?? 'Customer',
            'status' => 1, // Active by default
        ]);

        return $user;
    }

    /**
     * Attempt to login user
     */
    public function attemptLogin(array $credentials, bool $remember = false): bool
    {
        $user = User::where('email', $credentials['email'])->first();

        if ($user && (int)$user->status === 0) {
            return false; // User is inactive
        }

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $remember)) {
            session()->regenerate();
            return true;
        }

        return false;
    }
    public function updateAccount(\App\Models\User $user, array $data): \App\Models\User
    {
        // 1. Prevenir cambios de email
        if (isset($data['email'])) {
            unset($data['email']);
        }

        // 2. Lógica mejorada para el campo county
        if (isset($data['country'])) {
            if ($data['country'] !== 'United Kingdom') {
                // Si no es UK, usar county_text si está disponible
                if (!empty($data['county_text'])) {
                    $data['county'] = $data['county_text'];
                }
                // Si es Ecuador u otro país, podrías querer limpiar el county
                // o mantener la lógica específica por país
            } else {
                // Si es UK, asegurarse de que county_text no sobrescriba county
                if (isset($data['county_text'])) {
                    unset($data['county_text']);
                }
            }
        }

        // 3. Limpiar campos temporales
        if (isset($data['county_text'])) {
            unset($data['county_text']);
        }

        // 4. Validar y limpiar datos antes de guardar
        $fillableFields = [
            'name',
            'address_line_1',
            'address_line_2',
            'city',
            'county',
            'province',
            'postcode',
            'country',
            'phone',
            'company'
        ];

        $cleanData = array_intersect_key($data, array_flip($fillableFields));

        // 5. Actualizar y guardar
        $user->fill($cleanData);
        $user->save();

        return $user->fresh(); // Devolver instancia fresca de la base de datos
    }
    /**
     * Change user password with proper validation and security
     */
    public function changePassword(User $user, array $data): bool
    {
        // 1. Verify current password
        if (!Hash::check($data['current_password'], $user->password)) {
            throw new \Exception('Current password is incorrect');
        }

        // 2. Check if new password is different from current
        if (Hash::check($data['password'], $user->password)) {
            throw new \Exception('New password must be different from current password');
        }

        // 3. Update password
        $user->password = Hash::make($data['password']);

        return $user->save();
    }
}
