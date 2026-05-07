<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShoeProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'brand',
        'category',
        'size',
        'color',
        'price',
        'stock_quantity',
        'description',
    ];

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items');
    }
}
