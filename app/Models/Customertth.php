<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customertth extends Model
{
    use HasFactory;

    protected $table = 'customertth';
    protected $primaryKey = 'ID';
    // protected $guarded = ['ID'];
    protected $fillable = [
        'ID',
        'TTHNo',
        'SalesID',
        'TTOTTPNo',
        'CustID',
        'DocDate',
        'Received',
        'ReceivedDate',
        'FailedReason',
    ];
}
