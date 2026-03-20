<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenRouterService
{
      protected string $apiKey;
      protected string $model;
      protected string $url;

      public function __construct()
      {
            $this->apiKey = config('services.openrouter.key');
            $this->model = config('services.openrouter.model');
            $this->url = config('services.openrouter.url');
      }

      public function getChatResponse(array $messages)
      {
            try {
                  $response = Http::withHeaders([
                        'Authorization' => 'Bearer ' . $this->apiKey,
                        'Content-Type' => 'application/json',
                        'HTTP-Referer' => config('app.url'),
                        'X-Title' => config('app.name'),
                  ])->post($this->url, [
                        'model' => $this->model,
                        'messages' => $messages,
                  ]);

                  if ($response->successful()) {
                        return $response->json('choices.0.message.content');
                  }

                  Log::error('OpenRouter API error: ' . $response->body());
                  return 'Sorry, I am unable to process your request at the moment.';

            }
            catch (\Exception $e) {
                  Log::error('OpenRouter Exception: ' . $e->getMessage());
                  return 'An unexpected error occurred.';
            }
      }
}
