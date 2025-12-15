<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\Front\LoginRequest;
use App\Http\Requests\Front\RegisterRequest;
use App\Http\Requests\Front\ForgotPasswordRequest;
use App\Http\Requests\Front\ResetPasswordRequest;
use App\Http\Requests\Front\UpdatePasswordRequest;
use App\Mail\UserRegistered;
use App\Services\Front\AuthService;
use App\Services\Front\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function showLogin()
    {
        return view('front.auth.login');
    }

    public function showRegister()
    {
        return view('front.auth.register');
    }

    public function showForgotForm()
    {
        return view('front.auth.forgot_password');
    }

    public function showResetForm(Request $request, $token = null)
    {
        return view('front.auth.reset_password', [
            'token' => $token,
            'email' => $request->email
        ]);
    }

    // Método para actualizar contraseña (si es necesario)
    public function updatePassword(UpdatePasswordRequest $request)
    {
        try {
            $user = Auth::user();
            $data = $request->validated();

            // Verificar contraseña actual
            if (!Hash::check($data['current_password'], $user->password)) {
                return response()->json([
                    'success' => false,
                    'errors' => ['current_password' => ['Current password is incorrect.']]
                ], 422);
            }

            // Actualizar contraseña
            $user->update([
                'password' => Hash::make($data['password']),
                'remember_token' => Str::random(60),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Password updated successfully.'
            ]);
        } catch (\Exception $e) {
            Log::error('Password update error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'errors' => ['general' => ['Failed to update password. Please try again.']]
            ], 500);
        }
    }

    public function sendResetLink(ForgotPasswordRequest $request)
    {
        try {
            $validated = $request->validated();

            $status = Password::broker()->sendResetLink($validated);

            if ($status === Password::RESET_LINK_SENT) {
                Log::info('Password reset link sent', ['email' => $validated['email']]);

                return response()->json([
                    'success' => true,
                    'message' => __($status)
                ]);
            }

            Log::warning('Password reset link failed', [
                'email' => $validated['email'],
                'status' => $status
            ]);

            return response()->json([
                'success' => false,
                'errors' => ['email' => [__($status)]]
            ], 422);
        } catch (\Exception $e) {
            Log::error('Send reset link error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'errors' => ['email' => ['An error occurred while sending reset link.']]
            ], 500);
        }
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        try {
            $validated = $request->validated();

            $status = Password::broker()->reset(
                $validated,
                function ($user, $password) {
                    $user->forceFill([
                        'password' => Hash::make($password),
                        'remember_token' => Str::random(60),
                    ])->save();

                    event(new PasswordReset($user));
                    Auth::login($user);
                }
            );

            if ($status === Password::PASSWORD_RESET) {
                Log::info('Password reset successful', ['email' => $validated['email']]);

                return response()->json([
                    'success' => true,
                    'message' => __($status),
                    'redirect' => url('/')
                ]);
            }

            Log::warning('Password reset failed', [
                'email' => $validated['email'],
                'status' => $status
            ]);

            return response()->json([
                'success' => false,
                'errors' => ['email' => [__($status)]]
            ], 422);
        } catch (\Exception $e) {
            Log::error('Password reset error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'errors' => ['general' => ['An error occurred during password reset.']]
            ], 500);
        }
    }

    public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        $guestSessionId = $request->session()->getId();

        try {
            $user = $this->authService->register($data);

            if (!$user) {
                throw new \Exception('User registration service returned null');
            }

            $this->sendWelcomeEmail($user);

            Auth::login($user);

            $this->migrateGuestCart($guestSessionId, $user->id);

            $request->session()->regenerate();

            Log::info('User registered successfully', ['user_id' => $user->id]);

            return response()->json([
                'success' => true,
                'message' => 'Registration successful! Welcome to our platform.',
                'redirect' => $this->getRedirectUrl()
            ]);
        } catch (\Exception $e) {
            Log::error('Registration failed', [
                'error' => $e->getMessage(),
                'email' => $data['email'] ?? 'unknown',
                'ip' => $request->ip()
            ]);

            return response()->json([
                'success' => false,
                'errors' => ['general' => ['Registration failed. Please try again.']]
            ], 422);
        }
    }

    public function login(LoginRequest $request)
    {
        $data = $request->validated();
        $guestSessionId = $request->session()->getId();

        // Throttle protection
        if ($this->hasTooManyLoginAttempts($request)) {
            return $this->sendLockoutResponse($request);
        }

        $user = \App\Models\User::where('email', $data['email'])->first();

        if (!$user) {
            $this->incrementLoginAttempts($request);
            return $this->failedLoginResponse();
        }

        if ((int)$user->status === 0) {
            return response()->json([
                'success' => false,
                'errors' => ['email' => ['Your account is inactive. Please contact support.']]
            ], 422);
        }

        if ($this->authService->attemptLogin(['email' => $data['email'], 'password' => $data['password']], $request->boolean('remember'))) {
            $this->clearLoginAttempts($request);

            $request->session()->regenerate();

            $this->migrateGuestCart($guestSessionId, Auth::id());

            $user->update(['last_login_at' => now()]);

            Log::info('User logged in successfully', ['user_id' => $user->id]);

            return response()->json([
                'success' => true,
                'message' => 'Login successful!',
                'redirect' => $this->getRedirectUrl($user)
            ]);
        }

        $this->incrementLoginAttempts($request);
        $user->increment('failed_login_attempts');

        return $this->failedLoginResponse();
    }

    public function logout(Request $request)
    {
        $userId = Auth::id();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Log::info('User logged out', ['user_id' => $userId]);

        return redirect('/');
    }

    /**
     * Helper methods
     */
    protected function sendWelcomeEmail($user): void
    {
        try {
            Mail::to($user->email)->send(new UserRegistered($user));
            Log::info('Welcome email sent', ['user_id' => $user->id]);
        } catch (\Exception $e) {
            Log::error('Welcome email failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    protected function migrateGuestCart(string $guestSessionId, int $userId): void
    {
        try {
            app(CartService::class)->migrateGuestCartToUser($guestSessionId, $userId);
            Log::info('Cart migrated', ['user_id' => $userId]);
        } catch (\Exception $e) {
            Log::error('Cart migration failed', [
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);
        }
    }

    protected function getRedirectUrl($user = null): string
    {
        // Redirect to intended page or based on user role
        $intended = session()->pull('url.intended');

        if ($intended) {
            return $intended;
        }

        if ($user && $user->isAdmin()) {
            return url('/admin/dashboard');
        }

        if ($user && $user->isVendor()) {
            return url('/vendor/dashboard');
        }

        return url('/');
    }

    protected function failedLoginResponse()
    {
        return response()->json([
            'success' => false,
            'errors' => ['email' => ['Invalid credentials. Please try again.']]
        ], 422);
    }

    /**
     * Throttle methods (simplified version)
     */
    protected function hasTooManyLoginAttempts(Request $request): bool
    {
        $maxAttempts = 5;
        $decayMinutes = 1;

        return $this->limiter()->tooManyAttempts(
            $this->throttleKey($request),
            $maxAttempts,
            $decayMinutes
        );
    }

    protected function incrementLoginAttempts(Request $request): void
    {
        $this->limiter()->hit($this->throttleKey($request));
    }

    protected function clearLoginAttempts(Request $request): void
    {
        $this->limiter()->clear($this->throttleKey($request));
    }

    protected function throttleKey(Request $request): string
    {
        return Str::lower($request->input('email')) . '|' . $request->ip();
    }

    protected function limiter()
    {
        return app(\Illuminate\Cache\RateLimiter::class);
    }

    protected function sendLockoutResponse(Request $request)
    {
        $seconds = $this->limiter()->availableIn($this->throttleKey($request));

        return response()->json([
            'success' => false,
            'errors' => ['email' => ['Too many login attempts. Please try again in ' . $seconds . ' seconds.']]
        ], 429);
    }
}
