<?php

namespace App\Http\Controllers;

use App\Models\Watchlist;
use App\Models\Movie;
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
class WatchlistController extends Controller
{
    /**
     * @OA\Get(
     *     path="/watchlist",
     *     summary="Get user's watchlist with pagination",
     *     tags={"Watchlist"},
     *     security={{"bearerAuth": {}}},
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
     *         name="sort",
     *         in="query",
     *         description="Sort watchlist items by field",
     *         required=false,
     *         schema=@OA\Schema(type="string", enum={"created_at", "updated_at", "title", "rating", "release_date"}, example="created_at")
     *     ),
     *     @OA\Parameter(
     *         name="order",
     *         in="query",
     *         description="Sort order",
     *         required=false,
     *         schema=@OA\Schema(type="string", enum={"asc", "desc"}, example="desc")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="User's watchlist retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(
     *                     property="watchlist",
     *                     type="array",
     *                     @OA\Items(
     *                         @OA\Property(property="id", type="integer", example=1),
     *                         @OA\Property(property="user_id", type="integer", example=1),
     *                         @OA\Property(property="movie_id", type="integer", example=1),
     *                         @OA\Property(property="created_at", type="string", example="2026-01-28T10:00:00Z"),
     *                         @OA\Property(property="updated_at", type="string", example="2026-01-28T10:00:00Z"),
     *                         @OA\Property(
     *                             property="movie",
     *                             type="object",
     *                             @OA\Property(property="id", type="integer", example=1),
     *                             @OA\Property(property="title", type="string", example="Action Movie"),
     *                             @OA\Property(property="description", type="string", example="An exciting action movie"),
     *                             @OA\Property(property="release_date", type="string", example="2026-01-28"),
     *                             @OA\Property(property="duration", type="integer", example=120),
     *                             @OA\Property(property="rating", type="number", example=8.5),
     *                             @OA\Property(property="poster_url", type="string", example="https://example.com/poster.jpg"),
     *                             @OA\Property(property="video_url", type="string", example="https://example.com/video.mp4"),
     *                             @OA\Property(property="trailer_url", type="string", example="https://example.com/trailer.mp4"),
     *                             @OA\Property(property="studio_id", type="integer", example=1),
     *                             @OA\Property(property="category_id", type="integer", example=1),
     *                             @OA\Property(
     *                                 property="studio",
     *                                 type="object",
     *                                 @OA\Property(property="id", type="integer", example=1),
     *                                 @OA\Property(property="name", type="string", example="Action Studios")
     *                             ),
     *                             @OA\Property(
     *                                 property="category",
     *                                 type="object",
     *                                 @OA\Property(property="id", type="integer", example=1),
     *                                 @OA\Property(property="name", type="string", example="Action")
     *                             )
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
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated"
     *     )
     * )
     */
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'page' => 'sometimes|integer|min:1',
            'per_page' => 'sometimes|integer|min:1|max:100',
            'sort' => 'sometimes|in:created_at,updated_at,title,rating,release_date',
            'order' => 'sometimes|in:asc,desc',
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
        $sort = $request->get('sort', 'created_at');
        $order = $request->get('order', 'desc');

        $watchlist = Watchlist::where('user_id', $request->user()->id)
            ->with(['movie' => function($query) {
                $query->select('id', 'title', 'description', 'release_date', 'duration', 'rating', 'poster_url', 'video_url', 'trailer_url', 'studio_id', 'category_id')
                    ->with(['studio' => function($query) {
                        $query->select('id', 'name');
                    }])
                    ->with(['category' => function($query) {
                        $query->select('id', 'name');
                    }]);
            }])
            ->join('movies', 'watchlists.movie_id', '=', 'movies.id')
            ->orderBy($sort, $order)
            ->select('watchlists.*')
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'data' => [
                'watchlist' => $watchlist->items(),
                'pagination' => [
                    'current_page' => $watchlist->currentPage(),
                    'last_page' => $watchlist->lastPage(),
                    'per_page' => $watchlist->perPage(),
                    'total' => $watchlist->total(),
                ]
            ]
        ]);
    }

    /**
     * @OA\Post(
     *     path="/watchlist/add",
     *     summary="Add movie to user's watchlist",
     *     tags={"Watchlist"},
     *     security={{"bearerAuth": {}}},
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(property="movie_id", type="integer", example=1)
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Movie added to watchlist successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Movie added to watchlist successfully"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(
     *                     property="watchlist",
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="user_id", type="integer", example=1),
     *                     @OA\Property(property="movie_id", type="integer", example=1),
     *                     @OA\Property(property="created_at", type="string", example="2026-01-28T10:00:00Z"),
     *                     @OA\Property(property="updated_at", type="string", example="2026-01-28T10:00:00Z")
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Movie not found"
     *     ),
     *     @OA\Response(
     *         response=409,
     *         description="Movie already in watchlist"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation errors"
     *     )
     *     )
     * )
     */
    public function add(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'movie_id' => 'required|integer|exists:movies,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check if movie exists
        $movie = Movie::find($request->movie_id);
        if (!$movie) {
            return response()->json([
                'success' => false,
                'message' => 'Movie not found.'
            ], 404);
        }

        // Check if movie is already in user's watchlist
        $existingWatchlist = Watchlist::where('user_id', $request->user()->id)
            ->where('movie_id', $request->movie_id)
            ->first();

        if ($existingWatchlist) {
            return response()->json([
                'success' => false,
                'message' => 'Movie already in your watchlist.'
            ], 409);
        }

        // Add to watchlist
        $watchlist = Watchlist::create([
            'user_id' => $request->user()->id,
            'movie_id' => $request->movie_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Movie added to watchlist successfully',
            'data' => [
                'watchlist' => $watchlist
            ]
        ]);
    }

    /**
     * @OA\Delete(
     *     path="/watchlist/{movie_id}",
     *     summary="Remove movie from user's watchlist",
     *     tags={"Watchlist"},
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(
     *         name="movie_id",
     *         in="path",
     *         description="Movie ID to remove from watchlist",
     *         required=true,
     *         schema=@OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Movie removed from watchlist successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Movie removed from watchlist successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Movie not found in watchlist"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated"
     *     )
     *     )
     * )
     */
    public function remove($movieId)
    {
        $watchlist = Watchlist::where('user_id', auth()->user()->id)
            ->where('movie_id', $movieId)
            ->first();

        if (!$watchlist) {
            return response()->json([
                'success' => false,
                'message' => 'Movie not found in your watchlist.'
            ], 404);
        }

        $watchlist->delete();

        return response()->json([
            'success' => true,
            'message' => 'Movie removed from watchlist successfully'
        ]);
    }

    /**
     * @OA\Get(
     *     path="/watchlist/check/{movie_id}",
     *     summary="Check if movie is in user's watchlist",
     *     tags={"Watchlist"},
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(
     *         name="movie_id",
     *         in="path",
     *         description="Movie ID to check",
     *         required=true,
     *         schema=@OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Check if movie is in watchlist",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object", @OA\Property(property="in_watchlist", type="boolean", example=true))
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated"
     *     )
     *     )
     * )
     */
    public function check($movieId)
    {
        $inWatchlist = Watchlist::where('user_id', auth()->user()->id)
            ->where('movie_id', $movieId)
            ->exists();

        return response()->json([
            'success' => true,
            'data' => [
                'in_watchlist' => $inWatchlist
            ]
        ]);
    }
}
