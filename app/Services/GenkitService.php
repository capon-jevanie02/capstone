<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class GenkitService
{
    protected Client $client;
    protected string $apiKey;
    protected string $endpoint;

    public function __construct()
    {
        // Get values from config/services.php or .env
        $this->apiKey = config('services.genkit.key', env('AIzaSyBmZajGfD8ks4zvqInaakVbEVF21vy8rkc', ''));
        $this->endpoint = config('services.genkit.endpoint', env('GENKIT_API_ENDPOINT', 'http://localhost:4000'));

        // Initialize Guzzle client
        $this->client = new Client([
            'base_uri' => rtrim($this->endpoint, '/'),
            'timeout' => 10,
        ]);
    }

    /**
     * Analyze an image via Genkit API and return facial landmarks/metadata.
     */
    public function analyzeImage(string $imageUrl): array
    {
        try {
            $response = $this->client->post('/vision/analyze', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Accept' => 'application/json',
                ],
                'json' => [
                    'image_url' => $imageUrl,
                ],
            ]);

            return json_decode((string) $response->getBody(), true) ?? [];
        } catch (RequestException $e) {
            // Log the error for debugging
            \Log::error('Genkit analyzeImage failed: '.$e->getMessage());
            return [];
        }
    }

    /**
     * Generate makeup recommendations based on faceMeta, style, and facial region.
     */
    public function generateRecommendations(array $faceMeta, string $preferredStyle, string $region): array
    {
        $prompt = "Given face meta: " . json_encode($faceMeta) . 
                  " and preferred style $preferredStyle, produce 5 distinct $region looks in JSON with name, palette (hex array), description, steps.";

        try {
            $response = $this->client->post('/text/generate', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Accept' => 'application/json',
                ],
                'json' => [
                    'prompt' => $prompt,
                    'max_tokens' => 800,
                ],
            ]);

            $body = json_decode((string)$response->getBody(), true) ?? [];
            $text = $body['choices'][0]['text'] ?? $body['output'] ?? null;

            if (!$text) return [];

            $json = json_decode($text, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                preg_match('/\{.*\}/s', $text, $matches);
                $json = $matches[0] ? json_decode($matches[0], true) : [];
            }

            return is_array($json) ? $json : [];
        } catch (RequestException $e) {
            \Log::error('Genkit generateRecommendations failed: '.$e->getMessage());
            return [];
        }
    }
}
