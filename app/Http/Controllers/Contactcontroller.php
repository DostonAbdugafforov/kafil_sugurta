<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{

    public function show()
    {
        return view('contact');
    }


    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'phone'   => ['nullable', 'string', 'max:30'],
            'email'   => ['required', 'email', 'max:255'],
            'topic'   => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ], [
            'name.required'    => 'Ismingizni kiriting.',
            'email.required'   => 'Email manzilingizni kiriting.',
            'email.email'      => "Email manzil noto'g'ri formatda.",
            'message.required' => 'Xabar matnini kiriting.',
        ]);

        Contact::create($validated);

        return back()
            ->with('success', "Xabaringiz uchun rahmat! Tez orada siz bilan bog'lanamiz.")
            ->with('scrollTo', 'contact-form');
    }
}