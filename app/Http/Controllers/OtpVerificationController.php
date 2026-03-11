<?php

namespace App\Http\Controllers;

use App\Mail\OtpCodeMail;
use App\Models\OtpCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class OtpVerificationController extends Controller
{
    public function showForm(Request $request): View|RedirectResponse
    {
        $token = $request->query('token');

        if (!$token) {
            return redirect()->route('login');
        }

        try {
            decrypt($token); // validate token is legit
        } catch (\Exception $e) {
            return redirect()->route('login');
        }

        return view('auth.verify-otp', ['token' => $token]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'code'  => ['required', 'string', 'size:6'],
            'token' => ['required', 'string'],
        ]);

        try {
            $userId = decrypt($request->token);
        } catch (\Exception $e) {
            return redirect()->route('login')->withErrors(['email' => 'Invalid session. Please log in again.']);
        }

        $otp = OtpCode::where('user_id', $userId)
            ->where('code', $request->code)
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->first();

        if (!$otp) {
            return back()
                ->withInput(['token' => $request->token])
                ->withErrors(['code' => 'The verification code is invalid or has expired.']);
        }

        // Mark the OTP as used
        $otp->update(['used' => true]);

        // Log the user in
        $user = User::findOrFail($userId);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect($user->role === 'admin' ? '/admin/dashboard' : '/staff/dashboard');
    }

    public function resend(Request $request): RedirectResponse
    {
        $token = $request->input('token');

        try {
            $userId = decrypt($token);
        } catch (\Exception $e) {
            return redirect()->route('login');
        }

        $user = User::findOrFail($userId);

        // Invalidate old unused codes
        OtpCode::where('user_id', $userId)->where('used', false)->delete();

        // Generate new OTP
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        OtpCode::create([
            'user_id'    => $userId,
            'code'       => $code,
            'expires_at' => now()->addMinutes(10),
            'used'       => false,
        ]);

        Mail::to($user->email)->send(new OtpCodeMail($code, $user->name));

        return redirect()->route('otp.show', ['token' => $token])
            ->with('resent', 'A new verification code has been sent to your email.');
    }
}
