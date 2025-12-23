<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;
use App\Models\PasswordReset;
use Illuminate\Support\Facades\Mail;

class UserAuthController extends Controller
{

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|min:3|max:255|unique:users,username|regex:/^[a-zA-Z0-9_\.]+$/',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        Mail::raw("تم إنشاء حسابك بنجاح، أهلاً بيك ❤️", function ($mail) use ($user) {
            $mail->to($user->email)
                ->subject('أهلاً بك في ' . config('app.name'));
        });


        // $user->sendEmailVerificationNotification();

        $token = $user->createToken('user-token')->plainTextToken;

        return response()->json([
            'message' => 'Registration successful',
            'token' => $token,
            'user' => $user,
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

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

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
            'user' => $user,
            'token' => $token
        ], 200);
    }

    public function profile(Request $request)
    {
        return response()->json($request->user());
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }

    //  Send Verification Code (Forgot Password)
    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            // 'phone' => 'required|exists:users,phone',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $otp = rand(1000, 9999);

        PasswordReset::create([
            'email' => $request->email,
            // 'phone' => $request->phone,
            'otp' => $otp,
            'expires_at' => now()->addMinutes(10),

        ]);

        if ($request->email) {
            Mail::raw("Reset OTP: $otp", function ($mail) use ($request) {
                $mail->to($request->email)->subject('Password Reset OTP');
            });
        }

        // Mail::to($request->email)->send(new ForgotPasswordMail($code));

        return response()->json([
            'message' => 'Verification code sent successfully',
        ]);
    }

    public function verifyCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'otp' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $record = PasswordReset::where('email', $request->email)
            ->where('otp', $request->otp)
            ->where('expires_at', '>', now())
            ->first();


        if (!$record) {
            return response()->json(['message' => 'Invalid verification code'], 400);
        }

        return response()->json(['message' => 'Code verified successfully']);
    }

    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'otp' => 'required',
            'password' => 'required|confirmed|min:6'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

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

        Mail::raw(
            "تم تغيير كلمة المرور الخاصة بحسابك بنجاح.\n\nلو لم تقم بهذا التغيير، برجاء التواصل مع الدعم فورًا.",
            function ($mail) use ($user) {
                $mail->to($user->email)
                    ->subject('تم تغيير كلمة المرور - ' . config('app.name'));
            }
        );

        return response()->json(['message' => 'Password reset successfully']);
    }

    public function deleteAccount(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);
        }
        // تأكيد الباسورد قبل الحذف (مهم جدًا)
        $request->validate([
            'password' => 'required|string',
        ]);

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
        Mail::raw(
            "تم حذف حسابك بنجاح.\n\nلو ده تم عن طريق الخطأ تواصل مع الدعم.",
            function ($mail) use ($email) {
                $mail->to($email)
                    ->subject('تم حذف حسابك - ' . config('app.name'));
            }
        );

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الحساب بنجاح'
        ]);
    }
}
