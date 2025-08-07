<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Suggestion;
use Illuminate\Http\Request;

class SuggestionAdminController extends Controller
{
    public function index()
    {
        $suggestions = Suggestion::with('user')->latest()->paginate(10);
        return view('admin.suggestions.index', compact('suggestions'));
    }

    public function show($id)
    {
        $suggestion = Suggestion::with('user')->findOrFail($id);
        return view('admin.suggestions.show', compact('suggestion'));
    }

    public function destroy($id)
    {
        $suggestion = Suggestion::findOrFail($id);
        $suggestion->delete();

        return redirect()->route('suggestions.index')->with('success', 'Suggestion deleted.');
    }

}
