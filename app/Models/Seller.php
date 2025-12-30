<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seller extends Model
{
    use HasFactory;
    function productData(){
        return $this ->hasOne(Product::class);
    }

    function ProductManyData(){
        return $this->hasMany(Product::class);
    }
}
