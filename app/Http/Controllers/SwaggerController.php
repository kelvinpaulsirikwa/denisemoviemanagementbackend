<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SwaggerController extends Controller
{
    /**
     * Display the Swagger documentation.
     */
    public function index()
    {
        return view('swagger.index');
    }

    /**
     * Generate the OpenAPI JSON specification.
     */
    public function json()
    {
        return response()->json([
            'openapi' => '3.0.0',
            'info' => [
                'title' => 'API Documentation',
                'version' => '1.0.0',
                'description' => 'API User Management System Documentation',
                'contact' => [
                    'email' => 'admin@example.com',
                    'name' => 'API Admin'
                ],
                'license' => [
                    'name' => 'MIT',
                    'url' => 'https://opensource.org/licenses/MIT'
                ]
            ],
            'servers' => [
                [
                    'url' => url('/api'),
                    'description' => 'API Server'
                ]
            ],
            'paths' => [
                '/login' => [
                    'post' => [
                        'summary' => 'Login or Register API User',
                        'tags' => ['Authentication'],
                        'requestBody' => [
                            'content' => [
                                'application/json' => [
                                    'schema' => [
                                        'type' => 'object',
                                        'required' => ['useremail', 'username'],
                                        'properties' => [
                                            'useremail' => [
                                                'type' => 'string',
                                                'format' => 'email',
                                                'example' => 'user@example.com'
                                            ],
                                            'username' => [
                                                'type' => 'string',
                                                'example' => 'johndoe'
                                            ],
                                            'userimagedp' => [
                                                'type' => 'string',
                                                'format' => 'uri',
                                                'example' => 'https://example.com/image.jpg'
                                            ],
                                            'date_timestample' => [
                                                'type' => 'string',
                                                'format' => 'date-time',
                                                'example' => '2026-01-28T10:00:00Z'
                                            ],
                                            'createdat' => [
                                                'type' => 'string',
                                                'format' => 'date-time',
                                                'example' => '2026-01-28T10:00:00Z'
                                            ]
                                        ]
                                    ]
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Successful login/registration',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'success' => [
                                                    'type' => 'boolean',
                                                    'example' => true
                                                ],
                                                'message' => [
                                                    'type' => 'string',
                                                    'example' => 'API user created and logged in successfully'
                                                ],
                                                'data' => [
                                                    'type' => 'object',
                                                    'properties' => [
                                                        'user' => [
                                                            '$ref' => '#/components/schemas/ApiUser'
                                                        ],
                                                        'token' => [
                                                            'type' => 'string',
                                                            'example' => '1|abc123...'
                                                        ],
                                                        'token_type' => [
                                                            'type' => 'string',
                                                            'example' => 'Bearer'
                                                        ]
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '422' => [
                                'description' => 'Validation errors'
                            ],
                            '500' => [
                                'description' => 'Server error'
                            ]
                        ]
                    ]
                ],
                '/user' => [
                    'get' => [
                        'summary' => 'Get authenticated user details',
                        'tags' => ['Authentication'],
                        'security' => [['bearerAuth' => []]],
                        'responses' => [
                            '200' => [
                                'description' => 'User details retrieved successfully',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'success' => [
                                                    'type' => 'boolean',
                                                    'example' => true
                                                ],
                                                'data' => [
                                                    'type' => 'object',
                                                    'properties' => [
                                                        'user' => [
                                                            '$ref' => '#/components/schemas/ApiUser'
                                                        ]
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '401' => [
                                'description' => 'Unauthenticated'
                            ]
                        ]
                    ]
                ],
                '/logout' => [
                    'post' => [
                        'summary' => 'Logout from current device',
                        'tags' => ['Authentication'],
                        'security' => [['bearerAuth' => []]],
                        'responses' => [
                            '200' => [
                                'description' => 'Logged out successfully'
                            ],
                            '401' => [
                                'description' => 'Unauthenticated'
                            ]
                        ]
                    ]
                ],
                '/logout-all' => [
                    'post' => [
                        'summary' => 'Logout from all devices',
                        'tags' => ['Authentication'],
                        'security' => [['bearerAuth' => []]],
                        'responses' => [
                            '200' => [
                                'description' => 'Logged out from all devices successfully'
                            ],
                            '401' => [
                                'description' => 'Unauthenticated'
                            ]
                        ]
                    ]
                ],
                '/categories' => [
                    'get' => [
                        'summary' => 'Get all categories',
                        'tags' => ['Categories'],
                        'parameters' => [
                            [
                                'name' => 'page',
                                'in' => 'query',
                                'description' => 'Page number for pagination',
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ],
                            [
                                'name' => 'per_page',
                                'in' => 'query',
                                'description' => 'Number of items per page',
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 20
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'List of categories',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'success' => [
                                                    'type' => 'boolean',
                                                    'example' => true
                                                ],
                                                'data' => [
                                                    'type' => 'object',
                                                    'properties' => [
                                                        'categories' => [
                                                            'type' => 'array',
                                                            'items' => [
                                                                '$ref' => '#/components/schemas/Category'
                                                            ]
                                                        ],
                                                        'pagination' => [
                                                            '$ref' => '#/components/schemas/Pagination'
                                                        ]
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ]
                ],
                '/categories/{id}' => [
                    'get' => [
                        'summary' => 'Get specific category by ID',
                        'tags' => ['Categories'],
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'required' => true,
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Category details',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'success' => [
                                                    'type' => 'boolean',
                                                    'example' => true
                                                ],
                                                'data' => [
                                                    'type' => 'object',
                                                    'properties' => [
                                                        'category' => [
                                                            '$ref' => '#/components/schemas/Category'
                                                        ]
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '404' => [
                                'description' => 'Category not found'
                            ]
                        ]
                    ]
                ],
                '/categories/{id}/movies' => [
                    'get' => [
                        'summary' => 'Get all movies within a specific category',
                        'tags' => ['Categories'],
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'required' => true,
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ],
                            [
                                'name' => 'page',
                                'in' => 'query',
                                'description' => 'Page number for pagination',
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ],
                            [
                                'name' => 'per_page',
                                'in' => 'query',
                                'description' => 'Number of items per page',
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 20
                                ]
                            ],
                            [
                                'name' => 'sort',
                                'in' => 'query',
                                'description' => 'Sort movies by field',
                                'schema' => [
                                    'type' => 'string',
                                    'enum' => ['title', 'release_date', 'created_at'],
                                    'example' => 'title'
                                ]
                            ],
                            [
                                'name' => 'order',
                                'in' => 'query',
                                'description' => 'Sort order',
                                'schema' => [
                                    'type' => 'string',
                                    'enum' => ['asc', 'desc'],
                                    'example' => 'asc'
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'List of movies in category',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'success' => [
                                                    'type' => 'boolean',
                                                    'example' => true
                                                ],
                                                'data' => [
                                                    'type' => 'object',
                                                    'properties' => [
                                                        'category' => [
                                                            '$ref' => '#/components/schemas/Category'
                                                        ],
                                                        'movies' => [
                                                            'type' => 'array',
                                                            'items' => [
                                                                '$ref' => '#/components/schemas/Movie'
                                                            ]
                                                        ],
                                                        'pagination' => [
                                                            '$ref' => '#/components/schemas/Pagination'
                                                        ]
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '404' => [
                                'description' => 'Category not found'
                            ]
                        ]
                    ]
                ],
                '/studios' => [
                    'get' => [
                        'summary' => 'Get all studios',
                        'tags' => ['Studios'],
                        'parameters' => [
                            [
                                'name' => 'page',
                                'in' => 'query',
                                'description' => 'Page number for pagination',
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ],
                            [
                                'name' => 'per_page',
                                'in' => 'query',
                                'description' => 'Number of items per page',
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 20
                                ]
                            ],
                            [
                                'name' => 'search',
                                'in' => 'query',
                                'description' => 'Search studios by name',
                                'schema' => [
                                    'type' => 'string',
                                    'example' => 'Studio Name'
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'List of studios',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'success' => [
                                                    'type' => 'boolean',
                                                    'example' => true
                                                ],
                                                'data' => [
                                                    'type' => 'object',
                                                    'properties' => [
                                                        'studios' => [
                                                            'type' => 'array',
                                                            'items' => [
                                                                '$ref' => '#/components/schemas/Studio'
                                                            ]
                                                        ],
                                                        'pagination' => [
                                                            '$ref' => '#/components/schemas/Pagination'
                                                        ]
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ]
                ],
                '/studios/{id}' => [
                    'get' => [
                        'summary' => 'Get specific studio by ID',
                        'tags' => ['Studios'],
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'required' => true,
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Studio details',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'success' => [
                                                    'type' => 'boolean',
                                                    'example' => true
                                                ],
                                                'data' => [
                                                    'type' => 'object',
                                                    'properties' => [
                                                        'studio' => [
                                                            '$ref' => '#/components/schemas/Studio'
                                                        ]
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '404' => [
                                'description' => 'Studio not found'
                            ]
                        ]
                    ]
                ],
                '/studios/{id}/movies' => [
                    'get' => [
                        'summary' => 'Get all movies within a specific studio',
                        'tags' => ['Studios'],
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'required' => true,
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ],
                            [
                                'name' => 'page',
                                'in' => 'query',
                                'description' => 'Page number for pagination',
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ],
                            [
                                'name' => 'per_page',
                                'in' => 'query',
                                'description' => 'Number of items per page',
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 20
                                ]
                            ],
                            [
                                'name' => 'sort',
                                'in' => 'query',
                                'description' => 'Sort movies by field',
                                'schema' => [
                                    'type' => 'string',
                                    'enum' => ['title', 'release_date', 'rating', 'created_at'],
                                    'example' => 'title'
                                ]
                            ],
                            [
                                'name' => 'order',
                                'in' => 'query',
                                'description' => 'Sort order',
                                'schema' => [
                                    'type' => 'string',
                                    'enum' => ['asc', 'desc'],
                                    'example' => 'asc'
                                ]
                            ],
                            [
                                'name' => 'category_id',
                                'in' => 'query',
                                'description' => 'Filter movies by category ID',
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'List of movies in studio',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'success' => [
                                                    'type' => 'boolean',
                                                    'example' => true
                                                ],
                                                'data' => [
                                                    'type' => 'object',
                                                    'properties' => [
                                                        'studio' => [
                                                            '$ref' => '#/components/schemas/Studio'
                                                        ],
                                                        'movies' => [
                                                            'type' => 'array',
                                                            'items' => [
                                                                '$ref' => '#/components/schemas/Movie'
                                                            ]
                                                        ],
                                                        'pagination' => [
                                                            '$ref' => '#/components/schemas/Pagination'
                                                        ]
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '404' => [
                                'description' => 'Studio not found'
                            ]
                        ]
                    ]
                ],
                '/movies' => [
                    'get' => [
                        'summary' => 'Get all movies with pagination',
                        'tags' => ['Movies'],
                        'parameters' => [
                            [
                                'name' => 'page',
                                'in' => 'query',
                                'description' => 'Page number for pagination',
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ],
                            [
                                'name' => 'per_page',
                                'in' => 'query',
                                'description' => 'Number of items per page',
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 20
                                ]
                            ],
                            [
                                'name' => 'search',
                                'in' => 'query',
                                'description' => 'Search movies by title',
                                'schema' => [
                                    'type' => 'string',
                                    'example' => 'Action Movie'
                                ]
                            ],
                            [
                                'name' => 'category_id',
                                'in' => 'query',
                                'description' => 'Filter movies by category ID',
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ],
                            [
                                'name' => 'studio_id',
                                'in' => 'query',
                                'description' => 'Filter movies by studio ID',
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ],
                            [
                                'name' => 'sort',
                                'in' => 'query',
                                'description' => 'Sort movies by field',
                                'schema' => [
                                    'type' => 'string',
                                    'enum' => ['title', 'release_date', 'rating', 'created_at'],
                                    'example' => 'title'
                                ]
                            ],
                            [
                                'name' => 'order',
                                'in' => 'query',
                                'description' => 'Sort order',
                                'schema' => [
                                    'type' => 'string',
                                    'enum' => ['asc', 'desc'],
                                    'example' => 'asc'
                                ]
                            ],
                            [
                                'name' => 'min_rating',
                                'in' => 'query',
                                'description' => 'Filter movies by minimum rating',
                                'schema' => [
                                    'type' => 'number',
                                    'example' => 7.0
                                ]
                            ],
                            [
                                'name' => 'max_rating',
                                'in' => 'query',
                                'description' => 'Filter movies by maximum rating',
                                'schema' => [
                                    'type' => 'number',
                                    'example' => 10.0
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'List of movies',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'success' => [
                                                    'type' => 'boolean',
                                                    'example' => true
                                                ],
                                                'data' => [
                                                    'type' => 'object',
                                                    'properties' => [
                                                        'movies' => [
                                                            'type' => 'array',
                                                            'items' => [
                                                                '$ref' => '#/components/schemas/Movie'
                                                            ]
                                                        ],
                                                        'pagination' => [
                                                            '$ref' => '#/components/schemas/Pagination'
                                                        ]
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ]
                ],
                '/movies/search' => [
                    'get' => [
                        'summary' => 'Search movies by name with advanced filtering',
                        'tags' => ['Movies'],
                        'parameters' => [
                            [
                                'name' => 'q',
                                'in' => 'query',
                                'description' => 'Search query for movie title',
                                'required' => true,
                                'schema' => [
                                    'type' => 'string',
                                    'example' => 'Action'
                                ]
                            ],
                            [
                                'name' => 'page',
                                'in' => 'query',
                                'description' => 'Page number for pagination',
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ],
                            [
                                'name' => 'per_page',
                                'in' => 'query',
                                'description' => 'Number of items per page',
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 20
                                ]
                            ],
                            [
                                'name' => 'category_id',
                                'in' => 'query',
                                'description' => 'Filter search results by category ID',
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ],
                            [
                                'name' => 'studio_id',
                                'in' => 'query',
                                'description' => 'Filter search results by studio ID',
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ],
                            [
                                'name' => 'sort',
                                'in' => 'query',
                                'description' => 'Sort search results by field',
                                'schema' => [
                                    'type' => 'string',
                                    'enum' => ['title', 'release_date', 'rating', 'created_at', 'relevance'],
                                    'example' => 'relevance'
                                ]
                            ],
                            [
                                'name' => 'order',
                                'in' => 'query',
                                'description' => 'Sort order',
                                'schema' => [
                                    'type' => 'string',
                                    'enum' => ['asc', 'desc'],
                                    'example' => 'desc'
                                ]
                            ],
                            [
                                'name' => 'min_rating',
                                'in' => 'query',
                                'description' => 'Filter search results by minimum rating',
                                'schema' => [
                                    'type' => 'number',
                                    'example' => 7.0
                                ]
                            ],
                            [
                                'name' => 'max_rating',
                                'in' => 'query',
                                'description' => 'Filter search results by maximum rating',
                                'schema' => [
                                    'type' => 'number',
                                    'example' => 10.0
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Search results retrieved successfully',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'success' => [
                                                    'type' => 'boolean',
                                                    'example' => true
                                                ],
                                                'data' => [
                                                    'type' => 'object',
                                                    'properties' => [
                                                        'movies' => [
                                                            'type' => 'array',
                                                            'items' => [
                                                                '$ref' => '#/components/schemas/Movie'
                                                            ]
                                                        ],
                                                        'pagination' => [
                                                            '$ref' => '#/components/schemas/Pagination'
                                                        ],
                                                        'search_info' => [
                                                            'type' => 'object',
                                                            'properties' => [
                                                                'query' => [
                                                                    'type' => 'string',
                                                                    'example' => 'Action'
                                                                ],
                                                                'total_results' => [
                                                                    'type' => 'integer',
                                                                    'example' => 50
                                                                ],
                                                                'search_time' => [
                                                                    'type' => 'number',
                                                                    'example' => 0.05
                                                                ]
                                                            ]
                                                        ]
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '422' => [
                                'description' => 'Validation error - search query is required'
                            ]
                        ]
                    ]
                ],
                '/movies/{id}' => [
                    'get' => [
                        'summary' => 'Get specific movie by ID with streaming support',
                        'tags' => ['Movies'],
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'required' => true,
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Movie details with streaming information',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'success' => [
                                                    'type' => 'boolean',
                                                    'example' => true
                                                ],
                                                'data' => [
                                                    'type' => 'object',
                                                    'properties' => [
                                                        'movie' => [
                                                            '$ref' => '#/components/schemas/Movie'
                                                        ]
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '404' => [
                                'description' => 'Movie not found'
                            ]
                        ]
                    ]
                ],
                '/movies/{id}/stream' => [
                    'get' => [
                        'summary' => 'Get movie streaming information',
                        'tags' => ['Movies'],
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'required' => true,
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ],
                            [
                                'name' => 'quality',
                                'in' => 'query',
                                'description' => 'Preferred streaming quality',
                                'schema' => [
                                    'type' => 'string',
                                    'enum' => ['360p', '480p', '720p', '1080p', '4k'],
                                    'example' => '720p'
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Streaming information',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'success' => [
                                                    'type' => 'boolean',
                                                    'example' => true
                                                ],
                                                'data' => [
                                                    'type' => 'object',
                                                    'properties' => [
                                                        'movie_id' => [
                                                            'type' => 'integer',
                                                            'example' => 1
                                                        ],
                                                        'title' => [
                                                            'type' => 'string',
                                                            'example' => 'Action Movie'
                                                        ],
                                                        'stream_url' => [
                                                            'type' => 'string',
                                                            'example' => 'http://127.0.0.1:8000/api/stream/1/hls'
                                                        ],
                                                        'quality' => [
                                                            'type' => 'string',
                                                            'example' => '720p'
                                                        ],
                                                        'format' => [
                                                            'type' => 'string',
                                                            'example' => 'hls'
                                                        ],
                                                        'duration' => [
                                                            'type' => 'integer',
                                                            'example' => 7200
                                                        ],
                                                        'file_size' => [
                                                            'type' => 'integer',
                                                            'example' => 1073741824
                                                        ],
                                                        'available_qualities' => [
                                                            'type' => 'array',
                                                            'items' => [
                                                                'type' => 'string'
                                                            ],
                                                            'example' => ['360p', '480p', '720p', '1080p', '4k']
                                                        ],
                                                        'subtitles' => [
                                                            'type' => 'array',
                                                            'items' => [
                                                                'type' => 'string'
                                                            ],
                                                            'example' => ['https://example.com/subtitles/en.vtt']
                                                        ]
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '404' => [
                                'description' => 'Movie not found'
                            ]
                        ]
                    ]
                ],
                '/stream/{movieId}/video' => [
                    'get' => [
                        'summary' => 'Stream video file directly',
                        'tags' => ['Streaming'],
                        'parameters' => [
                            [
                                'name' => 'movieId',
                                'in' => 'path',
                                'description' => 'Movie ID',
                                'required' => true,
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ],
                            [
                                'name' => 'Range',
                                'in' => 'header',
                                'description' => 'HTTP Range header for partial content (video seeking)',
                                'required' => false,
                                'schema' => [
                                    'type' => 'string',
                                    'example' => 'bytes=0-1023'
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Video file streamed with proper headers',
                                'headers' => [
                                    'Content-Type' => [
                                        'description' => 'MIME type of video file',
                                        'schema' => [
                                            'type' => 'string',
                                            'example' => 'video/mp4'
                                        ]
                                    ],
                                    'Content-Length' => [
                                        'description' => 'Size of video file in bytes',
                                        'schema' => [
                                            'type' => 'integer',
                                            'example' => 1073741824
                                        ]
                                    ],
                                    'Accept-Ranges' => [
                                        'description' => 'Indicates server accepts range requests',
                                        'schema' => [
                                            'type' => 'string',
                                            'example' => 'bytes'
                                        ]
                                    ],
                                    'Content-Disposition' => [
                                        'description' => 'How content should be displayed',
                                        'schema' => [
                                            'type' => 'string',
                                            'example' => 'inline; filename=video.mp4'
                                        ]
                                    ]
                                ]
                            ],
                            '206' => [
                                'description' => 'Partial content (range request) for video seeking',
                                'headers' => [
                                    'Content-Range' => [
                                        'description' => 'Range of bytes being served',
                                        'schema' => [
                                            'type' => 'string',
                                            'example' => 'bytes 0-1023/1073741824'
                                        ]
                                    ]
                                ]
                            ],
                            '404' => [
                                'description' => 'Movie or video file not found',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'success' => [
                                                    'type' => 'boolean',
                                                    'example' => false
                                                ],
                                                'message' => [
                                                    'type' => 'string',
                                                    'example' => 'Video file not found'
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ]
                ],
                '/stream/{movieId}/hls' => [
                    'get' => [
                        'summary' => 'Generate HLS playlist for adaptive streaming',
                        'tags' => ['Streaming'],
                        'parameters' => [
                            [
                                'name' => 'movieId',
                                'in' => 'path',
                                'description' => 'Movie ID',
                                'required' => true,
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'HLS playlist file for video streaming',
                                'headers' => [
                                    'Content-Type' => [
                                        'description' => 'MIME type for HLS playlist',
                                        'schema' => [
                                            'type' => 'string',
                                            'example' => 'application/vnd.apple.mpegurl'
                                        ]
                                    ]
                                ],
                                'content' => [
                                    'application/vnd.apple.mpegurl' => [
                                        'schema' => [
                                            'type' => 'string',
                                            'example' => "#EXTM3U\n#EXT-X-VERSION:3\n#EXT-X-TARGETDURATION:10\n#EXT-X-MEDIA-SEQUENCE:0\n#EXTINF:10.0,\nhttp://127.0.0.1:8000/api/stream/1/video\n#EXT-X-ENDLIST"
                                        ]
                                    ]
                                ]
                            ],
                            '404' => [
                                'description' => 'Movie or video file not found',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'success' => [
                                                    'type' => 'boolean',
                                                    'example' => false
                                                ],
                                                'message' => [
                                                    'type' => 'string',
                                                    'example' => 'Video file not found'
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ]
                ],
                '/movies/{id}/parts' => [
                    'get' => [
                        'summary' => 'Get all parts/episodes for a specific movie',
                        'tags' => ['Movies'],
                        'security' => [['bearerAuth' => []]],
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'description' => 'Movie ID',
                                'required' => true,
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ],
                            [
                                'name' => 'part_type',
                                'in' => 'query',
                                'description' => 'Filter by part type (episode, scene, segment, chapter)',
                                'required' => false,
                                'schema' => [
                                    'type' => 'string',
                                    'enum' => ['episode', 'scene', 'segment', 'chapter'],
                                    'example' => 'episode'
                                ]
                            ],
                            [
                                'name' => 'sort',
                                'in' => 'query',
                                'description' => 'Sort parts by field',
                                'required' => false,
                                'schema' => [
                                    'type' => 'string',
                                    'enum' => ['part_number', 'title', 'duration', 'created_at'],
                                    'example' => 'part_number'
                                ]
                            ],
                            [
                                'name' => 'order',
                                'in' => 'query',
                                'description' => 'Sort order',
                                'required' => false,
                                'schema' => [
                                    'type' => 'string',
                                    'enum' => ['asc', 'desc'],
                                    'example' => 'asc'
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'List of movie parts/episodes',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'success' => [
                                                    'type' => 'boolean',
                                                    'example' => true
                                                ],
                                                'data' => [
                                                    'type' => 'object',
                                                    'properties' => [
                                                        'movie_id' => [
                                                            'type' => 'integer',
                                                            'example' => 1
                                                        ],
                                                        'movie_title' => [
                                                            'type' => 'string',
                                                            'example' => 'Action Movie'
                                                        ],
                                                        'total_parts' => [
                                                            'type' => 'integer',
                                                            'example' => 5
                                                        ],
                                                        'parts' => [
                                                            'type' => 'array',
                                                            'items' => [
                                                                'type' => 'object',
                                                                'properties' => [
                                                                    'id' => [
                                                                        'type' => 'integer',
                                                                        'example' => 1
                                                                    ],
                                                                    'title' => [
                                                                        'type' => 'string',
                                                                        'example' => 'Episode 1: The Beginning'
                                                                    ],
                                                                    'part_type' => [
                                                                        'type' => 'string',
                                                                        'example' => 'episode'
                                                                    ],
                                                                    'part_number' => [
                                                                        'type' => 'integer',
                                                                        'example' => 1
                                                                    ],
                                                                    'duration' => [
                                                                        'type' => 'string',
                                                                        'example' => '45:30'
                                                                    ],
                                                                    'video_url' => [
                                                                        'type' => 'string',
                                                                        'example' => 'studios/1/movies/1/parts/episode1.mp4'
                                                                    ],
                                                                    'stream_url' => [
                                                                        'type' => 'string',
                                                                        'example' => 'http://localhost/api/stream/part/1/video'
                                                                    ],
                                                                    'created_at' => [
                                                                        'type' => 'string',
                                                                        'example' => '2026-01-28T10:00:00Z'
                                                                    ],
                                                                    'updated_at' => [
                                                                        'type' => 'string',
                                                                        'example' => '2026-01-28T10:00:00Z'
                                                                    ]
                                                                ]
                                                            ]
                                                        ]
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '404' => [
                                'description' => 'Movie not found'
                            ],
                            '422' => [
                                'description' => 'Validation errors'
                            ]
                        ]
                    ]
                ],
                '/movies/{id}/trailer' => [
                    'get' => [
                        'summary' => 'Get movie trailer information and streaming URL',
                        'tags' => ['Movies'],
                        'security' => [['bearerAuth' => []]],
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'description' => 'Movie ID',
                                'required' => true,
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Movie trailer information',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'success' => [
                                                    'type' => 'boolean',
                                                    'example' => true
                                                ],
                                                'data' => [
                                                    'type' => 'object',
                                                    'properties' => [
                                                        'movie_id' => [
                                                            'type' => 'integer',
                                                            'example' => 1
                                                        ],
                                                        'movie_title' => [
                                                            'type' => 'string',
                                                            'example' => 'Action Movie'
                                                        ],
                                                        'trailer_url' => [
                                                            'type' => 'string',
                                                            'example' => 'studios/1/trailers/movie1_trailer.mp4'
                                                        ],
                                                        'stream_url' => [
                                                            'type' => 'string',
                                                            'example' => 'http://localhost/api/trailer/1/stream'
                                                        ],
                                                        'duration' => [
                                                            'type' => 'string',
                                                            'example' => '2:30'
                                                        ],
                                                        'file_size' => [
                                                            'type' => 'integer',
                                                            'example' => 52428800
                                                        ],
                                                        'format' => [
                                                            'type' => 'string',
                                                            'example' => 'mp4'
                                                        ],
                                                        'resolution' => [
                                                            'type' => 'string',
                                                            'example' => '1080p'
                                                        ],
                                                        'has_trailer' => [
                                                            'type' => 'boolean',
                                                            'example' => true
                                                        ]
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '404' => [
                                'description' => 'Movie not found or no trailer available'
                            ]
                        ]
                    ]
                ],
                '/stream/part/{partId}/video' => [
                    'get' => [
                        'summary' => 'Stream movie part/episode video',
                        'tags' => ['Streaming'],
                        'security' => [['bearerAuth' => []]],
                        'parameters' => [
                            [
                                'name' => 'partId',
                                'in' => 'path',
                                'description' => 'Movie Part ID',
                                'required' => true,
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ],
                            [
                                'name' => 'Range',
                                'in' => 'header',
                                'description' => 'HTTP Range header for partial content (video seeking)',
                                'required' => false,
                                'schema' => [
                                    'type' => 'string',
                                    'example' => 'bytes=0-1023'
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Video stream for movie part',
                                'headers' => [
                                    'Content-Type' => [
                                        'description' => 'Video MIME type',
                                        'schema' => [
                                            'type' => 'string',
                                            'example' => 'video/mp4'
                                        ]
                                    ],
                                    'Content-Length' => [
                                        'description' => 'File size in bytes',
                                        'schema' => [
                                            'type' => 'integer',
                                            'example' => 1073741824
                                        ]
                                    ],
                                    'Accept-Ranges' => [
                                        'description' => 'Range request support',
                                        'schema' => [
                                            'type' => 'string',
                                            'example' => 'bytes'
                                        ]
                                    ]
                                ]
                            ],
                            '404' => [
                                'description' => 'Movie part not found'
                            ]
                        ]
                    ]
                ],
                '/trailer/{movieId}/stream' => [
                    'get' => [
                        'summary' => 'Stream movie trailer video',
                        'tags' => ['Streaming'],
                        'security' => [['bearerAuth' => []]],
                        'parameters' => [
                            [
                                'name' => 'movieId',
                                'in' => 'path',
                                'description' => 'Movie ID',
                                'required' => true,
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ],
                            [
                                'name' => 'Range',
                                'in' => 'header',
                                'description' => 'HTTP Range header for partial content (video seeking)',
                                'required' => false,
                                'schema' => [
                                    'type' => 'string',
                                    'example' => 'bytes=0-1023'
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Trailer video stream',
                                'headers' => [
                                    'Content-Type' => [
                                        'description' => 'Video MIME type',
                                        'schema' => [
                                            'type' => 'string',
                                            'example' => 'video/mp4'
                                        ]
                                    ],
                                    'Content-Length' => [
                                        'description' => 'File size in bytes',
                                        'schema' => [
                                            'type' => 'integer',
                                            'example' => 52428800
                                        ]
                                    ],
                                    'Accept-Ranges' => [
                                        'description' => 'Range request support',
                                        'schema' => [
                                            'type' => 'string',
                                            'example' => 'bytes'
                                        ]
                                    ]
                                ]
                            ],
                            '404' => [
                                'description' => 'Trailer not found'
                            ]
                        ]
                    ]
                ],
                '/watchlist' => [
                    'get' => [
                        'summary' => 'Get user\'s watchlist with pagination',
                        'tags' => ['Watchlist'],
                        'security' => [['bearerAuth' => []]],
                        'parameters' => [
                            [
                                'name' => 'page',
                                'in' => 'query',
                                'description' => 'Page number for pagination',
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ],
                            [
                                'name' => 'per_page',
                                'in' => 'query',
                                'description' => 'Number of items per page',
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 20
                                ]
                            ],
                            [
                                'name' => 'sort',
                                'in' => 'query',
                                'description' => 'Sort watchlist items by field',
                                'schema' => [
                                    'type' => 'string',
                                    'enum' => ['created_at', 'updated_at', 'title', 'rating', 'release_date'],
                                    'example' => 'created_at'
                                ]
                            ],
                            [
                                'name' => 'order',
                                'in' => 'query',
                                'description' => 'Sort order',
                                'schema' => [
                                    'type' => 'string',
                                    'enum' => ['asc', 'desc'],
                                    'example' => 'desc'
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'User\'s watchlist retrieved successfully',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'success' => [
                                                    'type' => 'boolean',
                                                    'example' => true
                                                ],
                                                'data' => [
                                                    'type' => 'object',
                                                    'properties' => [
                                                        'watchlist' => [
                                                            'type' => 'array',
                                                            'items' => [
                                                                '$ref' => '#/components/schemas/WatchlistItem'
                                                            ]
                                                        ],
                                                        'pagination' => [
                                                            '$ref' => '#/components/schemas/Pagination'
                                                        ]
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '401' => [
                                'description' => 'Unauthenticated'
                            ]
                        ]
                    ]
                ],
                '/watchlist/add' => [
                    'post' => [
                        'summary' => 'Add movie to user\'s watchlist',
                        'tags' => ['Watchlist'],
                        'security' => [['bearerAuth' => []]],
                        'requestBody' => [
                            'content' => [
                                'application/json' => [
                                    'schema' => [
                                        'type' => 'object',
                                        'properties' => [
                                            'movie_id' => [
                                                'type' => 'integer',
                                                'example' => 1
                                            ]
                                        ]
                                    ]
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Movie added to watchlist successfully',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'success' => [
                                                    'type' => 'boolean',
                                                    'example' => true
                                                ],
                                                'message' => [
                                                    'type' => 'string',
                                                    'example' => 'Movie added to watchlist successfully'
                                                ],
                                                'data' => [
                                                    'type' => 'object',
                                                    'properties' => [
                                                        'watchlist' => [
                                                            '$ref' => '#/components/schemas/WatchlistItem'
                                                        ]
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '404' => [
                                'description' => 'Movie not found'
                            ],
                            '409' => [
                                'description' => 'Movie already in watchlist'
                            ],
                            '401' => [
                                'description' => 'Unauthenticated'
                            ],
                            '422' => [
                                'description' => 'Validation errors'
                            ]
                        ]
                    ]
                ],
                '/watchlist/{id}' => [
                    'delete' => [
                        'summary' => 'Remove movie from user\'s watchlist',
                        'tags' => ['Watchlist'],
                        'security' => [['bearerAuth' => []]],
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'description' => 'Movie ID to remove from watchlist',
                                'required' => true,
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Movie removed from watchlist successfully',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'success' => [
                                                    'type' => 'boolean',
                                                    'example' => true
                                                ],
                                                'message' => [
                                                    'type' => 'string',
                                                    'example' => 'Movie removed from watchlist successfully'
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '404' => [
                                'description' => 'Movie not found in watchlist'
                            ],
                            '401' => [
                                'description' => 'Unauthenticated'
                            ]
                        ]
                    ]
                ],
                '/watchlist/check/{id}' => [
                    'get' => [
                        'summary' => 'Check if movie is in user\'s watchlist',
                        'tags' => ['Watchlist'],
                        'security' => [['bearerAuth' => []]],
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'description' => 'Movie ID to check',
                                'required' => true,
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Check if movie is in watchlist',
                                'content' => [
                                    'application/json' => [
                                        'schema' => [
                                            'type' => 'object',
                                            'properties' => [
                                                'success' => [
                                                    'type' => 'boolean',
                                                    'example' => true
                                                ],
                                                'data' => [
                                                    'type' => 'object',
                                                    'properties' => [
                                                        'in_watchlist' => [
                                                            'type' => 'boolean',
                                                            'example' => true
                                                        ]
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            '401' => [
                                'description' => 'Unauthenticated'
                            ]
                        ]
                    ]
                ],
                '/users' => [
                    'get' => [
                        'summary' => 'Get all API users',
                        'tags' => ['User Management'],
                        'security' => [['bearerAuth' => []]],
                        'parameters' => [
                            [
                                'name' => 'page',
                                'in' => 'query',
                                'description' => 'Page number for pagination',
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ],
                            [
                                'name' => 'per_page',
                                'in' => 'query',
                                'description' => 'Number of items per page',
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 20
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'List of API users'
                            ],
                            '401' => [
                                'description' => 'Unauthenticated'
                            ]
                        ]
                    ]
                ],
                '/users/{id}' => [
                    'get' => [
                        'summary' => 'Get specific API user by ID',
                        'tags' => ['User Management'],
                        'security' => [['bearerAuth' => []]],
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'required' => true,
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'API user details'
                            ],
                            '404' => [
                                'description' => 'API user not found'
                            ],
                            '401' => [
                                'description' => 'Unauthenticated'
                            ]
                        ]
                    ],
                    'put' => [
                        'summary' => 'Update API user',
                        'tags' => ['User Management'],
                        'security' => [['bearerAuth' => []]],
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'required' => true,
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ]
                        ],
                        'requestBody' => [
                            'content' => [
                                'application/json' => [
                                    'schema' => [
                                        'type' => 'object',
                                        'properties' => [
                                            'username' => [
                                                'type' => 'string',
                                                'example' => 'johndoe'
                                            ],
                                            'userimagedp' => [
                                                'type' => 'string',
                                                'format' => 'uri',
                                                'example' => 'https://example.com/image.jpg'
                                            ],
                                            'useremail' => [
                                                'type' => 'string',
                                                'format' => 'email',
                                                'example' => 'user@example.com'
                                            ],
                                            'date_timestample' => [
                                                'type' => 'string',
                                                'format' => 'date-time',
                                                'example' => '2026-01-28T10:00:00Z'
                                            ],
                                            'createdat' => [
                                                'type' => 'string',
                                                'format' => 'date-time',
                                                'example' => '2026-01-28T10:00:00Z'
                                            ]
                                        ]
                                    ]
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'API user updated successfully'
                            ],
                            '404' => [
                                'description' => 'API user not found'
                            ],
                            '401' => [
                                'description' => 'Unauthenticated'
                            ],
                            '422' => [
                                'description' => 'Validation errors'
                            ]
                        ]
                    ],
                    'delete' => [
                        'summary' => 'Delete API user',
                        'tags' => ['User Management'],
                        'security' => [['bearerAuth' => []]],
                        'parameters' => [
                            [
                                'name' => 'id',
                                'in' => 'path',
                                'required' => true,
                                'schema' => [
                                    'type' => 'integer',
                                    'example' => 1
                                ]
                            ]
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'API user deleted successfully'
                            ],
                            '404' => [
                                'description' => 'API user not found'
                            ],
                            '401' => [
                                'description' => 'Unauthenticated'
                            ]
                        ]
                    ]
                ]
            ],
            'components' => [
                'schemas' => [
                    'ApiUser' => [
                        'type' => 'object',
                        'properties' => [
                            'id' => [
                                'type' => 'integer',
                                'example' => 1
                            ],
                            'useremail' => [
                                'type' => 'string',
                                'example' => 'user@example.com'
                            ],
                            'username' => [
                                'type' => 'string',
                                'example' => 'johndoe'
                            ],
                            'userimagedp' => [
                                'type' => 'string',
                                'example' => 'https://example.com/image.jpg'
                            ],
                            'date_timestample' => [
                                'type' => 'string',
                                'example' => '2026-01-28T10:00:00Z'
                            ],
                            'createdat' => [
                                'type' => 'string',
                                'example' => '2026-01-28T10:00:00Z'
                            ],
                            'created_at' => [
                                'type' => 'string',
                                'example' => '2026-01-28T10:00:00Z'
                            ],
                            'updated_at' => [
                                'type' => 'string',
                                'example' => '2026-01-28T10:00:00Z'
                            ]
                        ]
                    ],
                    'Category' => [
                        'type' => 'object',
                        'properties' => [
                            'id' => [
                                'type' => 'integer',
                                'example' => 1
                            ],
                            'name' => [
                                'type' => 'string',
                                'example' => 'Action'
                            ],
                            'description' => [
                                'type' => 'string',
                                'example' => 'Action movies'
                            ],
                            'created_at' => [
                                'type' => 'string',
                                'example' => '2026-01-28T10:00:00Z'
                            ],
                            'updated_at' => [
                                'type' => 'string',
                                'example' => '2026-01-28T10:00:00Z'
                            ]
                        ]
                    ],
                    'Movie' => [
                        'type' => 'object',
                        'properties' => [
                            'id' => [
                                'type' => 'integer',
                                'example' => 1
                            ],
                            'title' => [
                                'type' => 'string',
                                'example' => 'Action Movie'
                            ],
                            'description' => [
                                'type' => 'string',
                                'example' => 'An exciting action movie'
                            ],
                            'release_date' => [
                                'type' => 'string',
                                'example' => '2026-01-28'
                            ],
                            'duration' => [
                                'type' => 'integer',
                                'example' => 120
                            ],
                            'rating' => [
                                'type' => 'number',
                                'example' => 8.5
                            ],
                            'poster_url' => [
                                'type' => 'string',
                                'example' => 'https://example.com/poster.jpg'
                            ],
                            'studio_id' => [
                                'type' => 'integer',
                                'example' => 1
                            ],
                            'category_id' => [
                                'type' => 'integer',
                                'example' => 1
                            ],
                            'created_at' => [
                                'type' => 'string',
                                'example' => '2026-01-28T10:00:00Z'
                            ],
                            'updated_at' => [
                                'type' => 'string',
                                'example' => '2026-01-28T10:00:00Z'
                            ]
                        ]
                    ],
                    'Studio' => [
                        'type' => 'object',
                        'properties' => [
                            'id' => [
                                'type' => 'integer',
                                'example' => 1
                            ],
                            'name' => [
                                'type' => 'string',
                                'example' => 'Action Studios'
                            ],
                            'description' => [
                                'type' => 'string',
                                'example' => 'A studio specializing in action movies'
                            ],
                            'email' => [
                                'type' => 'string',
                                'example' => 'contact@actionstudios.com'
                            ],
                            'phone_number' => [
                                'type' => 'string',
                                'example' => '+1234567890'
                            ],
                            'logo' => [
                                'type' => 'string',
                                'example' => 'studios/logos/logo.jpg'
                            ],
                            'owner_id' => [
                                'type' => 'integer',
                                'example' => 1
                            ],
                            'created_at' => [
                                'type' => 'string',
                                'example' => '2026-01-28T10:00:00Z'
                            ],
                            'updated_at' => [
                                'type' => 'string',
                                'example' => '2026-01-28T10:00:00Z'
                            ]
                        ]
                    ],
                    'WatchlistItem' => [
                        'type' => 'object',
                        'properties' => [
                            'id' => [
                                'type' => 'integer',
                                'example' => 1
                            ],
                            'user_id' => [
                                'type' => 'integer',
                                'example' => 1
                            ],
                            'movie_id' => [
                                'type' => 'integer',
                                'example' => 1
                            ],
                            'created_at' => [
                                'type' => 'string',
                                'example' => '2026-01-28T10:00:00Z'
                            ],
                            'updated_at' => [
                                'type' => 'string',
                                'example' => '2026-01-28T10:00:00Z'
                            ],
                            'movie' => [
                                '$ref' => '#/components/schemas/Movie'
                            ]
                        ]
                    ],
                    'MoviePart' => [
                        'type' => 'object',
                        'properties' => [
                            'id' => [
                                'type' => 'integer',
                                'example' => 1
                            ],
                            'movie_id' => [
                                'type' => 'integer',
                                'example' => 1
                            ],
                            'title' => [
                                'type' => 'string',
                                'example' => 'Episode 1: The Beginning'
                            ],
                            'part_type' => [
                                'type' => 'string',
                                'enum' => ['episode', 'scene', 'segment', 'chapter'],
                                'example' => 'episode'
                            ],
                            'part_number' => [
                                'type' => 'integer',
                                'example' => 1
                            ],
                            'duration' => [
                                'type' => 'string',
                                'example' => '45:30'
                            ],
                            'video_url' => [
                                'type' => 'string',
                                'example' => 'studios/1/movies/1/parts/episode1.mp4'
                            ],
                            'stream_url' => [
                                'type' => 'string',
                                'example' => 'http://localhost/api/stream/part/1/video'
                            ],
                            'created_at' => [
                                'type' => 'string',
                                'example' => '2026-01-28T10:00:00Z'
                            ],
                            'updated_at' => [
                                'type' => 'string',
                                'example' => '2026-01-28T10:00:00Z'
                            ]
                        ]
                    ],
                    'Pagination' => [
                        'type' => 'object',
                        'properties' => [
                            'current_page' => [
                                'type' => 'integer',
                                'example' => 1
                            ],
                            'last_page' => [
                                'type' => 'integer',
                                'example' => 5
                            ],
                            'per_page' => [
                                'type' => 'integer',
                                'example' => 20
                            ],
                            'total' => [
                                'type' => 'integer',
                                'example' => 50
                            ]
                        ]
                    ]
                ],
                'securitySchemes' => [
                    'bearerAuth' => [
                        'type' => 'http',
                        'scheme' => 'bearer',
                        'bearerFormat' => 'Sanctum'
                    ]
                ]
            ],
            'tags' => [
                [
                    'name' => 'Authentication',
                    'description' => 'Authentication endpoints'
                ],
                [
                    'name' => 'User Management',
                    'description' => 'User management endpoints'
                ],
                [
                    'name' => 'Categories',
                    'description' => 'Category and movie listing endpoints'
                ],
                [
                    'name' => 'Studios',
                    'description' => 'Studio and movie listing endpoints'
                ],
                [
                    'name' => 'Movies',
                    'description' => 'Movie listing and streaming endpoints'
                ],
                [
                    'name' => 'Streaming',
                    'description' => 'Real video streaming endpoints'
                ],
                [
                    'name' => 'Watchlist',
                    'description' => 'User watchlist management endpoints'
                ]
            ]
        ]);
    }
}
