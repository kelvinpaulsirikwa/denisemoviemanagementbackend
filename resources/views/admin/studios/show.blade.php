<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studio Details - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <x-navigation />

    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="px-4 py-6 sm:px-0">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Studio Details</h2>
                        <div class="space-x-2">
                            <a href="{{ route('admin.studios.edit', $studio) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Edit Studio
                            </a>
                            <a href="{{ route('admin.studios.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Back to Studios
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-700 mb-4">Studio Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="font-medium text-gray-600">Studio ID:</span>
                                    <span class="ml-2 text-gray-900">{{ $studio->id }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Studio Name:</span>
                                    <span class="ml-2 text-gray-900">{{ $studio->name }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Email:</span>
                                    <span class="ml-2 text-gray-900">{{ $studio->email }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Phone Number:</span>
                                    <span class="ml-2 text-gray-900">{{ $studio->phone_number }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Logo:</span>
                                    @if($studio->logo)
                                        <img src="{{ asset('storage/' . $studio->logo) }}" alt="Studio Logo" class="ml-2 h-20 w-20 object-cover">
                                    @else
                                        <span class="ml-2 text-gray-500">No logo</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-700 mb-4">Owner Information</h3>
                            @if($studio->owner)
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <div class="space-y-3">
                                        <div>
                                            <span class="font-medium text-gray-600">Owner Name:</span>
                                            <span class="ml-2 text-gray-900">{{ $studio->owner->name }}</span>
                                        </div>
                                        <div>
                                            <span class="font-medium text-gray-600">Username:</span>
                                            <span class="ml-2 text-gray-900">{{ $studio->owner->username }}</span>
                                        </div>
                                        <div>
                                            <span class="font-medium text-gray-600">Email:</span>
                                            <span class="ml-2 text-gray-900">{{ $studio->owner->email }}</span>
                                        </div>
                                        <div>
                                            <span class="font-medium text-gray-600">Role:</span>
                                            <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                {{ ucfirst($studio->owner->role) }}
                                            </span>
                                        </div>
                                        <div>
                                            <span class="font-medium text-gray-600">Gender:</span>
                                            <span class="ml-2 text-gray-900">{{ $studio->owner->gender ?? 'Not specified' }}</span>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="bg-red-50 p-4 rounded-lg">
                                    <p class="text-red-700">No owner assigned to this studio.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-6">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4">Movies</h3>
                        @if($studio->movies->count() > 0)
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach($studio->movies as $movie)
                                        <div class="bg-white p-3 rounded border border-gray-200">
                                            <h4 class="font-semibold text-gray-800">{{ $movie->title }}</h4>
                                            <p class="text-sm text-gray-600">{{ $movie->category->name ?? 'No Category' }}</p>
                                            <p class="text-xs text-gray-500">Released: {{ $movie->release_year }}</p>
                                            <div class="mt-2">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    {{ $movie->movieParts?->count() ?? 0 }} Parts
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-gray-700">No movies found for this studio.</p>
                            </div>
                        @endif
                    </div>

                    <div class="mt-6">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4">System Information</h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <span class="font-medium text-gray-600">Created:</span>
                                    <span class="ml-2 text-gray-900">{{ $studio->created_at->format('M d, Y H:i') }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Last Updated:</span>
                                    <span class="ml-2 text-gray-900">{{ $studio->updated_at->format('M d, Y H:i') }}</span>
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
