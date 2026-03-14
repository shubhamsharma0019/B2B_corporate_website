<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    /**
     * Show Contact Page
     */
    public function index()
    {
        return view('frontend.contact');
    }

    /**
     * Store Contact Form Data
     */
    public function store(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'message' => 'required|string',
        ]);

        // Save to database
        Contact::create($validated);

        // Redirect with success message
        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }
}