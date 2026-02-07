<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticationController extends Controller
{
    public function login(){
        return view('login');
    }

    public function loginsubmit(Request $request){

       
        $login=$request->except('_token');
        //dd($login);
      if (Auth::attempt($login)){
        return redirect()->route('category');
      }
        return redirect()->back();

    }
}
