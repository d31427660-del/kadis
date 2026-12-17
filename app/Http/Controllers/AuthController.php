<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^\+?[0-9\s\-\(\)]{7,20}$/'],
            'password' => 'required|string|min:6',
        ]);

        $existsEmail = User::where('email', $request->email)->exists();
        if ($existsEmail) {
            return response()->json(['error' => 'Этот email уже зарегистрирован'], 409);
        }

        if ($request->filled('phone')) {
            $existsPhone = User::where('phone', $request->phone)->exists();
            if ($existsPhone) {
                return response()->json(['error' => 'Этот номер телефона уже зарегистрирован'], 409);
            }
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'verify_token' => Str::random(32),
        ]);

        // Link any prior guest orders placed with the same email
        \App\Models\Order::whereNull('user_id')
            ->where('customer_email', $user->email)
            ->update(['user_id' => $user->id]);

        Auth::login($user);
        $request->session()->regenerate();

        // Send Telegram Notification to Admin asynchronously after response
        $registeredUserId = $user->id;
        dispatch(function () use ($registeredUserId) {
            $freshUser = User::find($registeredUserId);
            if (!$freshUser) {
                return;
            }
            try {
                app(\App\Services\TelegramService::class)->sendUserRegistrationNotification($freshUser, 'Email');
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Error sending user registration Telegram notification: ' . $e->getMessage());
            }
        })->afterResponse();

        return response()->json([
            'success' => true,
            'message' => 'Регистрация прошла успешно! Добро пожаловать в KADIS.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['error' => 'Неверный email или пароль'], 401);
        }

        $isPasswordCorrect = false;

        if ($user->salt) {
            // Legacy OpenCart hash check: sha1(salt . sha1(salt . sha1(password)))
            $legacyHash = sha1($user->salt . sha1($user->salt . sha1($request->password)));
            if ($user->password === $legacyHash) {
                $isPasswordCorrect = true;
                // Auto-upgrade legacy hash to modern Laravel bcrypt hash
                $user->password = Hash::make($request->password);
                $user->salt = null;
                $user->save();
            }
        } else {
            // Modern Laravel check
            if (Hash::check($request->password, $user->password)) {
                $isPasswordCorrect = true;
            }
        }

        if (!$isPasswordCorrect) {
            return response()->json(['error' => 'Неверный email или пароль'], 401);
        }

        if (!$user->is_active) {
            return response()->json(['error' => 'Аккаунт заблокирован. Обратитесь в поддержку.'], 403);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json([
            'success' => true,
            'message' => 'Добро пожаловать, ' . $user->name . '!',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'loyalty_tier' => $user->loyalty_tier,
                'loyalty_points' => $user->loyalty_points,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Вы вышли из аккаунта']);
        }

        return redirect('/');
    }

    public function me()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Не авторизован', 'logged_in' => false], 401);
        }

        return response()->json([
            'success' => true,
            'logged_in' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'loyalty_tier' => $user->loyalty_tier,
                'loyalty_points' => $user->loyalty_points,
                'total_spent' => (float)$user->total_spent,
                'created_at' => $user->created_at ? $user->created_at->toIso8601String() : null,
            ]
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Не авторизован'], 401);
        }

        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^\+?[0-9\s\-\(\)]{7,20}$/'],
        ]);

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Профиль обновлён',
            'user' => [
                'name' => $user->name,
                'phone' => $user->phone,
            ],
        ]);
    }

    public function changePassword(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Не авторизован'], 401);
        }

        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['error' => 'Неверный текущий пароль'], 400);
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return response()->json(['success' => true, 'message' => 'Пароль успешно изменён']);
    }

    public function redirectToGoogle()
    {
        if (empty(config('services.google.client_id')) || empty(config('services.google.client_secret'))) {
            return redirect()->route('login')->with('error', 'Вход через Google временно недоступен. Пожалуйста, войдите с помощью Email и пароля.');
        }

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // Check if user already exists with this google_id
            $user = User::where('google_id', $googleUser->getId())->first();
            
            if (!$user) {
                // Check if user already exists with this email
                $user = User::where('email', $googleUser->getEmail())->first();
                
                if ($user) {
                    // Link google_id to the existing user
                    $user->update([
                        'google_id' => $googleUser->getId(),
                    ]);
                } else {
                    // Create a new user
                    $user = User::create([
                        'name' => $googleUser->getName() ?: 'Покупатель',
                        'email' => $googleUser->getEmail(),
                        'google_id' => $googleUser->getId(),
                        'password' => Hash::make(Str::random(24)),
                        'loyalty_tier' => 'bronze',
                        'loyalty_points' => 0,
                    ]);

                    // Send Telegram Notification to Admin asynchronously after response
                    $googleUserId = $user->id;
                    dispatch(function () use ($googleUserId) {
                        $freshUser = User::find($googleUserId);
                        if (!$freshUser) {
                            return;
                        }
                        try {
                            app(\App\Services\TelegramService::class)->sendUserRegistrationNotification($freshUser, 'Google');
                        } catch (\Throwable $e) {
                            \Illuminate\Support\Facades\Log::error('Error sending Google registration Telegram notification: ' . $e->getMessage());
                        }
                    })->afterResponse();
                }
            }
            
            if (!$user->is_active) {
                return redirect()->route('login')->with('error', 'Ваш аккаунт заблокирован. Обратитесь в поддержку.');
            }
            
            Auth::login($user, true);
            
            return redirect()->route('profile');
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Не удалось авторизоваться через Google.');
        }
    }

    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:150',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user) {
            $token = Str::random(64);
            \Illuminate\Support\Facades\DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $user->email],
                ['token' => Hash::make($token), 'created_at' => now()]
            );

            $resetUrl = url('/reset-password/' . $token . '?email=' . urlencode($user->email));

            try {
                \Illuminate\Support\Facades\Mail::raw(
                    "Здравствуйте, {$user->name}!\n\nДля восстановления пароля в интернет-магазине KADIS перейдите по ссылке:\n{$resetUrl}\n\nСсылка действительна 60 минут. Если вы не запрашивали сброс пароля, просто проигнорируйте это письмо.",
                    function ($message) use ($user) {
                        $message->to($user->email)->subject('Восстановление пароля — KADIS');
                    }
                );
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('Password reset email failed: ' . $e->getMessage());
            }
        }

        return back()->with('status', 'Если указанный email зарегистрирован в системе, на него отправлена инструкция по восстановлению пароля.');
    }

    public function showResetPasswordForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'email' => 'required|email|max:150',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $record = \Illuminate\Support\Facades\DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record || !Hash::check($request->token, $record->token)) {
            return back()->withErrors(['email' => 'Ссылка для сброса пароля недействительна или устарела.']);
        }

        if (\Illuminate\Support\Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            \Illuminate\Support\Facades\DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withErrors(['email' => 'Срок действия ссылки истёк. Запросите восстановление повторно.']);
        }

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Пользователь не найден.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
            'salt' => null,
        ]);

        \Illuminate\Support\Facades\DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('status', 'Пароль успешно обновлён! Теперь вы можете войти с новым паролем.');
    }
}
