<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClientController extends Controller
{
     public function home(){
        return view("clients.home");
    }

    public function account(){
        return view("clients.account");
    }

    public function Astatement(){
        return view("clients.Astatement");
    }

    public function transfert(){
        return view("clients.transfert");
    }

    public function notice(){
        return view("clients.notice");
    }

    public function feeback(){
        return view("clients.feeback");
    }

    public function login(){
        return view("clients.login");
    }
}
