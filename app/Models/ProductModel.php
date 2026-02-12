<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $guarded = ['id'];
    protected $fillable = ['product_name', 'price', 'stock'];
}
