<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    /**
     * Display All Services
     */
    public function index()
    {
        $services = Service::latest()->get();

        return view('frontend.services', compact('services'));
    }

    /**
     * Display Single Service
     */
    public function show($slug)
    {
        $service = Service::where('slug', $slug)->firstOrFail();

        return view('frontend.service-detail', compact('service'));
    }
}