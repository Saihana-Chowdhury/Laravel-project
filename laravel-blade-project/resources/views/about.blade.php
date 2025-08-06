@extends('layouts.app')

@section('title', 'About Us - Laravel Blade App')

@section('content')
<div class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">About Us</h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                We're passionate about creating modern, maintainable web applications using Laravel and Blade templates.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mb-16">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Our Mission</h2>
                <p class="text-lg text-gray-600 mb-6">
                    To demonstrate the power and flexibility of Laravel Blade templates in creating 
                    dynamic, responsive, and maintainable web applications.
                </p>
                <p class="text-lg text-gray-600">
                    This project showcases best practices in Laravel development, including proper 
                    use of layouts, components, directives, and form handling.
                </p>
            </div>
            <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg p-8 text-white">
                <div class="text-center">
                    <i class="fas fa-code text-6xl mb-6"></i>
                    <h3 class="text-2xl font-bold mb-4">Built with Laravel</h3>
                    <p class="text-indigo-100">
                        Leveraging the power of Laravel's Blade templating engine for clean, 
                        maintainable code.
                    </p>
                </div>
            </div>
        </div>

        <!-- Technologies Used -->
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">Technologies Used</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-8">
                <div class="text-center">
                    <i class="fab fa-laravel text-4xl text-red-500 mb-4"></i>
                    <h3 class="font-semibold text-gray-900">Laravel</h3>
                    <p class="text-gray-600 text-sm">PHP Framework</p>
                </div>
                <div class="text-center">
                    <i class="fab fa-html5 text-4xl text-orange-500 mb-4"></i>
                    <h3 class="font-semibold text-gray-900">HTML5</h3>
                    <p class="text-gray-600 text-sm">Markup Language</p>
                </div>
                <div class="text-center">
                    <i class="fab fa-css3-alt text-4xl text-blue-500 mb-4"></i>
                    <h3 class="font-semibold text-gray-900">Tailwind CSS</h3>
                    <p class="text-gray-600 text-sm">Styling Framework</p>
                </div>
                <div class="text-center">
                    <i class="fab fa-js-square text-4xl text-yellow-500 mb-4"></i>
                    <h3 class="font-semibold text-gray-900">JavaScript</h3>
                    <p class="text-gray-600 text-sm">Client-side Logic</p>
                </div>
            </div>
        </div>

        <!-- Features Demonstrated -->
        <div>
            <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">Features Demonstrated</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <i class="fas fa-layer-group text-2xl text-indigo-600 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Blade Layouts</h3>
                    <p class="text-gray-600">
                        Master layout with @extends, @section, and @yield directives for consistent page structure.
                    </p>
                </div>
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <i class="fas fa-puzzle-piece text-2xl text-green-600 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Components & Partials</h3>
                    <p class="text-gray-600">
                        Reusable components using @include directive for header, navigation, and footer.
                    </p>
                </div>
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <i class="fas fa-edit text-2xl text-blue-600 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Form Handling</h3>
                    <p class="text-gray-600">
                        Comprehensive form validation, CSRF protection, and error handling.
                    </p>
                </div>
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <i class="fas fa-mobile-alt text-2xl text-purple-600 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Responsive Design</h3>
                    <p class="text-gray-600">
                        Mobile-first responsive design using Tailwind CSS utility classes.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection