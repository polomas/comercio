<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\Front\UpdateAccountRequest;
use App\Http\Requests\Front\UpdatePasswordRequest;
use App\Models\Country;
use App\Models\State;
use App\Models\User;
use App\Services\Front\AuthService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * @method \Illuminate\Contracts\Auth\Authenticatable|null user()
 */
class AccountController extends Controller
{
    protected $authService;
    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function showAccount()
    {
        // Verificar autenticación manualmente
        if (!Auth::check()) {
            return redirect()->route('user.login');
        }

        $user = Auth::user();
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        $uk = Country::where('name', 'United Kingdom')->first();
        $ukStates = $uk ? $uk->states()->orderBy('name')->get() : collect();

        return view('front.auth.account', compact('user', 'countries', 'ukStates'));
    }

    public function updateAccount(UpdateAccountRequest $request)
    {

        $user = Auth::user();

        // DEBUG: Verificar fechas
        Log::info('User dates', [
            'created_at' => $user->created_at,
            'updated_at' => $user->updated_at,
            'created_at_format' => $user->created_at->format('Y-m-d H:i:s'),
            'now' => now()
        ]);
        // Verificar autenticación manualmente
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'User not authenticated'
            ], 401);
        }

        $userId = Auth::id();
        $data = $request->validated();

        // Usar Query Builder directamente - siempre funciona
        try {
            DB::table('users')->where('id', $userId)->update([
                'name' => $data['name'],
                'address_line_1' => $data['address_line_1'] ?? null,
                'address_line_2' => $data['address_line_2'] ?? null,
                'city' => $data['city'] ?? null,
                'county' => $data['county'] ?? null,
                'province' => $data['province'] ?? null,
                'postcode' => $data['postcode'] ?? null,
                'country' => $data['country'] ?? null,
                'phone' => $data['phone'] ?? null,
                'company' => $data['company'] ?? null,
                'updated_at' => now(),
            ]);

            // Obtener usuario actualizado
            $updatedUser = DB::table('users')->where('id', $userId)->first();
        } catch (\Exception $e) {
            Log::error('Error updating user: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error updating account'
            ], 500);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Account updated successfully',
                'user' => [
                    'name' => $updatedUser->name,
                    'address_line_1' => $updatedUser->address_line_1,
                    'address_line_2' => $updatedUser->address_line_2,
                    'city' => $updatedUser->city,
                    'county' => $updatedUser->county,
                    'province' => $updatedUser->province,
                    'postcode' => $updatedUser->postcode,
                    'country' => $updatedUser->country,
                    'phone' => $updatedUser->phone,
                    'company' => $updatedUser->company
                ]
            ]);
        }

        return redirect()->route('user.account')->with('success', 'Account details updated successfully.');
    }
    public function showChangePassword()
    {
        $user = Auth::user();
        return view('front.auth.change_password', compact('user'));
    }
//Pol.p.1234 Password de osw@gmail.com
    public function changePassword(UpdatePasswordRequest $request)
    {
        try {
            $user = Auth::user();
            $data = $request->validated();

            // ✅ CORREGIDO: pasar el array completo
            $this->authService->changePassword($user, $data);

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Password updated successfully.',
                ]);
            }

            return redirect()->route('user.user.change.password')->with('success', 'Password updated successfully.');
        } catch (\Exception $e) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return back()->with('error', $e->getMessage());
        }
    }
}
