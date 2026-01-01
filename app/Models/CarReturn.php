<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarReturn extends Model
{
    protected $guarded = ['id'];
    public function car(){
        return $this->belongsTo(Car::class);
    }
    public function rental(){
        return $this->belongsTo(Rental::class);
    }
    public function files(){
        return $this->hasMany(ReturnFile::class);
    }
    public function fine() {
        return $this->hasOne(Fine::class);
    }
}
