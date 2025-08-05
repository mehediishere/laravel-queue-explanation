<?php

namespace App\Http\Controllers;

use App\Mail\RegistrationSuccessMail;
use App\Mail\UserReportMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('pages.auth.register');
    }

    public function handleForm(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt('12345678'),
        ]);

        Mail::to($validated['email'])->send(new RegistrationSuccessMail($request));
        Mail::to('admin@laravelqueue.com')->send(new UserReportMail());

        // For now, just return success message
        return back()->with('success', 'Registration successful!');
    }
}
