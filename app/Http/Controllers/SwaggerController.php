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
                ]
            ]
        ]);
    }
}
