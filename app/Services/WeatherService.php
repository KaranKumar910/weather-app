<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class WeatherService
{
    protected $client;
    protected $apiKey;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => 'https://api.openweathermap.org/data/2.5/',
        ]);
        // Get the API key from the config file we set up
        $this->apiKey = config('services.openweathermap.key');
    }

    public function getWeatherData(string $city)
    {
        if (!$this->apiKey) {
            Log::error('OpenWeather API key is not set.');
            return null;
        }

        try {
            $response = $this->client->get('weather', [
                'query' => [
                    'q' => $city,
                    'appid' => $this->apiKey,
                    'units' => 'metric' // To get temperature in Celsius
                ]
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Failed to fetch weather data: ' . $e->getMessage());
            return null;
        }
    }
}