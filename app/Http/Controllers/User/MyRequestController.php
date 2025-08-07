<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MyRequestController extends Controller
{
    public function index()
    {
        $requests = auth()->user()->tripRequests()->with('trip')->latest()->get();
        return view('user.my-requests', compact('requests'));
    }
}
