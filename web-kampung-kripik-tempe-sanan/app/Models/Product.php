<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_id', 
        'name', 
        'variant', 
        'price', 
        'stock', 
        'image_url', 
        'description'
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
}