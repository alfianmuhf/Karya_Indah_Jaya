<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get only active/ready barangs that are not deleted
        $barangs = \App\Models\Barang::where('status_barang', true)
                                      ->where('hapus_barang', false)
                                      ->get();
                                      
        return view('user.index', compact('barangs'));
    }
}
