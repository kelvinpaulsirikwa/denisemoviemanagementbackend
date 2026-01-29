<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\MoviePart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * @OA\Info(
 *     title="API Documentation",
 *     version="1.0.0",
 *     description="API User Management System Documentation",
 *     @OA\Contact(
 *         email="admin@example.com",
 *         name="API Admin"
 *     ),
 *     @OA\License(
 *         name="MIT",
 *         url="https://opensource.org/licenses/MIT"
 *     )
 * )
 * @OA\SecurityScheme(
 *     type="http",
 *     scheme="bearer",
 *     securityScheme="bearerAuth",
 *     bearerFormat="Sanctum"
 * )
 */
class ApiMovieController extends Controller
{
    /**
     * @OA\Get(
     *     path="/movies",
     *     summary="Get all movies with pagination",
     *     tags={"Movies"},
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page number for pagination",
     *         required=false,
     *         schema=@OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Number of items per page",
     *         required=false,
     *         schema=@OA\Schema(type="integer", example=20)
     *     ),
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Search movies by title",
     *         required=false,
     *         schema=@OA\Schema(type="string", example="Action Movie")
     *     ),
     *     @OA\Parameter(
     *         name="category_id",
     *         in="query",
     *         description="Filter movies by category ID",
     *         required=false,
     *         schema=@OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="studio_id",
     *         in="query",
     *         description="Filter movies by studio ID",
     *         required=false,
     *         schema=@OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="sort",
     *         in="query",
     *         description="Sort movies by field",
     *         required=false,
     *         schema=@OA\Schema(type="string", enum={"title", "release_date", "rating", "created_at"}, example="title")
     *     ),
     *     @OA\Parameter(
     *         name="order",
     *         in="query",
     *         description="Sort order",
     *         required=false,
     *         schema=@OA\Schema(type="string", enum={"asc", "desc"}, example="asc")
     *     ),
     *     @OA\Parameter(
     *         name="min_rating",
     *         in="query",
     *         description="Filter movies by minimum rating",
     *         required=false,
     *         schema=@OA\Schema(type="number", example=7.0)
     *     ),
     *     @OA\Parameter(
     *         name="max_rating",
     *         in="query",
     *         description="Filter movies by maximum rating",
     *         required=false,
     *         schema=@OA\Schema(type="number", example=10.0)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="List of movies",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(
     *                     property="movies",
     *                     type="array",
     *                     @OA\Items(
     *                         @OA\Property(property="id", type="integer", example=1),
     *                         @OA\Property(property="title", type="string", example="Action Movie"),
     *                         @OA\Property(property="description", type="string", example="An exciting action movie"),
     *                         @OA\Property(property="release_date", type="string", example="2026-01-28"),
     *                         @OA\Property(property="duration", type="integer", example=120),
     *                         @OA\Property(property="rating", type="number", example=8.5),
     *                         @OA\Property(property="poster_url", type="string", example="https://example.com/poster.jpg"),
     *                         @OA\Property(property="video_url", type="string", example="https://example.com/video.mp4"),
     *                         @OA\Property(property="trailer_url", type="string", example="https://example.com/trailer.mp4"),
     *                         @OA\Property(property="studio_id", type="integer", example=1),
     *                         @OA\Property(property="category_id", type="integer", example=1),
     *                         @OA\Property(property="created_at", type="string", example="2026-01-28T10:00:00Z"),
     *                         @OA\Property(property="updated_at", type="string", example="2026-01-28T10:00:00Z"),
     *                         @OA\Property(
     *                             property="studio",
     *                             type="object",
     *                             @OA\Property(property="id", type="integer", example=1),
     *                             @OA\Property(property="name", type="string", example="Action Studios")
     *                         ),
     *                         @OA\Property(
     *                             property="category",
     *                             type="object",
     *                             @OA\Property(property="id", type="integer", example=1),
     *                             @OA\Property(property="name", type="string", example="Action")
     *                         )
     *                     )
     *                 ),
     *                 @OA\Property(
     *                     property="pagination",
     *                     type="object",
     *                     @OA\Property(property="current_page", type="integer", example=1),
     *                     @OA\Property(property="last_page", type="integer", example=5),
     *                     @OA\Property(property="per_page", type="integer", example=20),
     *                     @OA\Property(property="total", type="integer", example=50)
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'page' => 'sometimes|integer|min:1',
            'per_page' => 'sometimes|integer|min:1|max:100',
            'search' => 'sometimes|string|max:255',
            'category_id' => 'sometimes|integer|exists:categories,id',
            'studio_id' => 'sometimes|integer|exists:studios,id',
            'sort' => 'sometimes|in:title,release_date,rating,created_at',
            'order' => 'sometimes|in:asc,desc',
            'min_rating' => 'sometimes|numeric|min:0|max:10',
            'max_rating' => 'sometimes|numeric|min:0|max:10',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 20);
        $search = $request->get('search');
        $categoryId = $request->get('category_id');
        $studioId = $request->get('studio_id');
        $sort = $request->get('sort', 'title');
        $order = $request->get('order', 'asc');
        $minRating = $request->get('min_rating');
        $maxRating = $request->get('max_rating');

        $query = Movie::select('id', 'title', 'description', 'release_date', 'duration', 'rating', 'poster_url', 'video_url', 'trailer_url', 'studio_id', 'category_id', 'created_at', 'updated_at')
            ->with(['studio' => function($query) {
                $query->select('id', 'name');
            }])
            ->with(['category' => function($query) {
                $query->select('id', 'name');
            }]);

        if ($search) {
            $query->where('title', 'LIKE', '%' . $search . '%');
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($studioId) {
            $query->where('studio_id', $studioId);
        }

        if ($minRating !== null) {
            $query->where('rating', '>=', $minRating);
        }

        if ($maxRating !== null) {
            $query->where('rating', '<=', $maxRating);
        }

        $movies = $query->orderBy($sort, $order)
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'data' => [
                'movies' => $movies->items(),
                'pagination' => [
                    'current_page' => $movies->currentPage(),
                    'last_page' => $movies->lastPage(),
                    'per_page' => $movies->perPage(),
                    'total' => $movies->total(),
                ]
            ]
        ]);
    }

    /**
     * @OA\Get(
     *     path="/movies/{id}",
     *     summary="Get specific movie by ID with streaming support",
     *     tags={"Movies"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Movie ID",
     *         required=true,
     *         schema=@OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Movie details with streaming information",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(
     *                     property="movie",
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="title", type="string", example="Action Movie"),
     *                     @OA\Property(property="description", type="string", example="An exciting action movie"),
     *                     @OA\Property(property="release_date", type="string", example="2026-01-28"),
     *                     @OA\Property(property="duration", type="integer", example=120),
     *                     @OA\Property(property="rating", type="number", example=8.5),
     *                     @OA\Property(property="poster_url", type="string", example="https://example.com/poster.jpg"),
     *                     @OA\Property(property="video_url", type="string", example="https://example.com/video.mp4"),
     *                     @OA\Property(property="trailer_url", type="string", example="https://example.com/trailer.mp4"),
     *                     @OA\Property(property="streaming_quality", type="array", @OA\Items(type="string", example="720p")),
     *                     @OA\Property(property="file_size", type="integer", example=1073741824),
     *                     @OA\Property(property="format", type="string", example="mp4"),
     *                     @OA\Property(property="studio_id", type="integer", example=1),
     *                     @OA\Property(property="category_id", type="integer", example=1),
     *                     @OA\Property(property="created_at", type="string", example="2026-01-28T10:00:00Z"),
     *                     @OA\Property(property="updated_at", type="string", example="2026-01-28T10:00:00Z"),
     *                     @OA\Property(
     *                         property="studio",
     *                         type="object",
     *                         @OA\Property(property="id", type="integer", example=1),
     *                         @OA\Property(property="name", type="string", example="Action Studios")
     *                     ),
     *                     @OA\Property(
     *                         property="category",
     *                         type="object",
     *                         @OA\Property(property="id", type="integer", example=1),
     *                         @OA\Property(property="name", type="string", example="Action")
     *                     ),
     *                     @OA\Property(
     *                         property="parts",
     *                         type="array",
     *                         @OA\Items(
     *                             @OA\Property(property="id", type="integer", example=1),
     *                             @OA\Property(property="title", type="string", example="Part 1"),
     *                             @OA\Property(property="part_type", type="string", example="episode"),
     *                             @OA\Property(property="duration", type="integer", example=30),
     *                             @OA\Property(property="video_url", type="string", example="https://example.com/part1.mp4")
     *                         )
     *                     )
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Movie not found"
     *     )
     * )
     */
    public function show($id)
    {
        $movie = Movie::select('id', 'title', 'description', 'release_date', 'duration', 'rating', 'poster_url', 'video_url', 'trailer_url', 'studio_id', 'category_id', 'created_at', 'updated_at')
            ->with(['studio' => function($query) {
                $query->select('id', 'name');
            }])
            ->with(['category' => function($query) {
                $query->select('id', 'name');
            }])
            ->with(['parts' => function($query) {
                $query->select('id', 'title', 'part_type', 'duration', 'video_url', 'movie_id');
            }])
            ->find($id);

        if (!$movie) {
            return response()->json([
                'success' => false,
                'message' => 'Movie not found.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'movie' => $movie
            ]
        ]);
    }

