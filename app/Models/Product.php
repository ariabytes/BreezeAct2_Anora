<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $fillable = [
        'name',
        'category',
        'description',
        'price',
    ];

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }
}
