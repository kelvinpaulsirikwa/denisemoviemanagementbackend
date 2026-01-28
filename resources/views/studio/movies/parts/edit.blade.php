<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Movie Part - {{ $movie->title }}</title>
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
                            <h2 class="text-2xl font-bold text-gray-800">Edit Movie Part</h2>
                            <p class="text-gray-600 mt-1">For movie: <strong>{{ $movie->title }}</strong></p>
                            <p class="text-gray-600">Current: <strong>{{ ucfirst($part->part_type) }} {{ $part->part_number }}</strong></p>
                        </div>
                        <a href="{{ route('studio.movies.parts.index', $movie) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to Parts
                        </a>
                    </div>

                    @if($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('studio.movies.parts.update', [$movie, $part]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="part_type" class="block text-sm font-medium text-gray-700">Part Type</label>
                                <select id="part_type" name="part_type" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option value="">Select Part Type</option>
                                    <option value="episode" {{ old('part_type', $part->part_type) == 'episode' ? 'selected' : '' }}>Episode</option>
                                    <option value="scene" {{ old('part_type', $part->part_type) == 'scene' ? 'selected' : '' }}>Scene</option>
                                    <option value="segment" {{ old('part_type', $part->part_type) == 'segment' ? 'selected' : '' }}>Segment</option>
                                    <option value="chapter" {{ old('part_type', $part->part_type) == 'chapter' ? 'selected' : '' }}>Chapter</option>
                                </select>
                            </div>

                            <div>
                                <label for="part_number" class="block text-sm font-medium text-gray-700">Part Number</label>
                                <input type="number" id="part_number" name="part_number" value="{{ old('part_number', $part->part_number) }}" required
                                       min="1"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            </div>

                            <div>
                                <label for="duration" class="block text-sm font-medium text-gray-700">Duration</label>
                                <input type="text" id="duration" name="duration" value="{{ old('duration', $part->duration) }}" placeholder="e.g., 2:30, 00:02:30"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <p class="mt-1 text-sm text-gray-500">Optional: Enter duration in any format</p>
                            </div>

                            <div class="md:col-span-2">
                                <label for="video_url" class="block text-sm font-medium text-gray-700">Video File</label>
                                <div class="mt-1">
                                    <input type="file" id="video_url" name="video_url" accept="video/*"
                                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                                    <p class="mt-1 text-sm text-gray-500">Upload a new video file (MP4, AVI, MOV, WMV - Max 200MB). Leave empty to keep current.</p>
                                </div>
                                @if($part->video_url)
                                    <div class="mt-2">
                                        <p class="text-sm font-medium text-gray-700 mb-1">Current Video:</p>
                                        <video controls class="max-w-md h-auto">
                                            <source src="{{ asset('storage/' . $part->video_url) }}" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                    </div>
                                @endif
                                <div id="video-preview" class="mt-2 hidden">
                                    <p class="text-sm font-medium text-gray-700 mb-1">New Video Preview:</p>
                                    <video id="video-preview-video" controls class="max-w-md h-auto">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <a href="{{ route('studio.movies.parts.index', $movie) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded mr-4">
                                Cancel
                            </a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Movie Part
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('video_url').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('video-preview');
            const previewVideo = document.getElementById('video-preview-video');
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewVideo.src = e.target.result;
                    preview.classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            } else {
                preview.classList.add('hidden');
                previewVideo.src = '';
            }
        });
    </script>
</body>
</html>
