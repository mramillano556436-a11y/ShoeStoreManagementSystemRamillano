<nav class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo/Home -->
            <div class="flex-shrink-0">
                <a href="{{ route('dashboard') }}" class="text-2xl font-bold text-blue-600">
                    Shoe Store
                </a>
            </div>

            <!-- Navigation Links -->
            <div class="hidden md:flex space-x-4">
                <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    Dashboard
                </a>
                <a href="{{ route('shoes.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('shoes.*') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    Products
                </a>
                <a href="{{ route('orders.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('orders.*') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    Orders
                </a>
                <a href="{{ route('payments.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('payments.*') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    Payments
                </a>
            </div>

            <!-- User Menu -->
            <div class="hidden md:flex items-center space-x-4">
                <a href="{{ route('profile.edit') }}" class="text-gray-700 hover:text-gray-900">
                    {{ Auth::user()->name }}
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-gray-700 hover:text-gray-900">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
