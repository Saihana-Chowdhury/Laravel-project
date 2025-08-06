@extends('layouts.app')

@section('title', 'Home - Laravel Blade App')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 animate-fade-in">
                Welcome to Laravel Blade App
            </h1>
            <p class="text-xl md:text-2xl mb-8 text-indigo-100 max-w-3xl mx-auto">
                A modern, responsive web application built with Laravel Blade templates, 
                showcasing best practices in web development.
            </p>
            <div class="space-x-4">
                <a href="{{ route('register') }}" 
                   class="bg-white text-indigo-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors inline-flex items-center">
                    <i class="fas fa-rocket mr-2"></i>
                    Get Started
                </a>
                <a href="{{ route('about') }}" 
                   class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-indigo-600 transition-colors inline-flex items-center">
                    <i class="fas fa-info-circle mr-2"></i>
                    Learn More
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Why Choose Our Platform?
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Built with modern technologies and best practices for optimal performance and user experience.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="bg-white rounded-lg shadow-md p-8 text-center hover-lift">
                <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-bolt text-2xl text-indigo-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Lightning Fast</h3>
                <p class="text-gray-600">
                    Optimized for speed with modern caching techniques and efficient database queries.
                </p>
            </div>
            
            <!-- Feature 2 -->
            <div class="bg-white rounded-lg shadow-md p-8 text-center hover-lift">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-shield-alt text-2xl text-green-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Secure & Reliable</h3>
                <p class="text-gray-600">
                    Built with security in mind, featuring CSRF protection, input validation, and more.
                </p>
            </div>
            
            <!-- Feature 3 -->
            <div class="bg-white rounded-lg shadow-md p-8 text-center hover-lift">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-mobile-alt text-2xl text-blue-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Mobile Responsive</h3>
                <p class="text-gray-600">
                    Fully responsive design that works perfectly on all devices and screen sizes.
                </p>
            </div>
            
            <!-- Feature 4 -->
            <div class="bg-white rounded-lg shadow-md p-8 text-center hover-lift">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-code text-2xl text-purple-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Clean Code</h3>
                <p class="text-gray-600">
                    Well-structured, maintainable code following Laravel best practices and conventions.
                </p>
            </div>
            
            <!-- Feature 5 -->
            <div class="bg-white rounded-lg shadow-md p-8 text-center hover-lift">
                <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-users text-2xl text-yellow-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">User Friendly</h3>
                <p class="text-gray-600">
                    Intuitive interface designed with user experience and accessibility in mind.
                </p>
            </div>
            
            <!-- Feature 6 -->
            <div class="bg-white rounded-lg shadow-md p-8 text-center hover-lift">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-headset text-2xl text-red-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">24/7 Support</h3>
                <p class="text-gray-600">
                    Dedicated support team ready to help you with any questions or issues.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-indigo-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl font-bold mb-2">10k+</div>
                <div class="text-indigo-200">Happy Users</div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">99.9%</div>
                <div class="text-indigo-200">Uptime</div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">24/7</div>
                <div class="text-indigo-200">Support</div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">5★</div>
                <div class="text-indigo-200">Rating</div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
            Ready to Get Started?
        </h2>
        <p class="text-xl text-gray-600 mb-8">
            Join thousands of users who trust our platform for their web development needs.
        </p>
        <div class="space-x-4">
            <a href="{{ route('register') }}" 
               class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition-colors inline-flex items-center">
                <i class="fas fa-user-plus mr-2"></i>
                Create Account
            </a>
            <a href="{{ route('contact') }}" 
               class="border-2 border-indigo-600 text-indigo-600 px-8 py-3 rounded-lg font-semibold hover:bg-indigo-600 hover:text-white transition-colors inline-flex items-center">
                <i class="fas fa-envelope mr-2"></i>
                Contact Us
            </a>
        </div>
    </div>
</section>
@endsection