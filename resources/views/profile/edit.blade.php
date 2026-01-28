<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <x-navigation />

    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="px-4 py-6 sm:px-0">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Profile Settings</h2>
                        <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('studio.dashboard') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to Dashboard
                        </a>
                    </div>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Profile Information -->
                        <div class="lg:col-span-1">
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Current Profile</h3>
                                <div class="text-center">
                                    @if($user->dp)
                                        <img src="{{ asset('storage/' . $user->dp) }}" alt="Profile Picture" class="mx-auto h-24 w-24 rounded-full object-cover">
                                    @else
                                        <div class="mx-auto h-24 w-24 rounded-full bg-gray-300 flex items-center justify-center">
                                            <span class="text-gray-600 text-2xl">{{ substr($user->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                    <h4 class="mt-4 text-lg font-medium text-gray-900">{{ $user->name }}</h4>
                                    <p class="text-sm text-gray-500">{{ $user->email }}</p>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mt-2
                                        {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Edit Form -->
                        <div class="lg:col-span-2">
                            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="space-y-6">
                                    <!-- Username -->
                                    <div>
                                        <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                                        <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" required
                                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        <p class="mt-1 text-sm text-gray-500">This is your unique username for the system.</p>
                                    </div>

                                    <!-- Email (Read-only) -->
                                    <div>
                                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                        <input type="email" id="email" value="{{ $user->email }}" disabled
                                               class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm sm:text-sm">
                                        <p class="mt-1 text-sm text-gray-500">Email cannot be changed. Contact admin if needed.</p>
                                    </div>

                                    <!-- Profile Picture -->
                                    <div>
                                        <label for="dp" class="block text-sm font-medium text-gray-700">Profile Picture</label>
                                        <div class="mt-1">
                                            <input type="file" id="dp" name="dp" accept="image/*"
                                                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                                            <p class="mt-1 text-sm text-gray-500">Upload a new profile picture (JPEG, PNG, JPG, GIF - Max 2MB)</p>
                                        </div>
                                        <div id="dp-preview" class="mt-2 hidden">
                                            <p class="text-sm font-medium text-gray-700 mb-1">New Profile Picture Preview:</p>
                                            <img id="dp-preview-img" src="#" alt="DP Preview" class="h-20 w-20 rounded-full object-cover">
                                        </div>
                                    </div>

                                    <!-- Password Change -->
                                    <div class="border-t pt-6">
                                        <h3 class="text-lg font-medium text-gray-900 mb-4">Change Password</h3>
                                        <div class="space-y-4">
                                            <div>
                                                <label for="password" class="block text-sm font-medium text-gray-700">New Password</label>
                                                <input type="password" id="password" name="password"
                                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                                <p class="mt-1 text-sm text-gray-500">Leave blank to keep current password.</p>
                                            </div>
                                            <div>
                                                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm New Password</label>
                                                <input type="password" id="password_confirmation" name="password_confirmation"
                                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="flex justify-end">
                                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded">
                                            Update Profile
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('dp').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('dp-preview');
            const previewImg = document.getElementById('dp-preview-img');
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            } else {
                preview.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
