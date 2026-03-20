<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SmartBinController extends Controller
{

    public function dashboard()
    {

        // FAKE DATA (simulate ESP32 API)

        $data = [

            "binLevel" => 72,

            "status" => "FULL",

            "device" => "ONLINE",

            "lastUpdate" => "Feb 24, 2026 3:15 PM"

        ];

        return view('dashboard', compact('data'));

    }

}