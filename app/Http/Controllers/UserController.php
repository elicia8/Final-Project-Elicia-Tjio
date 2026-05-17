<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function dashboard(){
        $barangs = Barang::all();
        return view('user.dashboard', compact('barangs'));
    }
}
