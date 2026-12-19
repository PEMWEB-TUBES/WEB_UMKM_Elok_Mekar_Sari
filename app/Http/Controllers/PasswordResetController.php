<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class PasswordResetController extends Controller
{
    public function sendOtp(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user) {
            return response()->json(['message' => 'Email tidak terdaftar.'], 422);
        }

        $otp = (string) random_int(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            ['token' => Hash::make($otp), 'created_at' => now()]
        );

        Mail::raw(
            "Kode OTP reset password Elok Mekar Sari Anda: {$otp}\n\nKode berlaku 10 menit. Jangan berikan kode ini kepada siapa pun.",
            function ($message) use ($user) {
                $message->to($user->email)->subject('Kode OTP Reset Password - Elok Mekar Sari');
            }
        );

        return response()->json([
            'message' => 'Kode OTP telah dikirim ke email.',
            'email' => $user->email,
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
        ]);

        $row = DB::table('password_reset_tokens')->where('email', $data['email'])->first();

        if (! $row || ! Hash::check($data['otp'], $row->token)) {
            return response()->json(['message' => 'Kode OTP salah.'], 422);
        }

        if (now()->diffInMinutes($row->created_at) > 10) {
            return response()->json(['message' => 'Kode OTP sudah kedaluwarsa.'], 422);
        }

        return response()->json(['message' => 'Kode OTP valid.']);
    }

    public function reset(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $row = DB::table('password_reset_tokens')->where('email', $data['email'])->first();

        if (! $row || ! Hash::check($data['otp'], $row->token)) {
            return response()->json(['message' => 'Kode OTP salah.'], 422);
        }

        if (now()->diffInMinutes($row->created_at) > 10) {
            return response()->json(['message' => 'Kode OTP sudah kedaluwarsa.'], 422);
        }

        $user = User::where('email', $data['email'])->first();

        if (! $user) {
            return response()->json(['message' => 'Email tidak terdaftar.'], 422);
        }

        $user->update(['password' => Hash::make($data['password'])]);
        DB::table('password_reset_tokens')->where('email', $data['email'])->delete();

        return response()->json(['message' => 'Password berhasil direset. Silakan masuk.']);
    }
}
