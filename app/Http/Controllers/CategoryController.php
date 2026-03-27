<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryResource;
use Illuminate\Http\Request;
use App\Models\Categories;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    public function index() {
        $categories = Categories::with('users')->get();

        // Cek apakah collection kosong
        if ($categories->isEmpty()) {
            return response()->json([
                'message' => 'data categories doesnt exist'
            ], 404);
        }

        return response()->json([
            'data' => CategoryResource::collection($categories)
        ], 200);
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer|exists:users,id',
            'name' => 'required|string|max:255',
            'description' => 'sometimes|text'
        ]);

        if($validator->fails()) {
            return response()->json([
            'data' => $validator->errors()
            ], 422);
        }

        $categories = Categories::create([
            'user_id' => $request->user_id,
            'name' => $request->name,
            'description' => $request->description
        ]);

        return response()->json([
            'data' => new CategoryResource($categories)
        ], 201);
    }

    public function show($id) {
        $categories = Categories::findOrFail($id);

        return response()->json([
            'data' => $categories
        ], 200);
    }

    public function update(Request $request, $id) {
        $categories = Categories::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer|exists:users,id',
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string'
        ]);

        if($validator->fails()) {
            return response()->json([
                'data' => $validator->errors()
            ], 422);
        }

        $dateToUpdate = array_filter($request->only(['user_id', 'name', 'description']));

        $categories->update($dateToUpdate);

        return response()->json([
            'message' => 'Categories Updated Successfully',
            'data' => new CategoryResource($categories)
        ], 201);
    }

    public function destroy($id) {
        $products = Products::findOrFail($id);

        $products->delete();

        return response()->json([
            'message' => 'Category Successfully Destroy'
        ], 200);
    }
}
