<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    
    public function index()
    {
        $trips = Trip::latest()->take(9)->get(); // آخر 9 رحلات
        return view('home', compact('trips'));
    }
}
