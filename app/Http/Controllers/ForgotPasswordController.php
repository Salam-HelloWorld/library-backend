<?php

namespace App\Http\Controllers;

use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\VerifyResetCodeRequest;
use App\Mail\PasswordResetCodeMail;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordController extends Controller
{
    use ApiResponse;

    private int $codeValidityMinutes = 5;

    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $phone = $request->validated()['phone'];
        $user = User::where('phone', $phone)->first();

        if (!$user) {
            return $this->error('NOT_FOUND', 'No account found with this phone number.', 404);
        }

        $code = (string) random_int(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['phone' => $user->phone],
            [
                'token'      => Hash::make($code),
                'created_at' => now(),
            ]
        );

        try {
            Mail::to($user->email)->send(new PasswordResetCodeMail($code));
        } catch (\Throwable $e) {
            // حذف الرمز لأن الإيميل ما وصل للمستخدم
            DB::table('password_reset_tokens')->where('phone', $user->phone)->delete();

            // تسجيل الخطأ الحقيقي بملف storage/logs/laravel.log للمراجعة لاحقاً
            report($e);

            return $this->error(
                'MAIL_SEND_FAILED',
                'Could not send the reset code. Please try again later.',
                503
            );
        }
        return $this->success([
            'message'              => 'Reset code sent to your email.',
            'masked_email'         => $this->maskEmail($user->email),
            'expires_in_minutes'   => $this->codeValidityMinutes,
            'resend_after_seconds' => 60,
        ], 200);
    }

    public function verifyResetCode(VerifyResetCodeRequest $request)
    {
        $validated = $request->validated();
        $user = User::where('phone', $validated['phone'])->first();

        if (!$user) {
            return $this->error('NOT_FOUND', 'No account found with this phone number.', 404);
        }

        $record = DB::table('password_reset_tokens')
            ->where('phone', $user->phone)
            ->first();

        if (!$record) {
            return $this->error('INVALID_RESET_CODE', 'No reset code requested for this account.', 400);
        }

        $expiresAt = Carbon::parse($record->created_at)->addMinutes($this->codeValidityMinutes);
        if ($expiresAt->isPast()) {
            DB::table('password_reset_tokens')->where('phone', $user->phone)->delete();
            return $this->error('RESET_CODE_EXPIRED', 'The reset code has expired. Please request a new one.', 400);
        }

        if (!Hash::check($validated['code'], $record->token)) {
            return $this->error('INVALID_RESET_CODE', 'The reset code is incorrect.', 400);
        }

        return $this->success([
            'message' => 'Reset code is valid.',
        ], 200);
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $validated = $request->validated();
        $user = User::where('phone', $validated['phone'])->first();

        if (!$user) {
            return $this->error('NOT_FOUND', 'No account found with this phone number.', 404);
        }

        $record = DB::table('password_reset_tokens')
            ->where('phone', $user->phone)
            ->first();

        if (!$record) {
            return $this->error('INVALID_RESET_CODE', 'No reset code requested for this account.', 400);
        }

        $expiresAt = Carbon::parse($record->created_at)->addMinutes($this->codeValidityMinutes);
        if ($expiresAt->isPast()) {
            DB::table('password_reset_tokens')->where('phone', $user->phone)->delete();
            return $this->error('RESET_CODE_EXPIRED', 'The reset code has expired. Please request a new one.', 400);
        }

        if (!Hash::check($validated['code'], $record->token)) {
            return $this->error('INVALID_RESET_CODE', 'The reset code is incorrect.', 400);
        }

        $user->password = Hash::make($validated['password']);
        $user->save();

        DB::table('password_reset_tokens')->where('phone', $user->phone)->delete();
        $user->tokens()->delete();

        return $this->success([
            'message' => 'Password has been reset successfully.',
        ], 200);
    }

    private function maskEmail(string $email): string
    {
        $parts = explode('@', $email);
        $name = $parts[0];
        $domain = $parts[1];

        $visibleLength = 3;
        if (strlen($name) <= 3) {
            $visibleLength = 1;
        }

        $visiblePart = substr($name, 0, $visibleLength);
        $starsCount = max(strlen($name) - $visibleLength, 3);
        $maskedName = $visiblePart . str_repeat('*', $starsCount);

        return $maskedName . '@' . $domain;
    }
}