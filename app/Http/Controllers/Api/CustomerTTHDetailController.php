<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CustomerTTHDetailResource;
use App\Models\CustomertthDetail;
use Illuminate\Http\Request;

class CustomerTTHDetailController extends Controller
{
    public function index()
    {
        $customertthdetails = CustomertthDetail::all();

        return new CustomerTTHDetailResource(true, 'List Data Customer TTH Details', $customertthdetails);
    }
}
