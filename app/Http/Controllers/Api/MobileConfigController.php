<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MobileConfigResource;
use App\Models\MobileConfig;
use App\Models\Customer;
use App\Models\CustomertthDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MobileConfigController extends Controller
{
    public function index()
    {
        $mobileconfig = MobileConfig::first();
        $customers = Customer::all();
        $customertthdetails = CustomertthDetail::all();

        $value1 = [
            'value' =>  Str::substr($mobileconfig->Value, 0, 11),
            'qty' => 0,
            'unit' => '',
        ];
        $value2 = [
            'value' => Str::substr($mobileconfig->Value, 12, 9),
            'qty' => 0,
            'unit' => '',
        ];
        $value3 = [
            'value' =>  Str::substr($mobileconfig->Value, 22, 9),
            'qty' => 0,
            'unit' => '',
        ];
        $value4 = [
            'value' =>  Str::substr($mobileconfig->Value, 32, 11),
            'qty' => 0,
            'unit' => '',
        ];
        $value5 = [
            'value' =>  Str::substr($mobileconfig->Value, 44, 12),
            'qty' => 0,
            'unit' => '',
        ];
        $value6 = [
            'value' =>   Str::substr($mobileconfig->Value, 57, 13),
            'qty' => 0,
            'unit' => '',
        ];

        foreach($customertthdetails as $tth_details) {
            if($tth_details->Jenis == $value1['value']) {
                $value1['qty'] += $tth_details->Qty;
                $value1['unit'] = $tth_details->Unit;
            }
            if($tth_details->Jenis == $value2['value']) {
                $value2['qty'] += $tth_details->Qty;
                $value2['unit'] = $tth_details->Unit;
            }
            if($tth_details->Jenis == $value3['value']) {
                $value3['qty'] += $tth_details->Qty;
                $value3['unit'] = $tth_details->Unit;
            }
            if($tth_details->Jenis == $value4['value']) {
                $value4['qty'] += $tth_details->Qty;
                $value4['unit'] = $tth_details->Unit;
            }
            if($tth_details->Jenis == $value5['value']) {
                $value5['qty'] += $tth_details->Qty;
                $value5['unit'] = $tth_details->Unit;
            }
            if($tth_details->Jenis == $value6['value']) {
                $value6['qty'] += $tth_details->Qty;
                $value6['unit'] = $tth_details->Unit;
            }
            
        }

        $mobileconfig->value_details = [$value1,$value2,$value3,$value5,$value6];

        $data = [
            'customers' => $customers,
            'config'   => $mobileconfig,
        ];

        return new MobileConfigResource(true, 'List Data Mobile Config', $data);
    }
}
