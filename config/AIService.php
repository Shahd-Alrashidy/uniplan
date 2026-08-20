<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * AIService
 * ------------------------------------------------------------
 * The one place in the whole app that talks to the Generative AI
 * API - matches the spec's suggested structure
 * (app/Services/AIService.php) and its AI Flow diagram:
 *
 *   Student -> Frontend -> Laravel Controller -> AI Service
 *   -> Generative AI API -> Validated Response -> MySQL -> Frontend
 *
 * Uses Google's Gemini API (generativelanguage.googleapis.com),
 * which offers a genuinely free tier with no credit card required -
 * good fit for a student project.
 * ------------------------------------------------------------
 */
class AIService
{
    // Nullable, not just string - because if GEMINI_API_KEY is missing
    // from .env, config() returns null, and every Notes page would
    // otherwise crash immediately (AIService gets built for every
    // NoteController action, not just summarize()). The actual
    // "key is missing" error only gets thrown later, inside
    // summarize() itself, when it's actually needed.
    private ?string $apiKey;
    private string $model;

    public function __construct()
    {
        // Read from config/services.php, which itself reads from
        // .env - the API key NEVER appears directly in code, only
        // in .env (which is gitignored), exactly as the spec's
        // Security & Validation section requires.
        $this->apiKey = config('services.gemini.key');
        $this->model  = config('services.gemini.model', 'gemini-2.0-flash');
    }

    /**
     * Send lecture content to Gemini and get back a structured
     * academic summary.
     *
     * @param  string  $content  The raw lecture text the student pasted.
     * @return array{short_summary:string, key_concepts:array, important_points:array, key_terms:array}
     *
     * @throws RuntimeException if the API key is missing, the
     *         request fails, or the response isn't valid/complete.
     */
    public function summarize(string $content): array
    {
        if (empty($this->apiKey)) {
            throw new RuntimeException('GEMINI_API_KEY is not set in .env');
        }

        // systemInstruction sets the model's overall behavior; the
        // actual lecture content goes in "contents" as the user turn.
        // This separation is standard prompt-engineering practice -
        // instructions and data are kept distinct so the model is
        // less likely to treat part of the lecture text AS an
        // instruction.
        $systemInstruction = <<<'PROMPT'
        You are an academic study assistant helping a university student turn
        lecture content into concise, exam-ready study notes.

        Rules:
        - Do not add facts that are not present in the source content.
        - Do not change the meaning of the original material.
        - Keep the short summary to 2-4 sentences.
        - key_concepts, important_points, and key_terms should each be
          short phrases, not full sentences - suitable for a bullet list.
        - If the content is too short or unclear to summarize meaningfully,
          still return the JSON structure, with short_summary explaining
          that the content was too limited to summarize well.
        PROMPT;

        // generationConfig.responseSchema forces Gemini to return JSON
        // matching this exact shape - far more reliable than just
        // asking nicely in the prompt and hoping for valid JSON back.
        $responseSchema = [
            'type' => 'OBJECT',
            'properties' => [
                'short_summary'    => ['type' => 'STRING'],
                'key_concepts'     => ['type' => 'ARRAY', 'items' => ['type' => 'STRING']],
                'important_points' => ['type' => 'ARRAY', 'items' => ['type' => 'STRING']],
                'key_terms'        => ['type' => 'ARRAY', 'items' => ['type' => 'STRING']],
            ],
            'required' => ['short_summary', 'key_concepts', 'important_points', 'key_terms'],
        ];

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent";

        try {
            $response = Http::timeout(30)
                ->withHeaders(['x-goog-api-key' => $this->apiKey])
                ->post($url, [
                    'systemInstruction' => [
                        'parts' => [['text' => $systemInstruction]],
                    ],
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => [['text' => $content]],
                        ],
                    ],
                    'generationConfig' => [
                        'response_mime_type' => 'application/json',
                        'responseSchema'     => $responseSchema,
                        'temperature'        => 0.3, // lower = more consistent/less creative, appropriate for factual summarization
                    ],
                ]);
        } catch (\Throwable $e) {
            Log::error('Gemini API request failed: ' . $e->getMessage());
            throw new RuntimeException('Could not reach the AI service. Please try again.');
        }

        if ($response->failed()) {
            Log::error('Gemini API returned an error', ['status' => $response->status(), 'body' => $response->body()]);
            throw new RuntimeException('The AI service returned an error. Please try again.');
        }

        // The model's JSON output arrives as a TEXT string inside the
        // response, not as a native JSON object - so we decode it a
        // second time here.
        $rawText = $response->json('candidates.0.content.parts.0.text');

        if (!$rawText) {
            Log::error('Gemini API response missing expected text', ['body' => $response->body()]);
            throw new RuntimeException('The AI service returned an unexpected response.');
        }

        $parsed = json_decode($rawText, true);

        if (!is_array($parsed) || !$this->hasExpectedShape($parsed)) {
            Log::error('Gemini API response was not valid/complete JSON', ['raw' => $rawText]);
            throw new RuntimeException('The AI service returned an incomplete summary.');
        }

        return [
            'short_summary'    => (string) $parsed['short_summary'],
            'key_concepts'     => array_values(array_map('strval', $parsed['key_concepts'])),
            'important_points' => array_values(array_map('strval', $parsed['important_points'])),
            'key_terms'        => array_values(array_map('strval', $parsed['key_terms'])),
        ];
    }

    /**
     * Basic validation that the decoded JSON actually has all 4
     * fields in the shape we expect - "Validated Response" from the
     * spec's AI Flow diagram. We never save an AI response straight
     * to the database without checking it looks right first.
     */
    private function hasExpectedShape(array $data): bool
    {
        return isset($data['short_summary'])
            && is_string($data['short_summary'])
            && isset($data['key_concepts'])
            && is_array($data['key_concepts'])
            && isset($data['important_points'])
            && is_array($data['important_points'])
            && isset($data['key_terms'])
            && is_array($data['key_terms']);
    }
}
