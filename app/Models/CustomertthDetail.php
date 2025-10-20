<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CustomertthDetail extends Model
{
    use HasFactory;
    
    protected $table = 'customertthdetail';
    protected $guarded = ['ID'];
    protected $fillable = [
        'ID',
        'TTHNo',
        'TTHTPNo',
        'Jenis',
        'Qty',
        'Unit',
    ];
}
