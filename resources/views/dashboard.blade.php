<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Movie Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <x-navigation />

    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="px-4 py-6 sm:px-0">
            <div class="border-4 border-dashed border-gray-200 rounded-lg h-96">
                <div class="p-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Dashboard</h2>
                    
                    @if($user->role === 'admin')
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="bg-white p-6 rounded-lg shadow">
                                <h3 class="text-lg font-semibold text-gray-700 mb-2">Users Management</h3>
                                <p class="text-gray-600">Manage system users and roles</p>
                                <a href="#" class="mt-4 inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                                    Manage Users
                                </a>
                            </div>
                            <div class="bg-white p-6 rounded-lg shadow">
                                <h3 class="text-lg font-semibold text-gray-700 mb-2">Studios</h3>
                                <p class="text-gray-600">View and manage movie studios</p>
                                <a href="#" class="mt-4 inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                                    Manage Studios
                                </a>
                            </div>
                            <div class="bg-white p-6 rounded-lg shadow">
                                <h3 class="text-lg font-semibold text-gray-700 mb-2">Categories</h3>
                                <p class="text-gray-600">Manage movie categories</p>
                                <a href="#" class="mt-4 inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                                    Manage Categories
                                </a>
                            </div>
                        </div>
                    @elseif($user->role === 'studio')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-white p-6 rounded-lg shadow">
                                <h3 class="text-lg font-semibold text-gray-700 mb-2">My Movies</h3>
                                <p class="text-gray-600">Manage your movie collection</p>
                                <a href="#" class="mt-4 inline-block bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                                    View Movies
                                </a>
                            </div>
                            <div class="bg-white p-6 rounded-lg shadow">
                                <h3 class="text-lg font-semibold text-gray-700 mb-2">Add New Movie</h3>
                                <p class="text-gray-600">Upload a new movie to the system</p>
                                <a href="#" class="mt-4 inline-block bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                                    Add Movie
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="bg-white p-6 rounded-lg shadow">
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">Welcome!</h3>
                            <p class="text-gray-600">You have successfully logged into the Movie Management System.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>
</html>
