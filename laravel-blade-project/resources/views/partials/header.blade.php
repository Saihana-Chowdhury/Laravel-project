<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center py-4">
        <!-- Logo -->
        <div class="flex items-center">
            <a href="{{ route('home') }}" class="flex items-center">
                <i class="fas fa-leaf text-indigo-600 text-2xl mr-2"></i>
                <span class="text-xl font-bold text-gray-900">Laravel App</span>
            </a>
        </div>

        <!-- User Actions -->
        <div class="flex items-center space-x-4">
            @guest
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-indigo-600 font-medium">
                    <i class="fas fa-sign-in-alt mr-1"></i>
                    Login
                </a>
                <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 font-medium">
                    <i class="fas fa-user-plus mr-1"></i>
                    Register
                </a>
            @else
                <div class="flex items-center space-x-3">
                    <span class="text-gray-600">Welcome, {{ Auth::user()->name }}!</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-red-600 font-medium">
                            <i class="fas fa-sign-out-alt mr-1"></i>
                            Logout
                        </button>
                    </form>
                </div>
            @endguest
        </div>
    </div>
</div>