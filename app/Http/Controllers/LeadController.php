<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;
use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;

class LeadController extends Controller
{
    public function store(Request $request)
    {
        // Validate data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'locations' => 'nullable|integer',
            'region' => 'nullable|string|max:255',
            'technologies' => 'nullable|string',
            'services' => 'nullable|string',
            'contact_time' => 'nullable|string',
        ]);

        // Save to database
        $lead = Lead::create($validated);

        // Send email
Mail::to(env('MAIL_FROM_ADDRESS'))
    ->send(new ContactMail($validated));

        return back()->with('success', 'Form submitted successfully!');
    }
}