<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name','price','description','stock'];
    public function items(){
        return $this->hasMany(CartItems::class);
    }
    public function orderitems(){
        return $this->hasMany(CartItems::class);
    }
}
