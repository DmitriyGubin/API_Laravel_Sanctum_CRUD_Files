<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'     => 'required|string|min:4',
                'email'    => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8',
            ]);

            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);
            Log::info('Registration new User ' . $user->id);
            return response()->json([
                'code' => 201,
                'status'        => 'success',
                'message'       => 'Registered',
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'code' => 422,
                'status'        => 'error',
                'message'       => 'Validation error',
                'errors'        => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Registration Error: ' . $e->getMessage());
            return response()->json([
                'response_code' => 500,
                'status'        => 'error',
                'message'       => 'Registration error',
            ], 500);
        }
    }

    public function login(Request $request)
    {
        try {
            $credentials = $request->validate([
                'email'    => 'required|email',
                'password' => 'required|string',
            ]);

            if (!Auth::attempt($credentials)) {
                return response()->json([
                    'response_code' => 401,
                    'status'        => 'error',
                    'message'       => 'Unauthorized',
                ], 401);
            }

            $user = Auth::user();
            $token = $user->createToken('authToken')->plainTextToken;
            Log::info('login User ' . $user->id);
            return response()->json([
                'response_code' => 200,
                'status'        => 'success',
                'message'       => 'Logined',
                'user'     => [
                    'id'    => $user->id,
                    'name'  => $user->name,
                    'email' => $user->email,
                ],
                'token'       => $token
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'response_code' => 422,
                'status'        => 'error',
                'message'       => 'Validation error',
                'errors'        => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Login Error: ' . $e->getMessage());
            return response()->json([
                'response_code' => 500,
                'status'        => 'error',
                'message'       => 'Login error',
            ], 500);
        }
    }

    public function userData()
    {
        try {
            $user = Auth::user();
            Log::info("The user  $user->id viewed their data.");
            return response()->json([
                'response_code'  => 200,
                'status'         => 'success',
                'message'        => 'Auth user data',
                'data_user' => $user,
            ]);
        } catch (\Exception $e) {
            Log::error('Auth User Error: ' . $e->getMessage());
            return response()->json([
                'response_code' => 500,
                'status'        => 'error',
                'message'       => 'User data error',
            ], 500);
        }
    }

    public function logOut()
    {
        try {
            $user = Auth::user();
            if ($user) {
                $user->tokens()->delete();
                Log::info('Logout User ' . $user->id);
                return response()->json([
                    'response_code' => 200,
                    'status'        => 'success',
                    'message'       => 'Logged out user',
                ]);
            }
            return response()->json([
                'response_code' => 401,
                'status'        => 'error',
                'message'       => 'User not authenticated',
            ], 401);
        } catch (\Exception $e) {
            Log::error('Logout Error: ' . $e->getMessage());
            return response()->json([
                'response_code' => 500,
                'status'        => 'error',
                'message'       => 'Logout error',
            ], 500);
        }
    }
}
