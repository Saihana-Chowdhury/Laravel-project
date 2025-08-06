<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Home route
Route::get('/', function () {
    return view('home');
})->name('home');

// About route
Route::get('/about', function () {
    return view('about');
})->name('about');

// Services route
Route::get('/services', function () {
    return view('services');
})->name('services');

// Contact routes
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'subject' => 'required|string|max:255',
        'message' => 'required|string|max:1000',
    ]);

    // Here you would typically send an email or save to database
    // For now, we'll just return a success message

    return redirect()->route('contact')->with('success', 'Thank you for your message! We will get back to you soon.');
})->name('contact.submit');

// Registration routes
Route::get('/register', function () {
    return view('register');
})->name('register');

Route::post('/register', function (Request $request) {
    $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email|max:255',
        'phone' => 'nullable|string|max:20',
        'password' => 'required|string|min:8|confirmed',
        'terms' => 'required|accepted',
    ]);

    // Here you would typically create the user account
    // For demonstration purposes, we'll just return success

    return redirect()->route('login')->with('success', 'Account created successfully! Please sign in.');
})->name('register.submit');

// Login routes (basic implementation)
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // Here you would typically authenticate the user
    // For demonstration purposes, we'll just redirect

    return redirect()->route('home')->with('success', 'Welcome back!');
})->name('login.submit');

// Logout route
Route::post('/logout', function () {
    // Here you would typically log out the user
    return redirect()->route('home')->with('success', 'You have been logged out successfully.');
})->name('logout');

// Dashboard route (for authenticated users)
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');
