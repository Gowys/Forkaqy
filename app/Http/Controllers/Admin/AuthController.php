<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use App\Models\Admin;
use App\Models\LogoSetting;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Show admin login form
     */
    public function showLoginForm()
    {
        try {
            $logoSetting = LogoSetting::first();
            return view('admin.auth.login', [
                'logoSetting' => $logoSetting,
                'pageTitle' => 'Admin Login'
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to show login form: ' . $e->getMessage());
            return back()->with('error', 'Failed to load login page. Please try again.');
        }
    }

    /**
     * Handle admin login request
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ], [
            'email.required' => 'Email address is required',
            'email.email' => 'Please enter a valid email address',
            'password.required' => 'Password is required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->only('email', 'remember'));
        }

        try {
            if (
                Auth::guard('admin')->attempt([
                    'email' => $request->email,
                    'password' => $request->password
                ], $request->remember)
            ) {

                $request->session()->regenerate();
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Logged in successfully');
            }

            return back()->withErrors([
                'email' => 'These credentials do not match our records.',
            ])->withInput($request->only('email', 'remember'));

        } catch (\Exception $e) {
            Log::error('Login error for email ' . $request->email . ': ' . $e->getMessage());
            return back()->with('error', 'An error occurred during login. Please try again.');
        }
    }

    /**
     * Logout admin user
     */
    public function logout(Request $request)
    {
        try {
            Auth::guard('admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')
                ->with('status', 'You have been logged out successfully.');

        } catch (\Exception $e) {
            Log::error('Logout error: ' . $e->getMessage());
            return back()->with('error', 'Failed to logout properly. Please try again.');
        }
    }

    /**
     * Show forgot password form
     */
    public function showForgotPasswordForm()
    {
        try {
            $logoSetting = LogoSetting::first();
            return view('admin.auth.forgot-password', [
                'logoSetting' => $logoSetting,
                'pageTitle' => 'Forgot Password'
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to show forgot password form: ' . $e->getMessage());
            return back()->with('error', 'Failed to load password reset page. Please try again.');
        }
    }

    /**
     * Send password reset link
     */
    public function sendResetLinkEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:admins,email'
        ], [
            'email.required' => 'Email address is required',
            'email.email' => 'Please enter a valid email address',
            'email.exists' => 'This email is not registered in our system'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $status = Password::broker('admins')->sendResetLink(
                $request->only('email')
            );

            if ($status === Password::RESET_LINK_SENT) {
                return back()->with('status', __($status));
            }

            return back()->withErrors(['email' => __($status)]);

        } catch (\Exception $e) {
            Log::error('Password reset link error for ' . $request->email . ': ' . $e->getMessage());
            return back()->with('error', 'Failed to send reset link. Please try again later.');
        }
    }

    /**
     * Show reset password form
     */
    public function showResetPasswordForm($token)
    {
        try {
            $logoSetting = LogoSetting::first();
            return view('admin.auth.reset-password', [
                'token' => $token,
                'logoSetting' => $logoSetting,
                'pageTitle' => 'Reset Password'
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to show reset password form: ' . $e->getMessage());
            return redirect()->route('admin.password.request')
                ->with('error', 'Failed to load password reset page. Please try again.');
        }
    }

    /**
     * Reset admin password
     */
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required',
            'email' => 'required|email|exists:admins,email',
            'password' => 'required|confirmed|min:8',
        ], [
            'password.required' => 'Password is required',
            'password.confirmed' => 'Password confirmation does not match',
            'password.min' => 'Password must be at least 8 characters',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $status = Password::broker('admins')->reset(
                $request->only('email', 'password', 'password_confirmation', 'token'),
                function ($user, $password) {
                    $user->forceFill([
                        'password' => Hash::make($password),
                        'remember_token' => Str::random(60),
                    ])->save();

                    event(new PasswordReset($user));
                }
            );

            if ($status == Password::PASSWORD_RESET) {
                return redirect()->route('admin.login')
                    ->with('status', __($status));
            }

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => __($status)]);

        } catch (\Exception $e) {
            Log::error('Password reset error for ' . $request->email . ': ' . $e->getMessage());
            return back()->with('error', 'Failed to reset password. Please try again.');
        }
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $admin = Auth::guard('admin')->user();

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        $admin->password = Hash::make($request->new_password);
        $admin->save();

        return back()->with('status', 'Password changed successfully!');
    }

    /**
     * Get the broker to be used during password reset.
     */
    protected function broker()
    {
        return Password::broker('admins');
    }

    /**
     * Get the guard to be used during authentication.
     */
    protected function guard()
    {
        return Auth::guard('admin');
    }
}