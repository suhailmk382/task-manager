<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    /**
     * Analyzes task using Gemini 2.5 Flash.
     */
    public function analyzeTask(string $title, string $description, array $context = []): array
    {
        $apiKey = config('services.gemini.key');

        if (!$apiKey) {
            return $this->getFallbackAnalysis($title, $description);
        }

        // Format additional context into a list
        $contextString = collect($context)
            ->filter()
            ->map(fn($val, $key) => "- " . ucfirst(str_replace('_', ' ', $key)) . ": " . ($val instanceof \BackedEnum ? $val->value : (string)$val))
            ->implode("\n");

        try {
            // Updated to the exact model name from your list: gemini-2.5-flash
            $response = Http::post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}", [
                'system_instruction' => [
                    'parts' => [
                        ['text' => "You are an elite Project Management AI. Analyze the task based on the Eisenhower Matrix. Return a JSON object with 'ai_summary' (max 120 chars) and 'ai_priority' (low, medium, or high)."]
                    ]
                ],
                'contents' => [
                    ['parts' => [
                        ['text' => "Analyze this task:\nTITLE: {$title}\nDESCRIPTION: {$description}\nCONTEXT:\n{$contextString}"]
                    ]]
                ],
                'generationConfig' => [
                    'response_mime_type' => 'application/json',
                    'response_schema' => [
                        'type' => 'object',
                        'properties' => [
                            'ai_summary' => ['type' => 'string'],
                            'ai_priority' => [
                                'type' => 'string', 
                                'enum' => ['low', 'medium', 'high']
                            ],
                        ],
                        'required' => ['ai_summary', 'ai_priority'],
                    ]
                ]
            ]);

            if ($response->successful()) {
                // Extract the text part which contains the JSON string
                $resultText = $response->json('candidates.0.content.parts.0.text');
                $data = json_decode($resultText, true);

                if ($data) {
                    return [
                        'ai_summary'  => (string) $data['ai_summary'],
                        'ai_priority' => strtolower((string) $data['ai_priority']),
                    ];
                }
            } else {
                Log::error("Gemini 2.5 API Fail: " . $response->body());
            }
        } catch (\Exception $e) {
            Log::error("Gemini AI Exception: " . $e->getMessage());
        }

        return $this->getFallbackAnalysis($title, $description);
    }

    /**
     * Fallback logic if the AI is unavailable or fails.
     */
    protected function getFallbackAnalysis(string $title, string $description): array
    {
        $isUrgent = preg_match('/urgent|asap|priority|blocker/i', $title . $description);
        
        return [
            'ai_summary'  => "Summary unavailable. Task: " . substr($title, 0, 50),
            'ai_priority' => $isUrgent ? 'high' : 'medium',
        ];
    }
}