    /**
     * @OA\Get(
     *     path="/movies/{id}/stream",
     *     summary="Get movie streaming information",
     *     tags={"Movies"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Movie ID",
     *         required=true,
     *         schema=@OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="quality",
     *         in="query",
     *         description="Preferred streaming quality",
     *         required=false,
     *         schema=@OA\Schema(type="string", enum={"360p", "480p", "720p", "1080p", "4k"}, example="720p")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Streaming information",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="movie_id", type="integer", example=1),
     *                 @OA\Property(property="title", type="string", example="Action Movie"),
     *                 @OA\Property(property="stream_url", type="string", example="https://example.com/stream/720p/video.m3u8"),
     *                 @OA\Property(property="quality", type="string", example="720p"),
     *                 @OA\Property(property="format", type="string", example="hls"),
     *                 @OA\Property(property="duration", type="integer", example=7200),
     *                 @OA\Property(property="file_size", type="integer", example=1073741824),
     *                 @OA\Property(property="available_qualities", type="array", @OA\Items(type="string", example="720p")),
     *                 @OA\Property(property="subtitles", type="array", @OA\Items(type="string", example="https://example.com/subtitles/en.vtt"))
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Movie not found"
     *     )
     * )
     */
    public function stream($id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'quality' => 'sometimes|in:360p,480p,720p,1080p,4k',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $movie = Movie::select('id', 'title', 'video_url', 'duration')->find($id);

        if (!$movie) {
            return response()->json([
                'success' => false,
                'message' => 'Movie not found.'
            ], 404);
        }

        $quality = $request->get('quality', '720p');
        $availableQualities = ['360p', '480p', '720p', '1080p', '4k'];

        if (!in_array($quality, $availableQualities)) {
            $quality = '720p';
        }

        // Generate streaming URL based on quality
        $streamUrl = $this->generateStreamUrl($movie->video_url, $quality, $movie->id);

        return response()->json([
            'success' => true,
            'data' => [
                'movie_id' => $movie->id,
                'title' => $movie->title,
                'stream_url' => $streamUrl,
                'quality' => $quality,
                'format' => 'hls',
                'duration' => $movie->duration,
                'file_size' => 1073741824, // Placeholder
                'available_qualities' => $availableQualities,
                'subtitles' => $this->getSubtitleUrls($movie->id)
            ]
        ]);
    }

