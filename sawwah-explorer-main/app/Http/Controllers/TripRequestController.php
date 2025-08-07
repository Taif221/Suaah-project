<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\TripRequest;
use Illuminate\Http\Request;

class TripRequestController extends Controller
{
    
    public function create($trip_id)
    {
        $trip = Trip::findOrFail($trip_id);
        return view('trip.request', compact('trip'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'trip_id' => 'required|exists:trips,id',
            'message' => 'nullable|string|max:1000',
        ]);

        TripRequest::create([
            'user_id' => auth()->id(),
            'trip_id' => $request->trip_id,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        return redirect('/dashboard')->with('success', 'Trip request submitted successfully.');
    }
    
}
