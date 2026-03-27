<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SupplierResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name_supplier' => $this->name_supplier,
            'code_supplier' => $this->code_supplier,
            'contact_supplier' => $this->contact_supplier,
            'email_supplier' => $this->email_supplier,
            'address_supplier' => $this->address_supplier,
            'phone_supplier' => $this->phone_supplier,
            'account_number_supplier' => $this->account_number_supplier,
            'information' => $this->information ?? 'None',
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
