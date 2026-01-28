@auth
<nav class="bg-purple-600 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <h1 class="text-xl font-bold text-white">
                    @if(auth()->user()->role === 'admin')
                        Admin Dashboard
                    @elseif(auth()->user()->role === 'studio')
                        Studio Dashboard
                    @else
                        Dashboard
                    @endif
                </h1>
            </div>
            <div class="flex items-center space-x-4">
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="text-white hover:text-gray-200">Dashboard</a>
                    <a href="{{ route('admin.users.index') }}" class="text-white hover:text-gray-200">Users</a>
                    <a href="{{ route('admin.studios.index') }}" class="text-white hover:text-gray-200">Studios</a>
                    <a href="{{ route('profile.edit') }}" class="text-white hover:text-gray-200">Profile</a>
                @elseif(auth()->user()->role === 'studio')
                    <a href="{{ route('studio.dashboard') }}" class="text-white hover:text-gray-200">Dashboard</a>
                    <a href="{{ route('studio.movies.index') }}" class="text-white hover:text-gray-200">Movies</a>
                    <a href="{{ route('profile.edit') }}" class="text-white hover:text-gray-200">Profile</a>
                @else
                    <a href="{{ route('dashboard') }}" class="text-white hover:text-gray-200">Dashboard</a>
                    <a href="{{ route('profile.edit') }}" class="text-white hover:text-gray-200">Profile</a>
                @endif
                
                <span class="text-white">Welcome, {{ auth()->user()->name }}</span>
                
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
@endauth