    /**
     * @OA\Get(
     *     path="/movies/search",
     *     summary="Search movies by name with advanced filtering",
     *     tags={"Movies"},
     *     @OA\Parameter(
     *         name="q",
     *         in="query",
     *         description="Search query for movie title",
     *         required=true,
     *         schema=@OA\Schema(type="string", example="Action")
     *     ),
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page number for pagination",
     *         required=false,
     *         schema=@OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Number of items per page",
     *         required=false,
     *         schema=@OA\Schema(type="integer", example=20)
     *     ),
     *     @OA\Parameter(
     *         name="category_id",
     *         in="query",
     *         description="Filter search results by category ID",
     *         required=false,
     *         schema=@OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="studio_id",
     *         in="query",
     *         description="Filter search results by studio ID",
     *         required=false,
     *         schema=@OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="sort",
     *         in="query",
     *         description="Sort search results by field",
     *         required=false,
     *         schema=@OA\Schema(type="string", enum={"title", "release_date", "rating", "created_at", "relevance"}, example="relevance")
     *     ),
     *     @OA\Parameter(
     *         name="order",
     *         in="query",
     *         description="Sort order",
     *         required=false,
     *         schema=@OA\Schema(type="string", enum={"asc", "desc"}, example="desc")
     *     ),
     *     @OA\Parameter(
     *         name="min_rating",
     *         in="query",
     *         description="Filter search results by minimum rating",
     *         required=false,
     *         schema=@OA\Schema(type="number", example=7.0)
     *     ),
     *     @OA\Parameter(
     *         name="max_rating",
     *         in="query",
     *         description="Filter search results by maximum rating",
     *         required=false,
     *         schema=@OA\Schema(type="number", example=10.0)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Search results retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(
     *                     property="movies",
     *                     type="array",
     *                     @OA\Items(
     *                         @OA\Property(property="id", type="integer", example=1),
     *                         @OA\Property(property="title", type="string", example="Action Movie"),
     *                         @OA\Property(property="description", type="string", example="An exciting action movie"),
     *                         @OA\Property(property="release_date", type="string", example="2026-01-28"),
     *                         @OA\Property(property="duration", type="integer", example=120),
     *                         @OA\Property(property="rating", type="number", example=8.5),
     *                         @OA\Property(property="poster_url", type="string", example="https://example.com/poster.jpg"),
     *                         @OA\Property(property="video_url", type="string", example="https://example.com/video.mp4"),
     *                         @OA\Property(property="trailer_url", type="string", example="https://example.com/trailer.mp4"),
     *                         @OA\Property(property="studio_id", type="integer", example=1),
     *                         @OA\Property(property="category_id", type="integer", example=1),
     *                         @OA\Property(property="created_at", type="string", example="2026-01-28T10:00:00Z"),
     *                         @OA\Property(property="updated_at", type="string", example="2026-01-28T10:00:00Z"),
     *                         @OA\Property(
     *                             property="studio",
     *                             type="object",
     *                             @OA\Property(property="id", type="integer", example=1),
     *                             @OA\Property(property="name", type="string", example="Action Studios")
     *                         ),
     *                         @OA\Property(
     *                             property="category",
     *                             type="object",
     *                             @OA\Property(property="id", type="integer", example=1),
     *                             @OA\Property(property="name", type="string", example="Action")
     *                         ),
     *                         @OA\Property(property="relevance_score", type="number", example=0.95)
     *                     )
     *                 ),
     *                 @OA\Property(
     *                     property="pagination",
     *                     type="object",
     *                     @OA\Property(property="current_page", type="integer", example=1),
     *                     @OA\Property(property="last_page", type="integer", example=5),
     *                     @OA\Property(property="per_page", type="integer", example=20),
     *                     @OA\Property(property="total", type="integer", example=50)
     *                 ),
     *                 @OA\Property(
     *                     property="search_info",
     *                     type="object",
     *                     @OA\Property(property="query", type="string", example="Action"),
     *                     @OA\Property(property="total_results", type="integer", example=50),
     *                     @OA\Property(property="search_time", type="number", example=0.05)
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error - search query is required"
     *     )
     * )
     */
    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'q' => 'required|string|min:1|max:255',
            'page' => 'sometimes|integer|min:1',
            'per_page' => 'sometimes|integer|min:1|max:100',
            'category_id' => 'sometimes|integer|exists:categories,id',
            'studio_id' => 'sometimes|integer|exists:studios,id',
            'sort' => 'sometimes|in:title,release_date,rating,created_at,relevance',
            'order' => 'sometimes|in:asc,desc',
            'min_rating' => 'sometimes|numeric|min:0|max:10',
            'max_rating' => 'sometimes|numeric|min:0|max:10',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $searchQuery = $request->get('q');
        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 20);
        $categoryId = $request->get('category_id');
        $studioId = $request->get('studio_id');
        $sort = $request->get('sort', 'relevance');
        $order = $request->get('order', 'desc');
        $minRating = $request->get('min_rating');
        $maxRating = $request->get('max_rating');

        $startTime = microtime(true);

        $query = Movie::select('id', 'title', 'description', 'release_date', 'duration', 'rating', 'poster_url', 'video_url', 'trailer_url', 'studio_id', 'category_id', 'created_at', 'updated_at')
            ->with(['studio' => function($query) {
                $query->select('id', 'name');
            }])
            ->with(['category' => function($query) {
                $query->select('id', 'name');
            }]);

        // Apply search with multiple fields for better relevance
        $query->where(function($q) use ($searchQuery) {
            $q->where('title', 'LIKE', '%' . $searchQuery . '%')
              ->orWhere('description', 'LIKE', '%' . $searchQuery . '%');
        });

        // Add relevance score for sorting
        if ($sort === 'relevance') {
            $query->selectRaw('id, title, description, release_date, duration, rating, poster_url, video_url, trailer_url, studio_id, category_id, created_at, updated_at, 
                CASE 
                    WHEN title LIKE ? THEN 1.0
                    WHEN title LIKE ? THEN 0.8
                    WHEN description LIKE ? THEN 0.6
                    WHEN description LIKE ? THEN 0.4
                    ELSE 0.2
                END as relevance_score', [
                $searchQuery, // Exact title match
                '%' . $searchQuery . '%', // Partial title match
                $searchQuery, // Exact description match
                '%' . $searchQuery . '%' // Partial description match
            ]);
        }

        // Apply filters
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($studioId) {
            $query->where('studio_id', $studioId);
        }

        if ($minRating !== null) {
            $query->where('rating', '>=', $minRating);
        }

        if ($maxRating !== null) {
            $query->where('rating', '<=', $maxRating);
        }

        // Apply sorting
        if ($sort === 'relevance') {
            $query->orderBy('relevance_score', $order);
        } else {
            $query->orderBy($sort, $order);
        }

        $movies = $query->paginate($perPage, ['*'], 'page', $page);

        $searchTime = microtime(true) - $startTime;

        // Add relevance scores to results if sorted by relevance
        if ($sort === 'relevance') {
            $movies->getCollection()->transform(function ($movie) {
                $movie->relevance_score = (float) $movie->relevance_score ?? 0.0;
                return $movie;
            });
        }

        return response()->json([
            'success' => true,
            'data' => [
                'movies' => $movies->items(),
                'pagination' => [
                    'current_page' => $movies->currentPage(),
                    'last_page' => $movies->lastPage(),
                    'per_page' => $movies->perPage(),
                    'total' => $movies->total(),
                ],
                'search_info' => [
                    'query' => $searchQuery,
                    'total_results' => $movies->total(),
                    'search_time' => round($searchTime, 4)
                ]
            ]
        ]);
    }

    /**
     * Generate streaming URL based on quality
     */
    private function generateStreamUrl($videoUrl, $quality, $movieId)
    {
        // Generate real streaming URL that points to our streaming controller
        if ($movieId) {
            // Return HLS playlist URL for better streaming
            return url("/api/stream/{$movieId}/hls");
        }
        
        // Fallback to direct video URL if movie ID is not available
        if (filter_var($videoUrl, FILTER_VALIDATE_URL)) {
            return $videoUrl;
        }
        
        return url($videoUrl);
    }

    /**
     * Get subtitle URLs for the movie
     */
    private function getSubtitleUrls($movieId)
    {
        // This is a placeholder implementation
        // In a real application, you would fetch actual subtitle files
        return [
            'https://example.com/subtitles/' . $movieId . '/en.vtt',
            'https://example.com/subtitles/' . $movieId . '/es.vtt',
            'https://example.com/subtitles/' . $movieId . '/fr.vtt'
        ];
    }

    /**
     * @OA\Get(
     *     path="/movies/{id}/parts",
     *     summary="Get all parts/episodes for a specific movie",
     *     tags={"Movies"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Movie ID",
     *         required=true,
     *         schema=@OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="part_type",
     *         in="query",
     *         description="Filter by part type (episode, scene, segment, chapter)",
     *         required=false,
     *         schema=@OA\Schema(type="string", enum={"episode", "scene", "segment", "chapter"}, example="episode")
     *     ),
     *     @OA\Parameter(
     *         name="sort",
     *         in="query",
     *         description="Sort parts by field",
     *         required=false,
     *         schema=@OA\Schema(type="string", enum={"part_number", "title", "duration", "created_at"}, example="part_number")
     *     ),
     *     @OA\Parameter(
     *         name="order",
     *         in="query",
     *         description="Sort order",
     *         required=false,
     *         schema=@OA\Schema(type="string", enum={"asc", "desc"}, example="asc")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="List of movie parts/episodes",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="movie_id", type="integer", example=1),
     *                 @OA\Property(property="movie_title", type="string", example="Action Movie"),
     *                 @OA\Property(property="total_parts", type="integer", example=5),
     *                 @OA\Property(
     *                     property="parts",
     *                     type="array",
     *                     @OA\Items(
     *                         @OA\Property(property="id", type="integer", example=1),
     *                         @OA\Property(property="title", type="string", example="Episode 1: The Beginning"),
     *                         @OA\Property(property="part_type", type="string", example="episode"),
     *                         @OA\Property(property="part_number", type="integer", example=1),
     *                         @OA\Property(property="duration", type="string", example="45:30"),
     *                         @OA\Property(property="video_url", type="string", example="https://example.com/videos/episode1.mp4"),
     *                         @OA\Property(property="stream_url", type="string", example="https://example.com/api/stream/part/1/video"),
     *                         @OA\Property(property="created_at", type="string", example="2026-01-28T10:00:00Z"),
     *                         @OA\Property(property="updated_at", type="string", example="2026-01-28T10:00:00Z")
     *                     )
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Movie not found"
     *     )
     * )
     */
    public function getMovieParts($id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'part_type' => 'sometimes|in:episode,scene,segment,chapter',
            'sort' => 'sometimes|in:part_number,title,duration,created_at',
            'order' => 'sometimes|in:asc,desc',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $movie = Movie::select('id', 'title')->find($id);

        if (!$movie) {
            return response()->json([
                'success' => false,
                'message' => 'Movie not found.'
            ], 404);
        }

        $partType = $request->get('part_type');
        $sort = $request->get('sort', 'part_number');
        $order = $request->get('order', 'asc');

        $query = MoviePart::where('movie_id', $id);

        if ($partType) {
            $query->where('part_type', $partType);
        }

        $parts = $query->orderBy($sort, $order)->get();

        // Transform parts to include streaming URLs
        $partsWithUrls = $parts->map(function ($part) {
            return [
                'id' => $part->id,
                'title' => $part->title,
                'part_type' => $part->part_type,
                'part_number' => $part->part_number,
                'duration' => $part->duration,
                'video_url' => $part->video_url,
                'stream_url' => url("/api/stream/part/{$part->id}/video"),
                'created_at' => $part->created_at,
                'updated_at' => $part->updated_at,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'movie_id' => $movie->id,
                'movie_title' => $movie->title,
                'total_parts' => $parts->count(),
                'parts' => $partsWithUrls
            ]
        ]);
    }

    /**
     * @OA\Get(
     *     path="/movies/{id}/trailer",
     *     summary="Get movie trailer information and streaming URL",
     *     tags={"Movies"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Movie ID",
     *         required=true,
     *         schema=@OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Movie trailer information",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="movie_id", type="integer", example=1),
     *                 @OA\Property(property="movie_title", type="string", example="Action Movie"),
     *                 @OA\Property(property="trailer_url", type="string", example="https://example.com/trailers/movie1_trailer.mp4"),
     *                 @OA\Property(property="stream_url", type="string", example="https://example.com/api/trailer/1/stream"),
     *                 @OA\Property(property="duration", type="string", example="2:30"),
     *                 @OA\Property(property="file_size", type="integer", example=52428800),
     *                 @OA\Property(property="format", type="string", example="mp4"),
     *                 @OA\Property(property="resolution", type="string", example="1080p"),
     *                 @OA\Property(property="has_trailer", type="boolean", example=true)
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Movie not found or no trailer available"
     *     )
     * )
     */
    public function getMovieTrailer($id, Request $request)
    {
        $movie = Movie::select('id', 'title', 'trailer_url')->find($id);

        if (!$movie) {
            return response()->json([
                'success' => false,
                'message' => 'Movie not found.'
            ], 404);
        }

        if (!$movie->trailer_url) {
            return response()->json([
                'success' => false,
                'message' => 'No trailer available for this movie.',
                'data' => [
                    'movie_id' => $movie->id,
                    'movie_title' => $movie->title,
                    'has_trailer' => false
                ]
            ], 404);
        }

        // Check if trailer file exists in storage
        $trailerExists = \Illuminate\Support\Facades\Storage::disk('public')->exists($movie->trailer_url);
        
        if (!$trailerExists) {
            return response()->json([
                'success' => false,
                'message' => 'Trailer file not found.',
                'data' => [
                    'movie_id' => $movie->id,
                    'movie_title' => $movie->title,
                    'has_trailer' => false
                ]
            ], 404);
        }

        // Get trailer file information
        $trailerPath = storage_path('app/public/' . $movie->trailer_url);
        $fileSize = file_exists($trailerPath) ? filesize($trailerPath) : 0;
        $duration = $this->getVideoDuration($trailerPath);

        return response()->json([
            'success' => true,
            'data' => [
                'movie_id' => $movie->id,
                'movie_title' => $movie->title,
                'trailer_url' => $movie->trailer_url,
                'stream_url' => url("/api/trailer/{$movie->id}/stream"),
                'duration' => $duration,
                'file_size' => $fileSize,
                'format' => 'mp4',
                'resolution' => '1080p', // Default resolution
                'has_trailer' => true
            ]
        ]);
    }

    /**
     * Get video duration from file (placeholder implementation)
     */
    private function getVideoDuration($filePath)
    {
        // This is a placeholder implementation
        // In a real application, you would use FFmpeg or similar to get actual duration
        if (file_exists($filePath)) {
            return '2:30'; // Placeholder duration
        }
        return '0:00';
    }
}
