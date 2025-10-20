<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CustomerResource;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * index
     *
     * @return void
     */
    public function index()
    {
        $customers = Customer::all();

        return new CustomerResource(true, 'List Data Customer', $customers);
    }
}
