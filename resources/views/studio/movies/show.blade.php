<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Details - Studio Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <x-navigation />

    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="px-4 py-6 sm:px-0">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Movie Details</h2>
                        <div class="space-x-2">
                            <a href="{{ route('studio.movies.edit', $movie) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Edit Movie
                            </a>
                            <a href="{{ route('studio.movies.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Back to Movies
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-700 mb-4">Movie Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="font-medium text-gray-600">Movie ID:</span>
                                    <span class="ml-2 text-gray-900">{{ $movie->id }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Title:</span>
                                    <span class="ml-2 text-gray-900">{{ $movie->title }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Category:</span>
                                    <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                        {{ $movie->category->name }}
                                    </span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Release Year:</span>
                                    <span class="ml-2 text-gray-900">{{ $movie->release_year }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Studio:</span>
                                    <span class="ml-2 text-gray-900">{{ $movie->studio->name }}</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-700 mb-4">Movie Trailer</h3>
                            @if($movie->trailer_url)
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <video controls class="w-full max-w-md h-auto">
                                        <source src="{{ asset('storage/' . $movie->trailer_url) }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                    <div class="mt-2">
                                        <a href="{{ asset('storage/' . $movie->trailer_url) }}" target="_blank" class="text-blue-600 hover:text-blue-900 text-sm">
                                            Open in new tab
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <p class="text-gray-700">No trailer uploaded for this movie.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-6">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4">Description</h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-900 whitespace-pre-wrap">{{ $movie->description }}</p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-700">Movie Parts</h3>
                            <a href="{{ route('studio.movies.parts.create', $movie) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                Add New Part
                            </a>
                        </div>
                        @if($movie->movieParts->count() > 0)
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach($movie->movieParts as $part)
                                        <div class="bg-white p-3 rounded border border-gray-200">
                                            <h4 class="font-semibold text-gray-800">
                                                {{ ucfirst($part->part_type) }} {{ $part->part_number }}
                                            </h4>
                                            <p class="text-sm text-gray-600">Duration: {{ $part->duration ?? 'N/A' }}</p>
                                            @if($part->video_url)
                                                <a href="{{ asset('storage/' . $part->video_url) }}" target="_blank" class="text-blue-600 hover:text-blue-900 text-sm mt-2 inline-block">
                                                    Watch Part
                                                </a>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                                <div class="mt-4">
                                    <a href="{{ route('studio.movies.parts.index', $movie) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                        Manage All Parts ({{ $movie->movieParts->count() }})
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">No parts found</h3>
                                    <p class="mt-1 text-sm text-gray-500">Get started by adding your first movie part.</p>
                                    <div class="mt-6">
                                        <a href="{{ route('studio.movies.parts.create', $movie) }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                            </svg>
                                            Add Movie Part
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="mt-6">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4">System Information</h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <span class="font-medium text-gray-600">Created:</span>
                                    <span class="ml-2 text-gray-900">{{ $movie->created_at->format('M d, Y H:i') }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Last Updated:</span>
                                    <span class="ml-2 text-gray-900">{{ $movie->updated_at->format('M d, Y H:i') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
