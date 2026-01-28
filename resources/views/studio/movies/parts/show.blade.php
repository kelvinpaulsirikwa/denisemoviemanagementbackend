<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Part Details - {{ $movie->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <x-navigation />

    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="px-4 py-6 sm:px-0">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">Movie Part Details</h2>
                            <p class="text-gray-600 mt-1">For movie: <strong>{{ $movie->title }}</strong></p>
                            <p class="text-gray-600">Part: <strong>{{ ucfirst($part->part_type) }} {{ $part->part_number }}</strong></p>
                        </div>
                        <div class="space-x-2">
                            <a href="{{ route('studio.movies.parts.edit', [$movie, $part]) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Edit Part
                            </a>
                            <a href="{{ route('studio.movies.parts.index', $movie) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Back to Parts
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Part Information -->
                        <div class="lg:col-span-1">
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Part Information</h3>
                                <div class="space-y-3">
                                    <div>
                                        <span class="font-medium text-gray-600">Part Type:</span>
                                        <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                            {{ ucfirst($part->part_type) }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-600">Part Number:</span>
                                        <span class="ml-2 text-gray-900">{{ $part->part_number }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-600">Duration:</span>
                                        <span class="ml-2 text-gray-900">{{ $part->duration ?: 'Not specified' }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-600">Movie:</span>
                                        <span class="ml-2 text-gray-900">{{ $movie->title }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Video Player -->
                        <div class="lg:col-span-2">
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Video Content</h3>
                                <div class="mb-4">
                                    <video controls class="w-full max-w-2xl h-auto">
                                        <source src="{{ asset('storage/' . $part->video_url) }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                                <div class="flex items-center space-x-4">
                                    <a href="{{ asset('storage/' . $part->video_url) }}" target="_blank" class="text-blue-600 hover:text-blue-900">
                                        <svg class="h-5 w-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                        </svg>
                                        Open in new tab
                                    </a>
                                    <span class="text-sm text-gray-500">
                                        File size: {{ number_format(filesize(storage_path('app/public/' . $part->video_url)) / 1048576, 2) }} MB
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">System Information</h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <span class="font-medium text-gray-600">Part ID:</span>
                                    <span class="ml-2 text-gray-900">{{ $part->id }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Created:</span>
                                    <span class="ml-2 text-gray-900">{{ $part->created_at->format('M d, Y H:i') }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Last Updated:</span>
                                    <span class="ml-2 text-gray-900">{{ $part->updated_at->format('M d, Y H:i') }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">File Path:</span>
                                    <span class="ml-2 text-gray-900 text-sm">{{ $part->video_url }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end space-x-2">
                        <form action="{{ route('studio.movies.parts.destroy', [$movie, $part]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this movie part?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                Delete Part
                            </button>
                        </form>
                        <a href="{{ route('studio.movies.parts.edit', [$movie, $part]) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Edit Part
                        </a>
                        <a href="{{ route('studio.movies.parts.index', $movie) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to Parts
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
