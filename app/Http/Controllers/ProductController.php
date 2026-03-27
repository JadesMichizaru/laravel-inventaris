<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\ProductResource;

class ProductController extends Controller
{
    public function index() {
        $products = Products::with('categories')->get();

        if($products->isEmpty()) {
            return response()->json([
                'message' => 'Product is Empty'
            ], 404);
        }

        // Jika data products ada, Maka munculkan response code 200 OK
        return response()->json([
            'data' => ProductResource::collection($products)
        ], 200);
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'sku' => 'required|string|unique:products,sku',
            'name' => 'required|string|max:255',
            'category_id' => 'required|integer|exists:categories,id',
            'quantity' => 'required|integer|min:0',
            'unit' => 'required|in:pcs,kg,l,m',
            'price' => 'required|numeric|min:0'
        ]);

        if($validator->fails()) {
            return response()->json([
                'data' => $validator->errors()
            ], 422);
        }

        $products = Products::create([
            'sku' => $request->sku,
            'name' => $request->name,
            'category_id' => $request->category_id,
            'quantity' => $request->quantity,
            'unit' => $request->unit,
            'price' => $request->price
        ]);

        return response()->json([
            'message' => 'Products Successfully Created!',
            'data' => new ProductResource($products)
        ], 201);
    }

    public function show($id) {
        $products = Products::findOrFail($id);

        return response()->json([
            'data' => $products
        ], 200);
    }

    public function update(Request $request, $id) {
        $products = Products::findOrFail($id);

        $validator = Validator::make($request->all(), [
        'sku' => 'sometimes|string|unique:products,sku',
        'name' => 'sometimes|string|max:255',
        'category_id' => 'required|integer|exists:categories,id',
        'quantity' => 'sometimes|integer|min:0',
        'unit' => 'sometimes|in:pcs,kg,l,m',
        'price' => 'sometimes|numeric|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'data' => $validator->errors()
            ], 422);
        }

        $dateToUpdate = array_filter($request->only(['sku', 'name', 'category_id', 'quantity', 'unit', 'price']));

        $products->update($dateToUpdate);

        return response()->json([
            'message' => 'Products Successfully Updated!',
            'data' => new ProductResource($products)
        ], 201);
    }
}
