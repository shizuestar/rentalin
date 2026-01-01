<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FineDetail extends Model
{
    protected $guarded = ['id'];
    protected $appends = ['type_label'];

    public function getTypeLabelAttribute()
    {
        return match ($this->type) {
            'late'    => 'Terlambat',
            'damaged' => 'Kerusakan',
            'other'   => 'Lainnya',
            default   => '-',
        };
    }
    public function fine(){
        return $this->belongsTo(Fine::class);
    }
}
