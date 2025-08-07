<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Hotel;
use Illuminate\Http\Request;
use App\Models\Trip;
use App\Models\TripRequest;
use App\Models\Suggestion;
use App\Models\User;

class DashboardController extends Controller
{
     public function index()
    {
        return view('admin.dashboard', [
            'tripCount' => Trip::count(),
            'requestCount' => TripRequest::count(),
            'suggestionCount' => Suggestion::count(),
            'userCount' => User::where('is_admin', false)->count(),
            'destinationCount' =>  Destination::count(),
            'hotels'       => Hotel::count(),
        ]);
    }
}
