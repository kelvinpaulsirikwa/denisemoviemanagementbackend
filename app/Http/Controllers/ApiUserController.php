<?php

namespace App\Http\Controllers;

use App\Models\ApiUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use OpenApi\Annotations as OA;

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
class ApiUserController extends Controller
{
    /**
     * @OA\Post(
     *     path="/login",
     *     summary="Login or Register API User",
     *     tags={"Authentication"},
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(property="useremail", type="string", format="email", example="user@example.com"),
     *                 @OA\Property(property="username", type="string", example="johndoe"),
     *                 @OA\Property(property="userimagedp", type="string", format="uri", example="https://example.com/image.jpg"),
     *                 @OA\Property(property="date_timestample", type="string", format="date-time", example="2026-01-28T10:00:00Z"),
     *                 @OA\Property(property="createdat", type="string", format="date-time", example="2026-01-28T10:00:00Z")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful login/registration",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="API user created and logged in successfully"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(
     *                     property="user",
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="useremail", type="string", example="user@example.com"),
     *                     @OA\Property(property="username", type="string", example="johndoe"),
     *                     @OA\Property(property="userimagedp", type="string", example="https://example.com/image.jpg"),
     *                     @OA\Property(property="date_timestample", type="string", example="2026-01-28T10:00:00Z"),
     *                     @OA\Property(property="createdat", type="string", example="2026-01-28T10:00:00Z"),
     *                     @OA\Property(property="created_at", type="string", example="2026-01-28T10:00:00Z"),
     *                     @OA\Property(property="updated_at", type="string", example="2026-01-28T10:00:00Z")
     *                 ),
     *                 @OA\Property(property="token", type="string", example="1|abc123..."),
     *                 @OA\Property(property="token_type", type="string", example="Bearer")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation errors",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Validation errors"),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object"
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server error",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Login failed"),
     *             @OA\Property(property="error", type="string", example="Error message")
     *         )
     *     )
     * )
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'useremail' => 'required|email',
            'username' => 'required|string|max:255',
            'userimagedp' => 'nullable|string|url',
            'date_timestample' => 'nullable|date',
            'createdat' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = ApiUser::where('useremail', $request->useremail)->first();

            if ($user) {
                // Update existing user
                $user->update([
                    'username' => $request->username,
                    'userimagedp' => $request->userimagedp ?? $user->userimagedp,
                    'date_timestample' => $request->date_timestample ?? $user->date_timestample,
                    'updated_at' => now(),
                ]);
                
                $message = 'API user updated and logged in successfully';
            } else {
                // Create new user
                $user = ApiUser::create([
                    'useremail' => $request->useremail,
                    'username' => $request->username,
                    'userimagedp' => $request->userimagedp,
                    'date_timestample' => $request->date_timestample,
                    'createdat' => $request->createdat ?? now(),
                ]);
                
                $message = 'API user created and logged in successfully';
            }

            // Create token
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'useremail' => $user->useremail,
                        'username' => $user->username,
                        'userimagedp' => $user->userimagedp,
                        'date_timestample' => $user->date_timestample,
                        'createdat' => $user->createdat,
                        'created_at' => $user->created_at,
                        'updated_at' => $user->updated_at,
                    ],
                    'token' => $token,
                    'token_type' => 'Bearer',
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Login failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/user",
     *     summary="Get authenticated user details",
     *     tags={"Authentication"},
     *     security={{"bearerAuth": {}}},
     *     @OA\Response(
     *         response=200,
     *         description="User details retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(
     *                     property="user",
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="useremail", type="string", example="user@example.com"),
     *                     @OA\Property(property="username", type="string", example="johndoe"),
     *                     @OA\Property(property="userimagedp", type="string", example="https://example.com/image.jpg"),
     *                     @OA\Property(property="date_timestample", type="string", example="2026-01-28T10:00:00Z"),
     *                     @OA\Property(property="createdat", type="string", example="2026-01-28T10:00:00Z"),
     *                     @OA\Property(property="created_at", type="string", example="2026-01-28T10:00:00Z"),
     *                     @OA\Property(property="updated_at", type="string", example="2026-01-28T10:00:00Z")
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated"
     *     )
     *     )
     */
    public function user(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $request->user()->id,
                    'useremail' => $request->user()->useremail,
                    'username' => $request->user()->username,
                    'userimagedp' => $request->user()->userimagedp,
                    'date_timestample' => $request->user()->date_timestample,
                    'createdat' => $request->user()->createdat,
                    'created_at' => $request->user()->created_at,
                    'updated_at' => $request->user()->updated_at,
                ]
            ]
        ]);
    }

    /**
     * @OA\Post(
     *     path="/logout",
     *     summary="Logout from current device",
     *     tags={"Authentication"},
     *     security={{"bearerAuth": {}}},
     *     @OA\Response(
     *         response=200,
     *         description="Logged out successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Logged out successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated"
     *     )
     *     )
     */
    public function logout(Request $request)
    {
        try {
            // Revoke the token that was used to authenticate the current request
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Logged out successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Logout failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/logout-all",
     *     summary="Logout from all devices",
     *     tags={"Authentication"},
     *     security={{"bearerAuth": {}}},
     *     @OA\Response(
     *         response=200,
     *         description="Logged out from all devices successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Logged out from all devices successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated"
     *     )
     *     )
     */
    public function logoutAll(Request $request)
    {
        try {
            // Revoke all tokens for the user
            $request->user()->tokens()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Logged out from all devices successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Logout from all devices failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/users",
     *     summary="Get all API users",
     *     tags={"User Management"},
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
     *     @OA\Response(
     *         response=200,
     *         description="List of API users",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="users",
     *                 type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="useremail", type="string", example="user@example.com"),
     *                     @OA\Property(property="username", type="string", example="johndoe"),
     *                     @OA\Property(property="userimagedp", type="string", example="https://example.com/image.jpg"),
     *                     @OA\Property(property="date_timestample", type="string", example="2026-01-28T10:00:00Z"),
     *                     @OA\Property(property="createdat", type="string", example="2026-01-28T10:00:00Z"),
     *                     @OA\Property(property="created_at", type="string", example="2026-01-28T10:00:00Z"),
     *                     @OA\Property(property="updated_at", type="string", example="2026-01-28T10:00:00Z")
     *                 )
     *             ),
     *             @OA\Property(
     *                 property="pagination",
     *                 type="object",
     *                 @OA\Property(property="current_page", type="integer", example=1),
     *                 @OA\Property(property="last_page", type="integer", example=5),
     *                 @OA\Property(property="per_page", type="integer", example=20),
     *                 @OA\Property(property="total", type="integer", example=50)
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated"
     *     )
     *     )
     */
    public function index(Request $request)
    {
        $users = ApiUser::select('id', 'useremail', 'username', 'userimagedp', 'date_timestample', 'createdat', 'created_at', 'updated_at')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => [
                'users' => $users->items(),
                'pagination' => [
                    'current_page' => $users->currentPage(),
                    'last_page' => $users->lastPage(),
                    'per_page' => $users->perPage(),
                    'total' => $users->total(),
                ]
            ]
        ]);
    }

    /**
     * @OA\Get(
     *     path="/users/{id}",
     *     summary="Get specific API user by ID",
     *     tags={"User Management"},
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="User ID",
     *         required=true,
     *         schema=@OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="API user details",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="user",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="useremail", type="string", example="user@example.com"),
     *                 @OA\Property(property="username", type="string", example="johndoe"),
     *                 @OA\Property(property="userimagedp", type="string", example="https://example.com/image.jpg"),
     *                 @OA\Property(property="date_timestample", type="string", example="2026-01-28T10:00:00Z"),
     *                 @OA\Property(property="createdat", type="string", example="2026-01-28T10:00:00Z"),
     *                 @OA\Property(property="created_at", type="string", example="2026-01-28T10:00:00Z"),
     *                 @OA\Property(property="updated_at", type="string", example="2026-01-28T10:00:00Z")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="API user not found"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated"
     *     )
     *     )
     */
    public function show($id)
    {
        $user = ApiUser::select('id', 'useremail', 'username', 'userimagedp', 'date_timestample', 'createdat', 'created_at', 'updated_at')
            ->find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'API user not found.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user
            ]
        ]);
    }

    /**
     * @OA\Put(
     *     path="/users/{id}",
     *     summary="Update API user",
     *     tags={"User Management"},
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="User ID",
     *         required=true,
     *         schema=@OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(property="username", type="string", example="johndoe"),
     *                 @OA\Property(property="userimagedp", type="string", format="uri", example="https://example.com/image.jpg"),
     *                 @OA\Property(property="useremail", type="string", format="email", example="user@example.com"),
     *                 @OA\Property(property="date_timestample", type="string", format="date-time", example="2026-01-28T10:00:00Z"),
     *                 @OA\Property(property="createdat", type="string", format="date-time", example="2026-01-28T10:00:00Z")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="API user updated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="API user updated successfully"),
     *             @OA\Property(
     *                 property="user",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="useremail", type="string", example="user@example.com"),
     *                 @OA\Property(property="username", type="string", example="johndoe"),
     *                 @OA\Property(property="userimagedp", type="string", example="https://example.com/image.jpg"),
     *                 @OA\Property(property="date_timestample", type="string", example="2026-01-28T10:00:00Z"),
     *                 @OA\Property(property="createdat", type="string", example="2026-01-28T10:00:00Z"),
     *                 @OA\Property(property="created_at", type="string", example="2026-01-28T10:00:00Z"),
     *                 @OA\Property(property="updated_at", type="string", example="2026-01-28T10:00:00Z")
     *                 )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="API user not found"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation errors",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Validation errors"),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object"
     *             )
     *         )
     *     )
     *     )
     *     )
     */
    public function update(Request $request, $id)
    {
        $user = ApiUser::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'API user not found.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'username' => 'sometimes|required|string|max:255',
            'userimagedp' => 'sometimes|nullable|string|url',
            'useremail' => 'sometimes|required|email|unique:apiusers,useremail,' . $id,
            'date_timestample' => 'sometimes|nullable|date',
            'createdat' => 'sometimes|nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $updateData = $request->only(['username', 'userimagedp', 'useremail', 'date_timestample', 'createdat']);
            $updateData['updated_at'] = now();

            $user->update($updateData);

            return response()->json([
                'success' => true,
                'message' => 'API user updated successfully',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'useremail' => $user->useremail,
                        'username' => $user->username,
                        'userimagedp' => $user->userimagedp,
                        'date_timestample' => $user->date_timestample,
                        'createdat' => $user->createdat,
                        'created_at' => $user->created_at,
                        'updated_at' => $user->updated_at,
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Update failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Delete(
     *     path="/users/{id}",
     *     summary="Delete API user",
     *     tags={"User Management"},
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="User ID",
     *         required=true,
     *         schema=@OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="API user deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="API user deleted successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="API user not found"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated"
     *     )
     *     )
     */
    public function destroy($id)
    {
        $user = ApiUser::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'API user not found.'
            ], 404);
        }

        try {
            // Revoke all tokens for the user
            $user->tokens()->delete();
            
            // Delete the user
            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'API user deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Delete failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
