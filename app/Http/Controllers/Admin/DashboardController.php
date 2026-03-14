<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Contact;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show Admin Dashboard
     */
    public function index()
    {
        $totalServices = Service::count();
        $totalContacts = Contact::count();
        $recentContacts = Contact::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalServices',
            'totalContacts',
            'recentContacts'
        ));
    }
}