<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class HotelsService
{
    public function checkHotel($key, $name)
    {
        try {
            $url = 'https://api.makcorps.com/mapping'
                 . '?api_key=' . urlencode($key)
                 . '&name=' . urlencode($name);

            $response = Http::timeout(30)
                ->retry(3, 100)
                ->get($url);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Hotel API request failed', [
                'status' => $response->status(),
            ]);

            return [
                'error' => true,
                'message' => 'API request failed',
                'status' => $response->status(),
                'body' => $response->json() ?? $response->body(),
            ];

        } catch (\Exception $e) {
            Log::error('Hotel API exception');
            
            return [
                'error' => true,
                'message' => 'Service unavailable',
            ];
        }
    }
}
