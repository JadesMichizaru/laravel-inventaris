<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\SupplierResource;

class SupplierController extends Controller
{
    public function index() {
        $supplier = Supplier::paginate(10);

        if($supplier->isEmpty()) {
            return response()->json([
                'message' => 'Supplier is Empty'
            ], 404);
        }

        return response()->json([
            'data' => SupplierResource::collection($supplier)
        ], 200);
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
        "name_supplier" => "required|string|max:255",
        "code_supplier" => "required|string|unique:suppliers,code_supplier",
        "contact_supplier" => "required|string",
        "email_supplier" => "required|email|unique:suppliers,email_supplier",
        "address_supplier" => "required|string",
        "phone_supplier" => "required|string|min:8",
        "account_number_supplier" => "required|string|unique:suppliers,account_number_supplier",
        "information" => "sometimes|string"
        ]);

        if($validator->fails()) {
            return response()->json([
                'message' => 'Please fill in the required fields',
                'data' => $validator->errors()
            ], 422);
        }

        $suppliers = Supplier::create([
            'name_supplier' => $request->name_supplier,
            'code_supplier' => $request->code_supplier,
            'contact_supplier' => $request->contact_supplier,
            'email_supplier' => $request->email_supplier,
            'address_supplier' => $request->address_supplier,
            'phone_supplier' => $request->phone_supplier,
            'account_number_supplier' => $request->account_number_supplier,
            'information' => $request->information,
        ]);

        return response()->json([
            'message' => 'Supplier created successfully',
            'data' => $suppliers,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name_supplier' => 'sometimes|string|max:255',
            'code_supplier' => 'sometimes|string|unique:suppliers,code_supplier,' . $id,
            'contact_supplier' => 'sometimes|string',
            'email_supplier' => 'sometimes|email|unique:suppliers,email_supplier,' . $id,
            'address_supplier' => 'sometimes|string',
            'phone_supplier' => 'sometimes|string|min:8',
            'account_number_supplier' => 'sometimes|string|unique:suppliers,account_number_supplier,' . $id,
            'information' => 'sometimes|string',
        ]);

        if($validator->fails()) {
            return response()->json([
                'message' => 'Please fill in the required fields',
                'data' => $validator->errors()
            ], 422);
        }

        $supplier = Supplier::findOrFail($id);
        $supplier->update([
            'name_supplier' => $request->name_supplier,
            'code_supplier' => $request->code_supplier,
            'contact_supplier' => $request->contact_supplier,
            'email_supplier' => $request->email_supplier,
            'address_supplier' => $request->address_supplier,
            'phone_supplier' => $request->phone_supplier,
            'account_number_supplier' => $request->account_number_supplier,
            'information' => $request->information,
        ]);

        return response()->json([
            'message' => 'Supplier updated successfully',
            'data' => $supplier,
        ], 200);
    }
}
