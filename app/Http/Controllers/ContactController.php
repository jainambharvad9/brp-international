<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display contact form page
     * 
     * Route: GET /contact
     * Shows contact form with all fields: name, email, phone, message
     */
    public function index()
    {
        // Return contact form view
        return view('pages.contact');
    }

    /**
     * Handle contact form submission
     * 
     * Route: POST /contact
     * Validates form data and saves to contacts table
     * Shows success message on completion
     */
    public function store(Request $request)
    {
        // Validate incoming form data
        // name: required string, max 255 characters
        // email: required valid email format, max 255 characters
        // phone: optional string, max 20 characters (for international numbers)
        // message: required string, max 2000 characters
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:255'
            ],
            'email' => [
                'required',
                'email',
                'max:255'
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20'
            ],
            'message' => [
                'required',
                'string',
                'min:10',
                'max:2000'
            ],
        ], [
            'name.required' => 'Please enter your full name.',
            'name.min' => 'Name must be at least 3 characters long.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'message.required' => 'Please enter your message.',
            'message.min' => 'Message must be at least 10 characters long.',
        ]);

        // Save validated data to contacts table
        // Uses Contact model's create() method to insert into database
        // All validated fields are automatically saved
        Contact::create($validated);

        // Redirect back to contact page with success message
        // Message displays in the contact form view using session flash
        return back()->with('success', 'Thank you for contacting us! We will review your message and get back to you within 24 hours.');
    }
}
