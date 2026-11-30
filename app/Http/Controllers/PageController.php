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
        try {
            $reviews = Review::active()->ordered()->get();
        } catch (\Throwable $e) {
            $reviews = collect();
        }
        return view('about', compact('reviews'));
    }
}

