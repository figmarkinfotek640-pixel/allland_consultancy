<?php

namespace App\Services;

use App\Models\Review;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GooglePlacesService
{
    /**
     * Fetch reviews from Google Places API and store in database.
     *
     * @return array{success: bool, count: int, message: string}
     */
    public function sync(): array
    {
        $apiKey = config('services.google.places_api_key');
        $placeId = config('services.google.place_id');

        if (empty($apiKey) || empty($placeId)) {
            return [
                'success' => false,
                'count' => 0,
                'message' => 'Google Places API Key or Place ID is not configured. Please add GOOGLE_PLACES_API_KEY and GOOGLE_PLACE_ID to your .env file.',
            ];
        }

        try {
            $response = Http::timeout(15)->get('https://maps.googleapis.com/maps/api/place/details/json', [
                'place_id' => $placeId,
                'fields' => 'name,rating,reviews,user_ratings_total',
                'key' => $apiKey,
            ]);

            if ($response->failed()) {
                Log::error('Google Places API HTTP Request Failed', ['status' => $response->status(), 'body' => $response->body()]);
                return [
                    'success' => false,
                    'count' => 0,
                    'message' => 'Failed to connect to Google Places API (HTTP Status: ' . $response->status() . ').',
                ];
            }

            $data = $response->json();

            if (($data['status'] ?? '') !== 'OK') {
                $errorMsg = $data['error_message'] ?? ($data['status'] ?? 'Unknown Error');
                Log::warning('Google Places API Response Error', ['status' => $data['status'] ?? '', 'msg' => $errorMsg]);
                return [
                    'success' => false,
                    'count' => 0,
                    'message' => 'Google API returned: ' . $errorMsg,
                ];
            }

            $reviews = $data['result']['reviews'] ?? [];
            if (empty($reviews)) {
                return [
                    'success' => true,
                    'count' => 0,
                    'message' => 'Connected to Google Places successfully, but no reviews were returned for this Place ID.',
                ];
            }

            $syncedCount = 0;
            foreach ($reviews as $item) {
                $authorName = trim($item['author_name'] ?? '');
                $reviewText = trim($item['text'] ?? '');
                $rating = (int) ($item['rating'] ?? 5);

                if (empty($authorName) || empty($reviewText)) {
                    continue;
                }

                // Check or update existing review by author name & rating
                Review::updateOrCreate(
                    [
                        'author_name' => $authorName,
                    ],
                    [
                        'rating' => $rating,
                        'review_text' => $reviewText,
                        'author_avatar' => $item['profile_photo_url'] ?? null,
                        'badge' => 'Google Verified Review',
                        'location_tag' => 'Verified Candidate Feedback',
                        'review_date' => $item['relative_time_description'] ?? 'Verified Google Review',
                        'google_review_url' => $item['author_url'] ?? 'https://maps.google.com/?q=All+Land+Consultancy+Aluva',
                        'is_active' => true,
                    ]
                );

                $syncedCount++;
            }

            return [
                'success' => true,
                'count' => $syncedCount,
                'message' => "Successfully synchronized {$syncedCount} review(s) from Google Places!",
            ];
        } catch (\Throwable $e) {
            Log::error('Google Places API Sync Exception: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return [
                'success' => false,
                'count' => 0,
                'message' => 'An error occurred while syncing reviews: ' . $e->getMessage(),
            ];
        }
    }
}
