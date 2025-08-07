<?php

namespace App\Http\Controllers;

use App\Models\Suggestion;
use Illuminate\Http\Request;

class SuggestionController extends Controller
{
    public function create()
    {
        return view('suggestions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        Suggestion::create([
            'user_id' => auth()->id(),
            'content' => $request->input('content'),
        ]);

        return redirect('/dashboard')->with('success', 'Thank you! Your suggestion has been submitted.');
    }
}
