<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BusinesssettingController extends Controller
{
    public function settingindex(){
        return view('setting.settingindex');
    }
}
