<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <x-navigation />

    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="px-4 py-6 sm:px-0">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">User Details</h2>
                        <div class="space-x-2">
                            <a href="{{ route('admin.users.edit', $user) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Edit User
                            </a>
                            <a href="{{ route('admin.users.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Back to Users
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-700 mb-4">Basic Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="font-medium text-gray-600">ID:</span>
                                    <span class="ml-2 text-gray-900">{{ $user->id }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Username:</span>
                                    <span class="ml-2 text-gray-900">{{ $user->username }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Full Name:</span>
                                    <span class="ml-2 text-gray-900">{{ $user->name }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Email:</span>
                                    <span class="ml-2 text-gray-900">{{ $user->email }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Gender:</span>
                                    <span class="ml-2 text-gray-900">{{ $user->gender ?? 'Not specified' }}</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-700 mb-4">System Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <span class="font-medium text-gray-600">Role:</span>
                                    <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Display Picture:</span>
                                    @if($user->dp)
                                        <img src="{{ asset('storage/' . $user->dp) }}" alt="Display Picture" class="ml-2 h-16 w-16 rounded-full object-cover">
                                    @else
                                        <span class="ml-2 text-gray-500">No image</span>
                                    @endif
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Created:</span>
                                    <span class="ml-2 text-gray-900">{{ $user->created_at->format('M d, Y H:i') }}</span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600">Last Updated:</span>
                                    <span class="ml-2 text-gray-900">{{ $user->updated_at->format('M d, Y H:i') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($user->studio)
                        <div class="mt-6">
                            <h3 class="text-lg font-semibold text-gray-700 mb-4">Studio Information</h3>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <span class="font-medium text-gray-600">Studio Name:</span>
                                        <span class="ml-2 text-gray-900">{{ $user->studio->name }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-600">Studio Email:</span>
                                        <span class="ml-2 text-gray-900">{{ $user->studio->email }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-600">Phone Number:</span>
                                        <span class="ml-2 text-gray-900">{{ $user->studio->phone_number }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-600">Logo:</span>
                                        @if($user->studio->logo)
                                            <img src="{{ $user->studio->logo }}" alt="Studio Logo" class="ml-2 h-12 w-12 object-cover">
                                        @else
                                            <span class="ml-2 text-gray-500">No logo</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>
</html>
