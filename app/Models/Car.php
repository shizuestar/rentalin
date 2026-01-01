<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $guarded = ['id'];
    public function brand(){
        return $this->belongsTo(Brand::class);
    }
    public function category(){
        return $this->belongsTo(Category::class);
    }
    public function rentals(){
        return $this->hasMany(Rental::class);
    }
    public function carReturn(){
        return $this->hasMany(CarReturn::class);
    }
}
