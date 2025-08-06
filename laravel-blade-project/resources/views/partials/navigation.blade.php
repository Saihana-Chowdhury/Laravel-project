<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-16">
        <!-- Primary Navigation Menu -->
        <div class="flex items-center">
            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-4">
                    <a href="{{ route('home') }}" 
                       class="text-white hover:bg-indigo-500 hover:bg-opacity-75 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('home') ? 'bg-indigo-700' : '' }}">
                        <i class="fas fa-home mr-1"></i>
                        Home
                    </a>
                    
                    <a href="{{ route('about') }}" 
                       class="text-indigo-200 hover:text-white hover:bg-indigo-500 hover:bg-opacity-75 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('about') ? 'bg-indigo-700 text-white' : '' }}">
                        <i class="fas fa-info-circle mr-1"></i>
                        About
                    </a>
                    
                    <a href="{{ route('services') }}" 
                       class="text-indigo-200 hover:text-white hover:bg-indigo-500 hover:bg-opacity-75 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('services') ? 'bg-indigo-700 text-white' : '' }}">
                        <i class="fas fa-cogs mr-1"></i>
                        Services
                    </a>
                    
                    <a href="{{ route('contact') }}" 
                       class="text-indigo-200 hover:text-white hover:bg-indigo-500 hover:bg-opacity-75 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('contact') ? 'bg-indigo-700 text-white' : '' }}">
                        <i class="fas fa-envelope mr-1"></i>
                        Contact
                    </a>
                </div>
            </div>
        </div>

        <!-- Mobile menu button -->
        <div class="md:hidden">
            <button type="button" 
                    class="bg-indigo-600 inline-flex items-center justify-center p-2 rounded-md text-indigo-200 hover:text-white hover:bg-indigo-500 hover:bg-opacity-75 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-indigo-600 focus:ring-white"
                    aria-controls="mobile-menu" 
                    aria-expanded="false"
                    onclick="toggleMobileMenu()">
                <span class="sr-only">Open main menu</span>
                <i class="fas fa-bars text-lg"></i>
            </button>
        </div>
    </div>
</div>

<!-- Mobile menu -->
<div class="md:hidden hidden" id="mobile-menu">
    <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 bg-indigo-700">
        <a href="{{ route('home') }}" 
           class="text-white hover:bg-indigo-500 hover:bg-opacity-75 block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('home') ? 'bg-indigo-800' : '' }}">
            <i class="fas fa-home mr-2"></i>
            Home
        </a>
        
        <a href="{{ route('about') }}" 
           class="text-indigo-200 hover:text-white hover:bg-indigo-500 hover:bg-opacity-75 block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('about') ? 'bg-indigo-800 text-white' : '' }}">
            <i class="fas fa-info-circle mr-2"></i>
            About
        </a>
        
        <a href="{{ route('services') }}" 
           class="text-indigo-200 hover:text-white hover:bg-indigo-500 hover:bg-opacity-75 block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('services') ? 'bg-indigo-800 text-white' : '' }}">
            <i class="fas fa-cogs mr-2"></i>
            Services
        </a>
        
        <a href="{{ route('contact') }}" 
           class="text-indigo-200 hover:text-white hover:bg-indigo-500 hover:bg-opacity-75 block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('contact') ? 'bg-indigo-800 text-white' : '' }}">
            <i class="fas fa-envelope mr-2"></i>
            Contact
        </a>
    </div>
</div>

<script>
function toggleMobileMenu() {
    const mobileMenu = document.getElementById('mobile-menu');
    mobileMenu.classList.toggle('hidden');
}
</script>