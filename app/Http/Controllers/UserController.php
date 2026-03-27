<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Http\Resources\UserResource;

class UserController extends Controller
{
    public function index()
    {
        $users = User::select('id', 'full_name', 'name', 'created_at', 'updated_at')->paginate(10);

        return response()->json([
            'success' => true,
            'data' => UserResource::collection($users),
        ], 200);
    }

    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => new UserResource($request->user()),
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'full_name' => 'sometimes|string|max:255',
            'name'      => 'sometimes|string|max:255',
            'email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user->update([
            'full_name' => $request->full_name ?? 'John Doe',
            'name'      => $request->name ?? 'John Doe', // Jika data dari nama user tidak ada maka jadikan John Doe (nama tidak terdaftar)
        ]);

        return response()->json([
            'message' => 'User updated successfully',
            'data'    => $user,
        ], 200);
    }
}
