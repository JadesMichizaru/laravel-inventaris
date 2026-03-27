<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    protected $fillable = [
        'sku',
        'name',
        'category_id',
        'quantity',
        'unit',
        'price'
    ];

    protected function casts(): array{
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime'
        ];
    }

    public function categories() {
        return $this->belongsTo(Categories::class, 'category_id');
    }
}
