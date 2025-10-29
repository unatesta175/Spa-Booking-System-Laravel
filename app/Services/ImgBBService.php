<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\UploadedFile;

class ImgBBService
{
    protected $apiKey;
    protected $apiUrl;
    protected $expiration;

    public function __construct()
    {
        $this->apiKey = config('services.imgbb.api_key');
        $this->apiUrl = config('services.imgbb.api_url');
        $this->expiration = config('services.imgbb.expiration');
    }

    /**
     * Upload an image to ImgBB
     *
     * @param UploadedFile|string $image - File object or base64 string
     * @param string|null $name - Optional name for the image
     * @return array|null
     */
    public function upload($image, $name = null)
    {
        try {
            // Convert image to base64 if it's a file
            if ($image instanceof UploadedFile) {
                $imageData = base64_encode(file_get_contents($image->getRealPath()));
                $name = $name ?? $image->getClientOriginalName();
            } else {
                $imageData = $image;
            }

            $params = [
                'key' => $this->apiKey,
                'image' => $imageData,
            ];

            if ($name) {
                $params['name'] = $name;
            }

            if ($this->expiration) {
                $params['expiration'] = $this->expiration;
            }

            $response = Http::asForm()->post($this->apiUrl, $params);

            if ($response->successful()) {
                $result = $response->json();

                if (isset($result['success']) && $result['success']) {
                    Log::info('Image uploaded to ImgBB successfully', [
                        'image_id' => $result['data']['id'],
                        'url' => $result['data']['url']
                    ]);

                    return [
                        'success' => true,
                        'data' => [
                            'id' => $result['data']['id'],
                            'title' => $result['data']['title'],
                            'url' => $result['data']['url'],
                            'display_url' => $result['data']['display_url'],
                            'delete_url' => $result['data']['delete_url'] ?? null,
                            'thumb_url' => $result['data']['thumb']['url'] ?? null,
                            'medium_url' => $result['data']['medium']['url'] ?? null,
                        ]
                    ];
                }
            }

            Log::error('ImgBB upload failed', ['response' => $response->body()]);
            return [
                'success' => false,
                'message' => 'Failed to upload image to ImgBB'
            ];

        } catch (\Exception $e) {
            Log::error('ImgBB upload error', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Upload multiple images
     *
     * @param array $images
     * @return array
     */
    public function uploadMultiple(array $images)
    {
        $results = [];

        foreach ($images as $key => $image) {
            $results[$key] = $this->upload($image, "image_$key");
        }

        return $results;
    }

    /**
     * Check if ImgBB is configured
     *
     * @return bool
     */
    public function isConfigured()
    {
        return !empty($this->apiKey);
    }
}




