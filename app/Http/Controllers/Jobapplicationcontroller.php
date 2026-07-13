<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{

    public function show()
    {
        return view('careers');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255'],
            'phone'     => ['nullable', 'string', 'max:30'],
            'position'  => ['nullable', 'string', 'max:255'],
            'message'   => ['nullable', 'string', 'max:3000'],
            'resume'    => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'], // 5 MB gacha
        ], [
            'full_name.required' => 'Ism-familiyangizni kiriting.',
            'email.required'     => 'Email manzilingizni kiriting.',
            'email.email'        => "Email manzil noto'g'ri formatda.",
            'resume.required'    => 'Rezyume faylini biriktiring.',
            'resume.mimes'       => 'Rezyume faqat PDF, DOC yoki DOCX formatida bo\'lishi kerak.',
            'resume.max'         => "Fayl hajmi 5 MB dan oshmasligi kerak.",
        ]);

        $path = $request->file('resume')->store('resumes', 'public');

        JobApplication::create([
            'full_name'   => $validated['full_name'],
            'email'       => $validated['email'],
            'phone'       => $validated['phone'] ?? null,
            'position'    => $validated['position'] ?? null,
            'message'     => $validated['message'] ?? null,
            'resume_path' => $path,
        ]);

        return back()->with('success', "Rezyumeingiz uchun rahmat! Mos vakansiya bo'lganda siz bilan bog'lanamiz.");
    }
}