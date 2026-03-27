<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Products;


class Categories extends Model
{

    protected $fillable = [
        'user_id',
        'name',
        'description'
    ];

    protected function casts(): array{
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime'
        ];
    }

    protected $hidden = ['user_id'];

    public function users() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function products() {
        return $this->hasMany(Products::class, 'category_id');
    }

}
