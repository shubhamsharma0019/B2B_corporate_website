<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;

class HomeController extends Controller
{
    /**
     * Display Home Page
     */
    public function index()
    {
        // Get latest services (for homepage preview)
        $services = Service::latest()->take(6)->get();

        return view('frontend.home', compact('services'));
    }
}