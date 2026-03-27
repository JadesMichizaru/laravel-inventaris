<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\UserResource;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class LoginController extends Controller
{
    public function __invoke(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([$validator->errors()], 422);
        }

        $credentials = $request->only('name', 'email', 'password');

        if (!Auth::attempt($credentials)) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'email or password wrong',
                ],
                422,
            );
        }

        $user = Auth::user();

        $token = $request->user()->createToken('auth-token')->plainTextToken;

        return response()->json(
            [
                'success' => true,
                'token' => $token,
                'data' => new UserResource($user),
            ],
            201,
        );
    }
}
