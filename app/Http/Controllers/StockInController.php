<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StockInController extends Controller
{
    public function index()
    {
        $stockIns = StockIn::paginate(10);

        if($stockIns->isEmpty()) {
            return response()->json([
                'message' => 'No stock ins found',
            ], 404);
        }

        return response()->json([
            'data' => StockInResource::collection($stockIns),
        ], 200);
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'supplier_id' => 'required|exists:suppliers,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
            ], 422);
        }

        $stockIn = StockIn::create($validator->validated());

        return response()->json([
            'message' => 'Stock in created successfully',
            'data' => new StockInResource($stockIn),
        ], 201);
    }
}
