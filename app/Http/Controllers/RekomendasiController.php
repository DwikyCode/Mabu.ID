<?php

namespace App\Http\Controllers;

use App\Services\JobRecommendationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RekomendasiController extends Controller
{
    public function __invoke(Request $request, JobRecommendationService $recommender): View
    {
        return view('mabu.rekomendasi', $recommender->recommendFor($request->user()));
    }
}
