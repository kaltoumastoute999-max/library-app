<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * Show the registration form.
     */
    public function showForm()
    {
        return view('register'); // Blade file: resources/views/register.blade.php
    }

    /**
     * Handle the form submission and create a new user.
     */
    public function store(Request $request)
    {
        // Validate the input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:8',
            'cv' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        // Create the user
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Handle CV upload if a file was provided
        if ($request->hasFile('cv')) {
            $path = $request->file('cv')->store('cvs', 'public'); // storage/app/public/cvs
            $user->cv = $path;
            $user->save();
        }

        // Redirect to login page with success message
        return redirect()->route('login')->with('success', 'Account created successfully!');
    }
}
