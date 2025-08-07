<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::where('nationality', 'سعودي')->latest()->get();
        return view('pages.reviews', compact('reviews'));
    }
}
