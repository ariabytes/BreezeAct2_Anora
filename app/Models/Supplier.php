<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'suppliers';
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address'
    ];

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }
}
