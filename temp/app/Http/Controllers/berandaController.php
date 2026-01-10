<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class berandaController extends Controller
{
    public function beranda() {

        $nama = ['nama' => 'Relovian'];
        return view("home", $nama);
    }
}
