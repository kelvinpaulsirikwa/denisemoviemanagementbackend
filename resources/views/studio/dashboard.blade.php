<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studio Dashboard - {{ $studio->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <x-navigation />

    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="px-4 py-6 sm:px-0">
            <!-- Studio Header -->
            <div class="bg-white shadow-lg rounded-xl overflow-hidden mb-8 border border-gray-100">
                <div class="bg-gradient-to-r from-purple-600 to-blue-600 p-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            @if($studio->logo)
                                <img src="{{ asset('storage/' . $studio->logo) }}" alt="{{ $studio->name }}" class="h-20 w-20 rounded-full border-4 border-white shadow-lg mr-6">
                            @else
                                <div class="h-20 w-20 bg-white rounded-full border-4 border-white shadow-lg mr-6 flex items-center justify-center">
                                    <span class="text-purple-600 text-2xl font-bold">{{ substr($studio->name, 0, 2) }}</span>
                                </div>
                            @endif
                            <div class="text-white">
                                <h1 class="text-4xl font-bold mb-2">{{ $studio->name }}</h1>
                                <p class="text-purple-100 text-lg">{{ $studio->email }} • {{ $studio->phone_number }}</p>
                            </div>
                        </div>
                        <div class="text-right text-white">
                            <p class="text-sm text-purple-100">Studio ID: #{{ $studio->id }}</p>
                            <p class="text-sm text-purple-100">Member since: {{ $studio->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Total Movies</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $totalMovies }}</p>
                            <p class="text-xs text-gray-500 mt-1">Content library</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 16h4m10 0h4"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Total Parts</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $totalParts }}</p>
                            <p class="text-xs text-gray-500 mt-1">Video content</p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Storage Used</p>
                            <p class="text-3xl font-bold text-gray-900">{{ number_format($totalStorageSize / 1048576, 1) }}</p>
                            <p class="text-xs text-gray-500 mt-1">Megabytes</p>
                        </div>
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Avg Parts/Movie</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $totalMovies > 0 ? number_format($totalParts / $totalMovies, 1) : '0' }}</p>
                            <p class="text-xs text-gray-500 mt-1">Content density</p>
                        </div>
                        <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts and Details -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <!-- Parts by Type Chart -->
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-semibold text-gray-900">Content by Type</h3>
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="h-64 mb-6">
                        <canvas id="partsByTypeChart"></canvas>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        @foreach($partsByType as $type => $count)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                                    <span class="text-sm font-medium text-gray-700">{{ ucfirst($type) }}</span>
                                </div>
                                <span class="text-sm font-bold text-gray-900">{{ $count }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Movies by Category Chart -->
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-semibold text-gray-900">Movies by Category</h3>
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="h-64 mb-6">
                        <canvas id="moviesByCategoryChart"></canvas>
                    </div>
                    <div class="space-y-3">
                        @foreach($moviesByCategory as $category => $count)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                    <span class="text-sm font-medium text-gray-700">{{ $category }}</span>
                                </div>
                                <span class="text-sm font-bold text-gray-900">{{ $count }} movies</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Storage Breakdown -->
            <div class="bg-white overflow-hidden shadow rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Storage Breakdown</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-600">{{ number_format($trailerSize / 1048576, 2) }} MB</div>
                            <div class="text-sm text-gray-600">Movie Trailers</div>
                            <div class="text-xs text-gray-500">{{ $totalMovies > 0 ? number_format(($trailerSize / $totalStorageSize) * 100, 1) : 0 }}% of total</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600">{{ number_format($partsSize / 1048576, 2) }} MB</div>
                            <div class="text-sm text-gray-600">Movie Parts</div>
                            <div class="text-xs text-gray-500">{{ $totalStorageSize > 0 ? number_format(($partsSize / $totalStorageSize) * 100, 1) : 0 }}% of total</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-purple-600">{{ number_format($totalStorageSize / 1048576, 2) }} MB</div>
                            <div class="text-sm text-gray-600">Total Storage</div>
                            <div class="text-xs text-gray-500">100% of usage</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity & Top Movies -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Recent Activity -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Recent Activity</h3>
                        <div class="space-y-3">
                            @forelse($latestActivity as $activity)
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0 text-2xl">{{ $activity['icon'] }}</div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $activity['title'] }}</p>
                                        <p class="text-sm text-gray-500">{{ $activity['action'] }} • {{ $activity['time'] }}</p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">No recent activity</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Movies with Most Parts -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Movies with Most Parts</h3>
                        <div class="space-y-3">
                            @forelse($moviesWithMostParts as $movie)
                                <div class="flex justify-between items-center">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $movie->title }}</p>
                                        <p class="text-sm text-gray-500">{{ $movie->movie_parts_count }} parts</p>
                                    </div>
                                    <a href="{{ route('studio.movies.show', $movie) }}" class="text-blue-600 hover:text-blue-900 text-sm">
                                        View
                                    </a>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">No movies yet</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Issues & Recommendations -->
            <div class="bg-white overflow-hidden shadow rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Issues & Recommendations</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-sm font-medium text-gray-700 mb-3">Incomplete Content</h4>
                            <div class="space-y-2">
                                @if($moviesWithoutTrailers > 0)
                                    <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 text-yellow-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                            </svg>
                                            <span class="text-sm text-yellow-800">{{ $moviesWithoutTrailers }} movies without trailers</span>
                                        </div>
                                        <a href="{{ route('studio.movies.index') }}" class="text-yellow-600 hover:text-yellow-800 text-sm">Fix</a>
                                    </div>
                                @endif

                                @if($partsWithoutDuration > 0)
                                    <div class="flex items-center justify-between p-3 bg-orange-50 rounded-lg">
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 text-orange-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span class="text-sm text-orange-800">{{ $partsWithoutDuration }} parts without duration</span>
                                        </div>
                                        <a href="{{ route('studio.movies.index') }}" class="text-orange-600 hover:text-orange-800 text-sm">Fix</a>
                                    </div>
                                @endif

                                @if($moviesWithoutTrailers == 0 && $partsWithoutDuration == 0)
                                    <div class="flex items-center p-3 bg-green-50 rounded-lg">
                                        <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span class="text-sm text-green-800">All content is complete!</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div>
                            <h4 class="text-sm font-medium text-gray-700 mb-3">Quick Actions</h4>
                            <div class="space-y-2">
                                <a href="{{ route('studio.movies.create') }}" class="block w-full text-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                    Add New Movie
                                </a>
                                <a href="{{ route('studio.movies.index') }}" class="block w-full text-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                                    Manage Movies
                                </a>
                                <a href="{{ route('profile.edit') }}" class="block w-full text-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                                    Edit Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Movies -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Recent Movies</h3>
                        <a href="{{ route('studio.movies.index') }}" class="text-blue-600 hover:text-blue-900 text-sm">View All</a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @forelse($recentMovies as $movie)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <h4 class="font-medium text-gray-900 truncate">{{ $movie->title }}</h4>
                                <p class="text-sm text-gray-600">{{ $movie->category->name ?? 'No Category' }}</p>
                                <p class="text-sm text-gray-500">{{ $movie->movieParts->count() }} parts</p>
                                <div class="mt-2 flex justify-between items-center">
                                    <span class="text-xs text-gray-400">{{ $movie->created_at->format('M d, Y') }}</span>
                                    <a href="{{ route('studio.movies.show', $movie) }}" class="text-blue-600 hover:text-blue-900 text-sm">
                                        View
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full text-center py-8">
                                <p class="text-gray-500">No movies yet. <a href="{{ route('studio.movies.create') }}" class="text-blue-600 hover:text-blue-900">Create your first movie</a>.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Parts by Type Chart
        const partsByTypeCtx = document.getElementById('partsByTypeChart').getContext('2d');
        new Chart(partsByTypeCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode(array_keys($partsByType)) !!},
                datasets: [{
                    data: {!! json_encode(array_values($partsByType)) !!},
                    backgroundColor: [
                        '#3B82F6',
                        '#10B981',
                        '#F59E0B',
                        '#EF4444',
                        '#8B5CF6'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Movies by Category Chart
        const moviesByCategoryCtx = document.getElementById('moviesByCategoryChart').getContext('2d');
        new Chart(moviesByCategoryCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_keys($moviesByCategory)) !!},
                datasets: [{
                    data: {!! json_encode(array_values($moviesByCategory)) !!},
                    backgroundColor: '#3B82F6',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
