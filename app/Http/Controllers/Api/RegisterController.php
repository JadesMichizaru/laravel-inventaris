<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class RegisterController extends Controller
{
    public function __invoke(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json(
                [
                    'success' => false,
                    'data' => $validator->errors(),
                ],
                422,
            );
        }

        // Create user
        $user = User::create([
            'full_name' => $request->full_name,
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        $tokens = $user->createToken('auth-token')->plainTextToken;

        // Return response
        return response()->json(
            [
                'success' => true,
                'message' => 'User registered successfully',
                'data' => $tokens,
            ],
            201,
        );
    }
}
