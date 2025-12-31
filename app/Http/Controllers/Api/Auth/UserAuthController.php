<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserAuth\DeleteAccountRequest;
use App\Http\Requests\UserAuth\ForgotPasswordRequest;
use App\Http\Requests\UserAuth\LoginUserRequest;
use App\Http\Requests\UserAuth\RegisterUserRequest;
use App\Http\Requests\UserAuth\ResetPasswordRequest;
use App\Http\Requests\UserAuth\UpdateProfileRequest;
use App\Http\Requests\UserAuth\VerifyCodeRequest;
use App\Http\Resources\UserResource;
use App\Mail\AccountDeletedMail;
use App\Mail\OTPMail;
use App\Mail\ResetPasswordMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\PasswordReset;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;


class UserAuthController extends Controller
{

    public function register(RegisterUserRequest $request)
    {

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => $request->password,
            'city_id' => $request->city_id,
        ]);

        Mail::to($user->email)->send(new WelcomeMail($user));

        $token = $user->createToken('user-token')->plainTextToken;

        return response()->json([
            'message' => 'Registration successful',
            'token' => $token,
            'user' => new UserResource($user),
        ], 201);
    }

    // public function verifyEmail(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email',
    //         'otp' => 'required'
    //     ]);

    //     $user = User::where('email', $request->email)->first();

    //     if (!$user) {
    //         return response()->json(['message' => 'Invalid OTP'], 400);
    //     }

    //     $user->update([
    //         'email_verified' => true,
    //         'otp' => null,
    //         'otp_expires_at' => null
    //     ]);

    //     return response()->json(['message' => 'Email verified successfully']);
    // }

    // public function resendOtp(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email|exists:users,email'
    //     ]);

    //     $user = User::where('email', $request->email)->first();

    //     if ($user->email_verified) {
    //         return response()->json(['message' => 'Already verified']);
    //     }

    //     $otp = rand(100000, 999999);

    //     $user->update([
    //         'otp' => $otp,
    //         'otp_expires_at' => now()->addMinutes(10)
    //     ]);

    //     Mail::raw("Your OTP is: $otp", function ($mail) use ($user) {
    //         $mail->to($user->email)->subject('Resend OTP');
    //     });

    //     return response()->json(['message' => 'OTP resent successfully']);
    // }

    public function login(LoginUserRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }
        // if (!$user->email_verified) {
        //     return response()->json([
        //         'message' => 'Please verify your email first'
        //     ], 403);
        // }
        $token = $user->createToken('user-token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'user' => new UserResource($user),
        ], 200);
    }

    public function profile(Request $request)
    {
        return response()->json([
            'message' => 'User profile fetched successfully',
            'user' => new UserResource($request->user()),
        ], 200);
    }

    /**
     * تحديث الملف الشخصي
     * PUT /api/auth/profile
     */
    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = $request->user();

        $data = $request->only(['name', 'phone']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الملف الشخصي بنجاح',
            'data' => new UserResource($user),
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }

    //  Send Verification Code (otp)
    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $otp = rand(1000, 9999);

        PasswordReset::create([
            'email' => $request->email,
            // 'phone' => $request->phone,
            'otp' => $otp,
            'expires_at' => now()->addMinutes(10),

        ]);

        Mail::to($request->email)->send(new OTPMail($otp));


        return response()->json([
            'message' => 'Verification code sent successfully',
        ]);
    }

    public function verifyCode(VerifyCodeRequest $request)
    {
        $record = PasswordReset::where('email', $request->email)
            ->where('otp', $request->otp)
            ->where('expires_at', '>', now())
            ->first();


        if (!$record) {
            return response()->json(['message' => 'Invalid verification code'], 400);
        }

        return response()->json(['message' => 'Code verified successfully']);
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $reset = PasswordReset::where('email', $request->email)
            ->where('otp', $request->otp)
            ->where('expires_at', '>', now())
            ->first();

        if (!$reset) {
            return response()->json(['message' => 'Invalid OTP'], 400);
        }

        $user = User::where('email', $reset->email)->first();

        $user->password = $request->password;
        $user->save();

        $user->tokens()->delete();
        $reset->delete(); // نحذف الكود بعد نجاح العملية

        Mail::to($user->email)->send(new ResetPasswordMail($user));

        return response()->json(['message' => 'Password reset successfully']);
    }

    public function deleteAccount(DeleteAccountRequest $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);
        }

        // نخزن الإيميل قبل الحذف
        $email = $user->email;

        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'كلمة المرور غير صحيحة'
            ], 403);
        }

        // حذف التوكنات (Sanctum)
        $user->tokens()->delete();

        // حذف الحساب
        $user->delete();

        // إرسال إيميل بعد الحذف
        Mail::to($user->email)->send(new AccountDeletedMail($user));

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الحساب بنجاح'
        ]);
    }
}
