<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CustomerTTHResource;
use App\Models\Customertth;
use App\Models\CustomertthDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerTTHController extends Controller
{
    public function index($custId)
    {
        $customerstth = Customertth::where('CustId', $custId)->get();

// dd($customerstth);
        foreach ($customerstth as $tth) {
            $tthDetails = CustomertthDetail::firstWhere('TTOTTPNo', $tth->TTOTTPNo);
            $tth->Jenis = $tthDetails->Jenis;
            $tth->Qty   = $tthDetails->Qty;
            $tth->Unit  = $tthDetails->Unit;
        }

        return new CustomerTTHResource(true, 'List Data Customer TTH Details', $customerstth);
    }

    public function update(Request $request) 
    {
        $customerstth = Customertth::where('CustId', $request->custId)->get();

        if($request->confirm) {
            foreach($customerstth as $tth) {
                $tth->Received = 1;
                $tth->ReceivedDate = now();
                $tth->save();
            }
        } else {
            foreach($customerstth as $tth) {
                $tth->Received = 0;
                $tth->ReceivedDate = now();
                $tth->FailedReason = $request->reason;
                $tth->save();
            }
        }

        if($customerstth) {
            return new CustomerTTHResource(true, 'Update Data Customer TTH Details', $customerstth);
        } else {
            return new CustomerTTHResource(false, 'Update Data Customer TTH Details', $customerstth);
        }
    }
}
