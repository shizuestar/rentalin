<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $guarded = ['id'];


    public function staff(){
        return $this->belongsTo(User::class);
    }
    public function car(){
        return $this->belongsTo(Car::class);
    }
    public function customer(){
        return $this->belongsTo(Customer::class);
    }
    public function payment(){
        return $this->hasOne(Payment::class);
    }
    public function carReturn(){
        return $this->hasOne(CarReturn::class);
    }
}
