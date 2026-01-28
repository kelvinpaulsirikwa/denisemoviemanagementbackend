<?php

namespace App\Http\Controllers;

use App\Models\Studio;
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
class ApiStudioController extends Controller
{
    /**
     * @OA\Get(
     *     path="/studios",
     *     summary="Get all studios",
     *     tags={"Studios"},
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
     *         description="Search studios by name",
     *         required=false,
     *         schema=@OA\Schema(type="string", example="Studio Name")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="List of studios",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(
     *                     property="studios",
     *                     type="array",
     *                     @OA\Items(
     *                         @OA\Property(property="id", type="integer", example=1),
     *                         @OA\Property(property="name", type="string", example="Action Studios"),
     *                         @OA\Property(property="description", type="string", example="A studio specializing in action movies"),
     *                         @OA\Property(property="email", type="string", example="contact@actionstudios.com"),
     *                         @OA\Property(property="phone_number", type="string", example="+1234567890"),
     *                         @OA\Property(property="logo", type="string", example="studios/logos/logo.jpg"),
     *                         @OA\Property(property="owner_id", type="integer", example=1),
     *                         @OA\Property(property="created_at", type="string", example="2026-01-28T10:00:00Z"),
     *                         @OA\Property(property="updated_at", type="string", example="2026-01-28T10:00:00Z")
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

        $query = Studio::select('id', 'name', 'description', 'email', 'phone_number', 'logo', 'owner_id', 'created_at', 'updated_at')
            ->with(['owner' => function($query) {
                $query->select('id', 'name', 'email');
            }]);

        if ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        }

        $studios = $query->orderBy('name', 'asc')
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'data' => [
                'studios' => $studios->items(),
                'pagination' => [
                    'current_page' => $studios->currentPage(),
                    'last_page' => $studios->lastPage(),
                    'per_page' => $studios->perPage(),
                    'total' => $studios->total(),
                ]
            ]
        ]);
    }

    /**
     * @OA\Get(
     *     path="/studios/{id}",
     *     summary="Get specific studio by ID",
     *     tags={"Studios"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Studio ID",
     *         required=true,
     *         schema=@OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Studio details",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(
     *                     property="studio",
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="name", type="string", example="Action Studios"),
     *                     @OA\Property(property="description", type="string", example="A studio specializing in action movies"),
     *                     @OA\Property(property="email", type="string", example="contact@actionstudios.com"),
     *                     @OA\Property(property="phone_number", type="string", example="+1234567890"),
     *                     @OA\Property(property="logo", type="string", example="studios/logos/logo.jpg"),
     *                     @OA\Property(property="owner_id", type="integer", example=1),
     *                     @OA\Property(property="created_at", type="string", example="2026-01-28T10:00:00Z"),
     *                     @OA\Property(property="updated_at", type="string", example="2026-01-28T10:00:00Z"),
     *                     @OA\Property(
     *                         property="owner",
     *                         type="object",
     *                         @OA\Property(property="id", type="integer", example=1),
     *                         @OA\Property(property="name", type="string", example="John Doe"),
     *                         @OA\Property(property="email", type="string", example="john@example.com")
     *                     )
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Studio not found"
     *     )
     * )
     */
    public function show($id)
    {
        $studio = Studio::select('id', 'name', 'description', 'email', 'phone_number', 'logo', 'owner_id', 'created_at', 'updated_at')
            ->with(['owner' => function($query) {
                $query->select('id', 'name', 'email');
            }])
            ->find($id);

        if (!$studio) {
            return response()->json([
                'success' => false,
                'message' => 'Studio not found.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'studio' => $studio
            ]
        ]);
    }

    /**
     * @OA\Get(
     *     path="/studios/{id}/movies",
     *     summary="Get all movies within a specific studio",
     *     tags={"Studios"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Studio ID",
     *         required=true,
     *         schema=@OA\Schema(type="integer", example=1)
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
     *         name="category_id",
     *         in="query",
     *         description="Filter movies by category ID",
     *         required=false,
     *         schema=@OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="List of movies in studio",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(
     *                     property="studio",
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="name", type="string", example="Action Studios"),
     *                     @OA\Property(property="description", type="string", example="A studio specializing in action movies")
     *                 ),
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
     *                         @OA\Property(property="studio_id", type="integer", example=1),
     *                         @OA\Property(property="category_id", type="integer", example=1),
     *                         @OA\Property(property="created_at", type="string", example="2026-01-28T10:00:00Z"),
     *                         @OA\Property(property="updated_at", type="string", example="2026-01-28T10:00:00Z"),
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
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Studio not found"
     *     )
     * )
     */
    public function movies($id, Request $request)
    {
        $studio = Studio::find($id);

        if (!$studio) {
            return response()->json([
                'success' => false,
                'message' => 'Studio not found.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'page' => 'sometimes|integer|min:1',
            'per_page' => 'sometimes|integer|min:1|max:100',
            'sort' => 'sometimes|in:title,release_date,rating,created_at',
            'order' => 'sometimes|in:asc,desc',
            'category_id' => 'sometimes|integer|exists:categories,id',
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
        $sort = $request->get('sort', 'title');
        $order = $request->get('order', 'asc');
        $categoryId = $request->get('category_id');

        $query = Movie::where('studio_id', $id)
            ->select('id', 'title', 'description', 'release_date', 'duration', 'rating', 'poster_url', 'studio_id', 'category_id', 'created_at', 'updated_at')
            ->with(['category' => function($query) {
                $query->select('id', 'name');
            }]);

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $movies = $query->orderBy($sort, $order)
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'data' => [
                'studio' => [
                    'id' => $studio->id,
                    'name' => $studio->name,
                    'description' => $studio->description
                ],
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
}
