<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="py-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Company Info -->
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center mb-4">
                    <i class="fas fa-leaf text-indigo-400 text-2xl mr-2"></i>
                    <span class="text-xl font-bold text-white">Laravel App</span>
                </div>
                <p class="text-gray-300 mb-4">
                    A modern, responsive Laravel application built with Blade templates, 
                    Tailwind CSS, and best practices for maintainable web development.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-300 hover:text-indigo-400 transition-colors">
                        <i class="fab fa-facebook-f text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-300 hover:text-indigo-400 transition-colors">
                        <i class="fab fa-twitter text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-300 hover:text-indigo-400 transition-colors">
                        <i class="fab fa-linkedin-in text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-300 hover:text-indigo-400 transition-colors">
                        <i class="fab fa-github text-xl"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-white font-semibold mb-4">Quick Links</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('home') }}" class="text-gray-300 hover:text-indigo-400 transition-colors">
                            <i class="fas fa-home mr-2"></i>Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" class="text-gray-300 hover:text-indigo-400 transition-colors">
                            <i class="fas fa-info-circle mr-2"></i>About Us
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('services') }}" class="text-gray-300 hover:text-indigo-400 transition-colors">
                            <i class="fas fa-cogs mr-2"></i>Services
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="text-gray-300 hover:text-indigo-400 transition-colors">
                            <i class="fas fa-envelope mr-2"></i>Contact
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 class="text-white font-semibold mb-4">Contact Info</h3>
                <ul class="space-y-2 text-gray-300">
                    <li class="flex items-center">
                        <i class="fas fa-map-marker-alt mr-2 text-indigo-400"></i>
                        123 Laravel Street, PHP City
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-phone mr-2 text-indigo-400"></i>
                        +1 (555) 123-4567
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-envelope mr-2 text-indigo-400"></i>
                        info@laravelapp.com
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-clock mr-2 text-indigo-400"></i>
                        Mon - Fri: 9:00 AM - 6:00 PM
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom Footer -->
        <div class="border-t border-gray-700 mt-8 pt-6">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-300 text-sm">
                    © {{ date('Y') }} Laravel App. All rights reserved.
                </p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="text-gray-300 hover:text-indigo-400 text-sm transition-colors">
                        Privacy Policy
                    </a>
                    <a href="#" class="text-gray-300 hover:text-indigo-400 text-sm transition-colors">
                        Terms of Service
                    </a>
                    <a href="#" class="text-gray-300 hover:text-indigo-400 text-sm transition-colors">
                        Cookie Policy
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>