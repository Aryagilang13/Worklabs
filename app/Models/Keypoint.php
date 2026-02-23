<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Keypoint extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'portofolio_id',
    ];

    public function portofolio()
    {
        return $this->belongsTo(Portofolio::class);
    }
}
