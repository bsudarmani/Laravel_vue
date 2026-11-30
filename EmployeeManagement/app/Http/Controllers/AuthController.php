<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;

class AuthController extends Controller
{
    // EMPLOYEE REGISTER
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'employee',
        ]);

        return response()->json([
            'message' => 'Employee registered successfully!',
            'user' => $user->only([
                'id', 'name', 'email', 'role'
            ]),
        ], 201);
    }

    // LOGIN
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $guard = Auth::guard('api');

        $token = $guard->attempt($credentials);

        if (!$token) {
            return response()->json([
                'message' => 'Invalid email or password.',
            ], 401);
        }

        $user = $guard->user();

        return response()->json([
            'message' => 'Login successful!',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => $guard->factory()->getTTL() * 60,

            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
        ]);
    }

    // CURRENT LOGGED-IN USER
    public function me()
    {
        $user = Auth::guard('api')->user();

        return response()->json([
            'user' => $user->only([
                'id', 'name', 'email', 'role'
            ]),
        ]);
    }

    // REFRESH TOKEN
    public function refresh()
    {
        try {
            $guard = Auth::guard('api');
            $token = $guard->refresh();

            return response()->json([
                'message' => 'Token refreshed successfully!',
                'access_token' => $token,
                'token_type' => 'Bearer',
                'expires_in' => $guard->factory()->getTTL() * 60,
            ]);

        } catch (JWTException $exception) {
            return response()->json([
                'message' => 'Token cannot be refreshed. Please login again.',
            ], 401);
        }
    }

    // LOGOUT
    public function logout()
    {
        Auth::guard('api')->logout();

        return response()->json([
            'message' => 'Logout successful!',
        ]);
    }
}
