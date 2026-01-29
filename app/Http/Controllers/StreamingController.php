<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\MoviePart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * @OA\Info(
 *     title="Video Streaming API Documentation",
 *     version="1.0.0",
 *     description="Real video streaming endpoints for movie management system",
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
class StreamingController extends Controller
{
    /**
     * @OA\Get(
     *     path="/stream/{movieId}/video",
     *     summary="Stream video file directly",
     *     tags={"Streaming"},
     *     @OA\Parameter(
     *         name="movieId",
     *         in="path",
     *         description="Movie ID",
     *         required=true,
     *         schema=@OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="Range",
     *         in="header",
     *         description="HTTP Range header for partial content (video seeking)",
     *         required=false,
     *         schema=@OA\Schema(type="string", example="bytes=0-1023")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Video file streamed with proper headers",
     *         @OA\Header(
     *             header="Content-Type",
     *             description="MIME type of video file",
     *             schema=@OA\Schema(type="string", example="video/mp4")
     *         ),
     *         @OA\Header(
     *             header="Content-Length",
     *             description="Size of video file in bytes",
     *             schema=@OA\Schema(type="integer", example=1073741824)
     *         ),
     *         @OA\Header(
     *             header="Accept-Ranges",
     *             description="Indicates server accepts range requests",
     *             schema=@OA\Schema(type="string", example="bytes")
     *         ),
     *         @OA\Header(
     *             header="Content-Disposition",
     *             description="How content should be displayed",
     *             schema=@OA\Schema(type="string", example="inline; filename=video.mp4")
     *         )
     *     ),
     *     @OA\Response(
     *         response=206,
     *         description="Partial content (range request) for video seeking",
     *         @OA\Header(
     *             header="Content-Range",
     *             description="Range of bytes being served",
     *             schema=@OA\Schema(type="string", example="bytes 0-1023/1073741824")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Movie or video file not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Video file not found")
     *         )
     *     )
     * )
     */
    /**
     * Stream video file with proper headers for range requests
     */
    public function streamVideo($movieId, Request $request)
    {
        $movie = Movie::findOrFail($movieId);
        
        if (!$movie->video_url) {
            return response()->json([
                'success' => false,
                'message' => 'Video file not found'
            ], 404);
        }

        $videoPath = $movie->video_url;
        
        // Check if file exists in storage
        if (!Storage::disk('public')->exists($videoPath)) {
            return response()->json([
                'success' => false,
                'message' => 'Video file not found in storage'
            ], 404);
        }

        $fullPath = storage_path('app/public/' . $videoPath);
        $fileName = basename($fullPath);
        $mimeType = $this->getMimeType($fullPath);

        // Use Laravel's built-in file response which handles range requests
        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
            'Accept-Ranges' => 'bytes',
        ]);
    }

    /**
     * Handle HTTP range requests for video streaming
     */
    private function handleRangeRequest($filePath, $fileSize, $mimeType, $range)
    {
        list($start, $end) = $this->parseRange($range, $fileSize);
        
        $length = $end - $start + 1;
        $fp = fopen($filePath, 'rb');
        
        fseek($fp, $start);
        
        return response()
            ->header('Content-Type', $mimeType)
            ->header('Content-Length', $length)
            ->header('Accept-Ranges', 'bytes')
            ->header('Content-Range', "bytes $start-$end/$fileSize")
            ->header('Content-Disposition', 'inline')
            ->setStatusCode(206) // Partial Content
            ->setContent($this->streamPartialFile($fp, $length));
    }

    /**
     * Stream partial file content
     */
    private function streamPartialFile($fp, $length)
    {
        $bufferSize = 8192;
        $bytesSent = 0;
        $content = '';
        
        while (!feof($fp) && $bytesSent < $length) {
            $chunk = min($bufferSize, $length - $bytesSent);
            $content .= fread($fp, $chunk);
            $bytesSent += $chunk;
        }
        
        fclose($fp);
        return $content;
    }

    /**
     * Parse HTTP Range header
     */
    private function parseRange($range, $fileSize)
    {
        if (preg_match('/bytes=(\d+)-(\d*)/', $range, $matches)) {
            $start = intval($matches[1]);
            $end = isset($matches[2]) && !empty($matches[2]) ? intval($matches[2]) : $fileSize - 1;
        } else {
            $start = 0;
            $end = $fileSize - 1;
        }
        
        return [$start, $end];
    }

    /**
     * Get MIME type of video file
     */
    private function getMimeType($filePath)
    {
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        
        $mimeTypes = [
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            'ogg' => 'video/ogg',
            'avi' => 'video/x-msvideo',
            'mov' => 'video/quicktime',
            'wmv' => 'video/x-ms-wmv',
            'flv' => 'video/x-flv',
            'm4v' => 'video/x-m4v',
        ];
        
        return $mimeTypes[$extension] ?? 'application/octet-stream';
    }

    /**
     * @OA\Get(
     *     path="/stream/{movieId}/hls",
     *     summary="Generate HLS playlist for adaptive streaming",
     *     tags={"Streaming"},
     *     @OA\Parameter(
     *         name="movieId",
     *         in="path",
     *         description="Movie ID",
     *         required=true,
     *         schema=@OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="HLS playlist file for video streaming",
     *         @OA\Header(
     *             header="Content-Type",
     *             description="MIME type for HLS playlist",
     *             schema=@OA\Schema(type="string", example="application/vnd.apple.mpegurl")
     *         ),
     *         @OA\MediaType(
     *             mediaType="application/vnd.apple.mpegurl",
     *             @OA\Schema(
     *                 type="string",
     *                 example="#EXTM3U\n#EXT-X-VERSION:3\n#EXT-X-TARGETDURATION:10\n#EXT-X-MEDIA-SEQUENCE:0\n#EXTINF:10.0,\nhttp://127.0.0.1:8000/api/stream/1/video\n#EXT-X-ENDLIST"
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Movie or video file not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Video file not found")
     *         )
     *     )
     * )
     */
    /**
     * Generate HLS playlist (basic implementation)
     */
    public function generateHLS($movieId)
    {
        $movie = Movie::findOrFail($movieId);
        
        if (!$movie->video_url) {
            return response()->json([
                'success' => false,
                'message' => 'Video file not found'
            ], 404);
        }

        $videoUrl = url("/api/stream/{$movieId}/video");
        
        // Basic HLS playlist
        $playlist = "#EXTM3U\n";
        $playlist .= "#EXT-X-VERSION:3\n";
        $playlist .= "#EXT-X-TARGETDURATION:10\n";
        $playlist .= "#EXT-X-MEDIA-SEQUENCE:0\n";
        $playlist .= "#EXTINF:10.0,\n";
        $playlist .= "{$videoUrl}\n";
        $playlist .= "#EXT-X-ENDLIST\n";

        return response($playlist)
            ->header('Content-Type', 'application/vnd.apple.mpegurl');
    }

    /**
     * @OA\Get(
     *     path="/stream/part/{partId}/video",
     *     summary="Stream movie part/episode video",
     *     tags={"Streaming"},
     *     @OA\Parameter(
     *         name="partId",
     *         in="path",
     *         description="Movie Part ID",
     *         required=true,
     *         schema=@OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Video stream for movie part",
     *         @OA\Header(
     *             header="Content-Type",
     *             description="Video MIME type",
     *             schema=@OA\Schema(type="string", example="video/mp4")
     *         ),
     *         @OA\Header(
     *             header="Content-Length",
     *             description="File size in bytes",
     *             schema=@OA\Schema(type="integer", example=1073741824)
     *         ),
     *         @OA\Header(
     *             header="Accept-Ranges",
     *             description="Range request support",
     *             schema=@OA\Schema(type="string", example="bytes")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Movie part not found"
     *     )
     * )
     */
    public function streamPartVideo($partId, Request $request)
    {
        $part = MoviePart::findOrFail($partId);
        
        if (!$part->video_url) {
            return response()->json([
                'success' => false,
                'message' => 'Video file not found for this part'
            ], 404);
        }

        $videoPath = $part->video_url;
        
        // Check if file exists in storage
        if (!Storage::disk('public')->exists($videoPath)) {
            return response()->json([
                'success' => false,
                'message' => 'Video file not found in storage'
            ], 404);
        }

        $fullPath = storage_path('app/public/' . $videoPath);
        $fileName = basename($fullPath);
        $mimeType = $this->getMimeType($fullPath);

        // Use Laravel's built-in file response which handles range requests
        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
            'Accept-Ranges' => 'bytes',
        ]);
    }

    /**
     * @OA\Get(
     *     path="/trailer/{movieId}/stream",
     *     summary="Stream movie trailer video",
     *     tags={"Streaming"},
     *     @OA\Parameter(
     *         name="movieId",
     *         in="path",
     *         description="Movie ID",
     *         required=true,
     *         schema=@OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Trailer video stream",
     *         @OA\Header(
     *             header="Content-Type",
     *             description="Video MIME type",
     *             schema=@OA\Schema(type="string", example="video/mp4")
     *         ),
     *         @OA\Header(
     *             header="Content-Length",
     *             description="File size in bytes",
     *             schema=@OA\Schema(type="integer", example=52428800)
     *         ),
     *         @OA\Header(
     *             header="Accept-Ranges",
     *             description="Range request support",
     *             schema=@OA\Schema(type="string", example="bytes")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Trailer not found"
     *     )
     * )
     */
    public function streamTrailer($movieId, Request $request)
    {
        $movie = Movie::findOrFail($movieId);
        
        if (!$movie->trailer_url) {
            return response()->json([
                'success' => false,
                'message' => 'Trailer not found for this movie'
            ], 404);
        }

        $trailerPath = $movie->trailer_url;
        
        // Check if file exists in storage
        if (!Storage::disk('public')->exists($trailerPath)) {
            return response()->json([
                'success' => false,
                'message' => 'Trailer file not found in storage'
            ], 404);
        }

        $fullPath = storage_path('app/public/' . $trailerPath);
        $fileName = basename($fullPath);
        $mimeType = $this->getMimeType($fullPath);

        // Use Laravel's built-in file response which handles range requests
        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
            'Accept-Ranges' => 'bytes',
        ]);
    }
}
