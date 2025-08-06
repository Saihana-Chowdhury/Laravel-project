@extends('layouts.app')

@section('title', 'Services - Laravel Blade App')

@section('content')
<div class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Our Services</h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                We provide comprehensive Laravel development services to help you build modern, scalable web applications.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Web Development -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover-lift">
                <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-8">
                    <i class="fas fa-code text-4xl text-white mb-4"></i>
                    <h3 class="text-2xl font-bold text-white">Web Development</h3>
                </div>
                <div class="p-6">
                    <p class="text-gray-600 mb-6">
                        Custom web applications built with Laravel, featuring modern design and robust functionality.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600 mb-6">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Laravel Framework
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Responsive Design
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Database Integration
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            API Development
                        </li>
                    </ul>
                    <div class="text-center">
                        <span class="text-3xl font-bold text-indigo-600">$2,999</span>
                        <span class="text-gray-500">/project</span>
                    </div>
                </div>
            </div>

            <!-- E-commerce Solutions -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover-lift">
                <div class="bg-gradient-to-r from-green-500 to-teal-600 px-6 py-8">
                    <i class="fas fa-shopping-cart text-4xl text-white mb-4"></i>
                    <h3 class="text-2xl font-bold text-white">E-commerce Solutions</h3>
                </div>
                <div class="p-6">
                    <p class="text-gray-600 mb-6">
                        Complete e-commerce platforms with payment integration, inventory management, and more.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600 mb-6">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Shopping Cart
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Payment Gateway
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Order Management
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Admin Dashboard
                        </li>
                    </ul>
                    <div class="text-center">
                        <span class="text-3xl font-bold text-green-600">$4,999</span>
                        <span class="text-gray-500">/project</span>
                    </div>
                </div>
            </div>

            <!-- API Development -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover-lift">
                <div class="bg-gradient-to-r from-blue-500 to-cyan-600 px-6 py-8">
                    <i class="fas fa-exchange-alt text-4xl text-white mb-4"></i>
                    <h3 class="text-2xl font-bold text-white">API Development</h3>
                </div>
                <div class="p-6">
                    <p class="text-gray-600 mb-6">
                        RESTful APIs and GraphQL endpoints for mobile apps and third-party integrations.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600 mb-6">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            RESTful APIs
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Authentication
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Documentation
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Rate Limiting
                        </li>
                    </ul>
                    <div class="text-center">
                        <span class="text-3xl font-bold text-blue-600">$1,999</span>
                        <span class="text-gray-500">/project</span>
                    </div>
                </div>
            </div>

            <!-- Maintenance & Support -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover-lift">
                <div class="bg-gradient-to-r from-yellow-500 to-orange-600 px-6 py-8">
                    <i class="fas fa-tools text-4xl text-white mb-4"></i>
                    <h3 class="text-2xl font-bold text-white">Maintenance & Support</h3>
                </div>
                <div class="p-6">
                    <p class="text-gray-600 mb-6">
                        Ongoing maintenance, updates, and technical support for your Laravel applications.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600 mb-6">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Security Updates
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Bug Fixes
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Performance Optimization
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            24/7 Support
                        </li>
                    </ul>
                    <div class="text-center">
                        <span class="text-3xl font-bold text-yellow-600">$299</span>
                        <span class="text-gray-500">/month</span>
                    </div>
                </div>
            </div>

            <!-- Consulting -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover-lift">
                <div class="bg-gradient-to-r from-purple-500 to-pink-600 px-6 py-8">
                    <i class="fas fa-lightbulb text-4xl text-white mb-4"></i>
                    <h3 class="text-2xl font-bold text-white">Technical Consulting</h3>
                </div>
                <div class="p-6">
                    <p class="text-gray-600 mb-6">
                        Expert guidance on Laravel best practices, architecture design, and technology decisions.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600 mb-6">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Architecture Review
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Code Review
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Performance Audit
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Technology Stack
                        </li>
                    </ul>
                    <div class="text-center">
                        <span class="text-3xl font-bold text-purple-600">$150</span>
                        <span class="text-gray-500">/hour</span>
                    </div>
                </div>
            </div>

            <!-- Training -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover-lift">
                <div class="bg-gradient-to-r from-red-500 to-pink-600 px-6 py-8">
                    <i class="fas fa-graduation-cap text-4xl text-white mb-4"></i>
                    <h3 class="text-2xl font-bold text-white">Laravel Training</h3>
                </div>
                <div class="p-6">
                    <p class="text-gray-600 mb-6">
                        Comprehensive Laravel training programs for individuals and teams.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600 mb-6">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Beginner to Advanced
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Hands-on Projects
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Certification
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Ongoing Support
                        </li>
                    </ul>
                    <div class="text-center">
                        <span class="text-3xl font-bold text-red-600">$899</span>
                        <span class="text-gray-500">/course</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="mt-16 text-center">
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Ready to Get Started?</h2>
            <p class="text-xl text-gray-600 mb-8">
                Contact us today to discuss your project requirements and get a custom quote.
            </p>
            <a href="{{ route('contact') }}" 
               class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition-colors inline-flex items-center">
                <i class="fas fa-envelope mr-2"></i>
                Get a Quote
            </a>
        </div>
    </div>
</div>
@endsection