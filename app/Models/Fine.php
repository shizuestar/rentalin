<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    protected $guarded = ['id'];
    public function carReturn(){
        return $this->belongsTo(CarReturn::class);
    }
    public function details(){
        return $this->hasMany(FineDetail::class);
    }
    
}
