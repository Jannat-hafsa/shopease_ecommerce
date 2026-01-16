<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Kon field gulo fill-up kora jabe seta define kora
    protected $fillable = [
        'title',
        'slug',
        'description',
        'price',
        'discount_price',
        'image',
        'stock',
        'category_id',
        'status',
    ];


}//

