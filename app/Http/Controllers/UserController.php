<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Users = User::all();
        Log::info('Shaw all users');
        return response()->json([
            'status' => true,
            'message' => 'All users',
            'data' => $Users
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|min:4',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->messages()
            ], 422);
        }

        $User = new User;
        $User->name = $request->input('name');
        $User->email = $request->input('email');
        $User->password = Hash::make($request->input('password'));
        $User->save();

        Log::info('Add user ' . $User->id);
        return response()->json([
            'status' => true,
            'message' => 'User created',
            'data' => $User
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $User = User::find($id);

        if ($User) {
            Log::info('Shaw user ' . $id);
            return response()->json([
                'status' => true,
                'message' => 'User found',
                'data' => $User
            ], 200);
        } else {
            Log::info("User $id not found");
            return response()->json([
                'status' => false,
                'message' => 'User not Found.',
            ], 404);
        }
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|min:4',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->messages()
            ], 422);
        }

        $User = User::find($id);
        if ($User) {
            $User->name = $request->input('name');
            $User->email = $request->input('email');
            $User->password = Hash::make($request->input('password'));
            $User->update();
            Log::info('Update user ' . $id);
            return response()->json([
                'status' => true,
                'message' => 'User updated',
                'data' => $User
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'User not found.',
            ], 404);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $User = User::find($id);
        if ($User) {
            $User->delete();
            Log::info('Delete user ' . $id);
            return response()->json([
                'status' => true,
                'message' => 'User deleted'
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'User not found.',
            ], 404);
        }
    }
}
