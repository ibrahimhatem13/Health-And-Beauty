<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Google_Client;

class SocialAuthController extends Controller
{
    /**
     * تسجيل الدخول بـ Google
     * POST /api/auth/google
     */
    public function googleLogin(Request $request)
    {
        $request->validate([
            'id_token' => 'required|string', // ID Token من Google
        ]);

        try {
            // التحقق من الـ Token
            $socialUser = Socialite::driver('google')->userFromToken($request->token);

            // إنشاء أو جلب اليوزر
            $user = User::findOrCreateSocialUser('google', $socialUser);

            // إنشاء Token
            $token = $user->createToken('google-auth')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'تم تسجيل الدخول بنجاح',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'avatar' => $user->avatar,
                        'is_admin' => $user->is_admin,
                    ],
                    'token' => $token,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل تسجيل الدخول بحساب Google',
                'error' => $e->getMessage(),
            ], 400);
        }
    }


    public function redirectToGoogle()
    {
        return Socialite::driver('google')->stateless()->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $user = Socialite::driver('google')->stateless()->user();

            return response()->json([
                'success' => true,
                'user' => [
                    'google_id' => $user->getId(),
                    'name' => $user->getName(),
                    'email' => $user->getEmail(),
                    'avatar' => $user->getAvatar()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل تسجيل الدخول بحساب Google',
                'error' => $e->getMessage()
            ]);
        }
    }


    public function verifyIdToken(Request $request)
    {
        $request->validate([
            'id_token' => 'required|string',
        ]);

        $id_token = $request->input('id_token');

        try {
            $client = new Google_Client(['client_id' => env('GOOGLE_CLIENT_ID')]);
            $payload = $client->verifyIdToken($id_token);

            if (!$payload) {
                return response()->json([
                    'success' => false,
                    'message' => 'فشل تسجيل الدخول بحساب Google',
                    'error' => 'Invalid ID token audience'
                ], 401);
            }

            // هنا ممكن تعمل تسجيل دخول / تسجيل مستخدم في قاعدة البيانات
            // مثال:
            // $user = User::updateOrCreate([...]);

            return response()->json([
                'success' => true,
                'user' => [
                    'google_id' => $payload['sub'],
                    'name' => $payload['name'] ?? null,
                    'email' => $payload['email'] ?? null,
                    'avatar' => $payload['picture'] ?? null
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل تسجيل الدخول بحساب Google',
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * تسجيل الدخول بـ Apple
     * POST /api/auth/apple
     */
    // public function appleLogin(Request $request)
    // {
    //     $request->validate([
    //         'token' => 'required|string', // ID Token من Apple
    //         'name' => 'nullable|string', // اسم اليوزر (أول مرة بس)
    //     ]);

    //     try {
    //         // التحقق من الـ Token
    //         $socialUser = Socialite::driver('apple')->userFromToken($request->token);

    //         // Apple بيبعت الاسم أول مرة بس، فلو مش موجود نستخدم اللي جاي من الـ request
    //         if (!$socialUser->name && $request->has('name')) {
    //             $socialUser->name = $request->name;
    //         }

    //         // إنشاء أو جلب اليوزر
    //         $user = User::findOrCreateSocialUser('apple', $socialUser);

    //         // إنشاء Token
    //         $token = $user->createToken('apple-auth')->plainTextToken;

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'تم تسجيل الدخول بنجاح',
    //             'data' => [
    //                 'user' => [
    //                     'id' => $user->id,
    //                     'name' => $user->name,
    //                     'email' => $user->email,
    //                     'avatar' => $user->avatar,
    //                     'is_admin' => $user->is_admin,
    //                 ],
    //                 'token' => $token,
    //             ],
    //         ]);

    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'فشل تسجيل الدخول بحساب Apple',
    //             'error' => $e->getMessage(),
    //         ], 400);
    //     }
    // }
}
