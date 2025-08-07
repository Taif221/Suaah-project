<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\Request;

class TripController extends Controller
{
    public function show($id)
    {
        $trip = Trip::findOrFail($id);
        return view('trip.show', compact('trip'));
    }
}
