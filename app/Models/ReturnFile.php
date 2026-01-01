<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnFile extends Model
{
    protected $guarded = ['id'];
    public function carReturn(){
        return $this->belongsTo(CarReturn::class);
    }
}
