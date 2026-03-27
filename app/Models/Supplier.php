<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = [
        'name_supplier',
        'code_supplier',
        'contact_supplier',
        'email_supplier',
        'address_supplier',
        'phone_supplier',
        'account_number_supplier',
        'information',
    ];

    protected function casts()
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
