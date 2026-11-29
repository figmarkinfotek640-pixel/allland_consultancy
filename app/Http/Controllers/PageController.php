<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Service;
use App\Models\Review;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        $reviews = Review::active()->ordered()->get();
        return view('about', compact('reviews'));
    }
}

