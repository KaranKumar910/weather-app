<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\WeatherService; // <-- 1. Import the service
use App\Models\WeatherData;       // <-- 2. Import the model

class FetchWeatherData extends Command
{
    /**
     * The name and signature of the console command.
     * We add {city} so we can tell the command which city to fetch.
     *
     * @var string
     */
    protected $signature = 'weather:fetch {city}'; // <-- 3. Correct the signature

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetches and stores weather data for a given city';

    /**
     * Execute the console command.
     */
    public function handle(WeatherService $weatherService) // <-- 4. Inject our service
    {
        // 5. All the logic to fetch and save data goes here
        $city = $this->argument('city');
        $this->info("Fetching weather data for {$city}...");

        $data = $weatherService->getWeatherData($city);

        if (!$data || (isset($data['cod']) && $data['cod'] != 200)) {
            $this->error('Failed to retrieve data. Please check the city name and your API key.');
            return 1; // Return an error code
        }

        // Save the data to the database
        WeatherData::create([
            'city' => $data['name'],
            'temperature' => $data['main']['temp'],
            'humidity' => $data['main']['humidity'],
            'weather_conditions' => $data['weather'][0]['description'],
        ]);

        $this->info("Weather data for {$city} has been saved successfully!");
        return 0; // Return a success code
    }
}