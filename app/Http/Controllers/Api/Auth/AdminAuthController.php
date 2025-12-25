<?php


namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminAuth\LoginAdminRequest;
use App\Http\Resources\AdminResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminAuthController extends Controller
{

    public function login(LoginAdminRequest $request)
    {
        $admin = User::where('email', $request->email)
            ->where('role', 'admin')
            ->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $admin->createToken('admin-token', ['admin'])->plainTextToken;

        return response()->json([
            'message' => 'Admin login successful',
            'admin' => new AdminResource($admin),
            'token' => $token
        ]);
    }

    public function dashboard(Request $request)
    {
        return response()->json([
            'message' => 'Welcome Admin!',
            'admin' => new AdminResource($user = $request->user()),
        ]);
    }
}
