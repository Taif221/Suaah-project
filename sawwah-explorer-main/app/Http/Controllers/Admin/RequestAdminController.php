<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TripRequest;
use Illuminate\Http\Request;

class RequestAdminController extends Controller
{
    public function index()
    {
        $requests = TripRequest::with(['user', 'trip'])->latest()->paginate(10);
        return view('admin.requests.index', compact('requests'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:pending,approved,rejected']);

        $tripRequest = TripRequest::findOrFail($id);
        $tripRequest->status = $request->status;
        $tripRequest->save();

        return redirect()->back()->with('success', 'Status updated successfully.');
    }
}
