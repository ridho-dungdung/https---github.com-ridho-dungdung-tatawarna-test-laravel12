<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MobileConfig extends Model
{
    use HasFactory;

    protected $table = 'mobileconfig';
    protected $guarded = ['ID'];
    protected $fillable = [
        'ID',
        'BranchCode',
        'Name',
        'Description',
        'Value',
    ];
}
