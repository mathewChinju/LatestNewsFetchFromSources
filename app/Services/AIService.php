<?php

namespace App\Services;

use App\Exceptions\NewsSyncException;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    private string $geminiApiKey;

    public function __construct()
    {
        $this->geminiApiKey = config('services.gemini.api_key');
        
        if (empty($this->geminiApiKey) || $this->geminiApiKey === 'your_gemini_api_key_here') {
            Log::warning('Gemini API key is not configured');
        }
    }

    /**
     * Fetch content from URL using Jina Reader
     */
    public function fetchContentWithJina(string $url): string
    {
        try {
            $jinaUrl = "https://r.jina.ai/" . urlencode($url);
            
            $response = Http::timeout(30)
                ->withHeaders([
                    'User-Agent' => 'News-Aggregator/1.0'
                ])
                ->get($jinaUrl);

            if (!$response->successful()) {
                $status = $response->status();
                $message = match($status) {
                    451 => "Source is unavailable for legal/geo reasons (HTTP 451) — Jina Reader cannot access this URL",
                    403 => "Source blocked access (HTTP 403) — site may require authentication or blocks scrapers",
                    429 => "Jina Reader rate limit hit (HTTP 429) — try again later",
                    default => "Jina Reader request failed with status: {$status}",
                };
                throw new NewsSyncException(
                    $message,
                    $url,
                    [
                        'status' => $status,
                        'response_body' => $response->body(),
                        'jina_url' => $jinaUrl
                    ]
                );
            }

            $content = $response->body();
            
            if (empty($content) || strlen($content) < 100) {
                throw new NewsSyncException(
                    "Jina Reader returned insufficient content",
                    $url,
                    [
                        'content_length' => strlen($content),
                        'content_preview' => substr($content, 0, 200)
                    ]
                );
            }

            return $content;
        } catch (NewsSyncException $e) {
            throw $e;
        } catch (Exception $e) {
            throw new NewsSyncException(
                "Error fetching content with Jina Reader: {$e->getMessage()}",
                $url,
                [
                    'original_exception' => get_class($e),
                    'error_message' => $e->getMessage()
                ],
                $e
            );
        }
    }

    /**
     * Extract latest limited news articles from content using Gemini AI
     */
    public function extractLatestNewsArticles(string $content, int $limit = 3): array
    {
        try {
            if (empty($this->geminiApiKey) || $this->geminiApiKey === 'your_gemini_api_key_here') {
                throw new NewsSyncException(
                    "Gemini API key is not configured",
                    '',
                    ['reason' => 'missing_api_key']
                );
            }

            $prompt = $this->buildLatestExtractionPrompt($content, $limit);
            
            $response = Http::timeout(60)
                ->withHeaders([
                    'Content-Type' => 'application/json'
                ])
                ->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-3.1-flash-lite-preview:generateContent?key={$this->geminiApiKey}", [
                    'contents' => [
                        [
                            'parts' => [
                                [
                                    'text' => $prompt
                                ]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.1,
                        'maxOutputTokens' => 2048,
                    ]
                ]);

            if (!$response->successful()) {
                $responseBody = $response->body();
                throw new NewsSyncException(
                    "Gemini API request failed with status: {$response->status()}",
                    '',
                    [
                        'status' => $response->status(),
                        'response_body' => $responseBody,
                        'prompt_length' => strlen($prompt)
                    ]
                );
            }

            $data = $response->json();
            
            if (!isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                throw new NewsSyncException(
                    "Invalid Gemini API response structure",
                    '',
                    [
                        'response_data' => $data,
                        'expected_structure' => 'candidates[0].content.parts[0].text'
                    ]
                );
            }

            $articlesJson = $data['candidates'][0]['content']['parts'][0]['text'];

            // Strip markdown code fences Gemini sometimes wraps around JSON
            $articlesJson = preg_replace('/^```(?:json)?\s*/i', '', trim($articlesJson));
            $articlesJson = preg_replace('/\s*```$/', '', $articlesJson);

            $articles = json_decode(trim($articlesJson), true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new NewsSyncException(
                    "Failed to parse JSON from Gemini response",
                    '',
                    [
                        'json_error' => json_last_error_msg(),
                        'json_error_code' => json_last_error(),
                        'response_text' => $articlesJson
                    ]
                );
            }

            return $this->validateLatestArticles($articles, $limit);
        } catch (NewsSyncException $e) {
            throw $e;
        } catch (Exception $e) {
            throw new NewsSyncException(
                "Error extracting latest news articles with Gemini: {$e->getMessage()}",
                '',
                [
                    'original_exception' => get_class($e),
                    'error_message' => $e->getMessage(),
                    'content_length' => strlen($content),
                    'limit' => $limit
                ],
                $e
            );
        }
    }

    /**
     * Extract news articles from content using Gemini AI
     */
    public function extractNewsArticles(string $content): array
    {
        try {
            if (empty($this->geminiApiKey) || $this->geminiApiKey === 'your_gemini_api_key_here') {
                throw new NewsSyncException(
                    "Gemini API key is not configured",
                    '',
                    ['reason' => 'missing_api_key']
                );
            }

            $prompt = $this->buildExtractionPrompt($content);
            
            $response = Http::timeout(60)
                ->withHeaders([
                    'Content-Type' => 'application/json'
                ])
                ->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-3.1-flash-lite-preview:generateContent?key={$this->geminiApiKey}", [
                    'contents' => [
                        [
                            'parts' => [
                                [
                                    'text' => $prompt
                                ]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.1,
                        'maxOutputTokens' => 2048,
                    ]
                ]);

            if (!$response->successful()) {
                $responseBody = $response->body();
                throw new NewsSyncException(
                    "Gemini API request failed with status: {$response->status()}",
                    '',
                    [
                        'status' => $response->status(),
                        'response_body' => $responseBody,
                        'prompt_length' => strlen($prompt)
                    ]
                );
            }

            $data = $response->json();
            
            if (!isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                throw new NewsSyncException(
                    "Invalid Gemini API response structure",
                    '',
                    [
                        'response_data' => $data,
                        'expected_structure' => 'candidates[0].content.parts[0].text'
                    ]
                );
            }

            $articlesJson = $data['candidates'][0]['content']['parts'][0]['text'];

            // Strip markdown code fences Gemini sometimes wraps around JSON
            $articlesJson = preg_replace('/^```(?:json)?\s*/i', '', trim($articlesJson));
            $articlesJson = preg_replace('/\s*```$/', '', $articlesJson);

            $articles = json_decode(trim($articlesJson), true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new NewsSyncException(
                    "Failed to parse JSON from Gemini response",
                    '',
                    [
                        'json_error' => json_last_error_msg(),
                        'json_error_code' => json_last_error(),
                        'response_text' => $articlesJson
                    ]
                );
            }

            return $this->validateArticles($articles);
        } catch (NewsSyncException $e) {
            throw $e;
        } catch (Exception $e) {
            throw new NewsSyncException(
                "Error extracting news articles with Gemini: {$e->getMessage()}",
                '',
                [
                    'original_exception' => get_class($e),
                    'error_message' => $e->getMessage(),
                    'content_length' => strlen($content)
                ],
                $e
            );
        }
    }

    /**
     * Build the prompt for Gemini AI to extract latest limited articles
     */
    private function buildLatestExtractionPrompt(string $content, int $limit = 3): string
    {
        $contentPreview = substr($content, 0, 10000); // Limit content size
        
        // FIX: Clean problematic UTF-8 characters that cause json_encode errors
        $contentPreview = mb_convert_encoding($contentPreview, 'UTF-8', 'UTF-8');
        
        // Remove control characters except newlines and tabs
        $contentPreview = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $contentPreview);
        
        // Replace problematic Unicode characters (emoji, special symbols)
        $contentPreview = preg_replace('/[\x{1F600}-\x{1F64F}]|[\x{1F300}-\x{1F5FF}]|[\x{1F680}-\x{1F6FF}]|[\x{1F1E0}-\x{1F1FF}]/u', '', $contentPreview);
        
        // Replace smart quotes and dashes with ASCII equivalents
        $contentPreview = str_replace(
            array("\xE2\x80\x9C", "\xE2\x80\x9D", "\xE2\x80\x98", "\xE2\x80\x99", "\xE2\x80\x93", "\xE2\x80\x94", "\xE2\x80\xA6"),
            array('"', '"', "'", "'", '-', '-', '...'),
            $contentPreview
        );
        
        return "You are a news extraction AI. Analyze the following content and extract the latest {$limit} most recent news articles.

Content:
{$contentPreview}

Please extract exactly {$limit} latest news articles and return them as a JSON array with the following structure:
[
  {
    \"title\": \"Article title\",
    \"link\": \"Unique article URL\",
    \"summary\": \"Brief summary (2-3 sentences)\"
  }
]

Requirements:
1. Extract exactly {$limit} most recent news articles
2. Each article must have a unique, valid URL
3. Titles should be clear and descriptive
4. Summaries should be concise and informative
5. Return ONLY the JSON array, no additional text
6. If there are fewer than {$limit} articles, return as many as available
7. Skip duplicate articles with the same URL
8. Focus on the most recent/breaking news stories
9. Prioritize articles published within the last few hours

Return the response as a valid JSON array only.";
    }

    /**
     * Build the prompt for Gemini AI
     */
    private function buildExtractionPrompt(string $content): string
    {
        $contentPreview = substr($content, 0, 10000); // Limit content size
        
        return "You are a news extraction AI. Analyze the following content and extract the latest 5 news articles.

Content:
{$contentPreview}

Please extract exactly 5 news articles and return them as a JSON array with the following structure:
[
  {
    \"title\": \"Article title\",
    \"link\": \"Unique article URL\",
    \"summary\": \"Brief summary (2-3 sentences)\"
  }
]

Requirements:
1. Extract exactly 5 recent news articles
2. Each article must have a unique, valid URL
3. Titles should be clear and descriptive
4. Summaries should be concise and informative
5. Return ONLY the JSON array, no additional text
6. If there are fewer than 5 articles, return as many as available
7. Skip duplicate articles with the same URL
8. Focus on energy, renewable energy, sustainability, and related topics

Return the response as a valid JSON array only.";
    }

    /**
     * Validate and clean extracted latest articles with limit
     */
    private function validateLatestArticles(array $articles, int $limit = 3): array
    {
        if (!is_array($articles)) {
            throw new NewsSyncException(
                "Invalid articles format: expected array",
                '',
                ['received_type' => gettype($articles)]
            );
        }

        $validatedArticles = [];
        $seenUrls = [];
        
        foreach ($articles as $index => $article) {
            if (!is_array($article)) {
                Log::warning("Skipping invalid article at index {$index}: not an array");
                continue;
            }

            if (empty($article['title']) || empty($article['link']) || empty($article['summary'])) {
                Log::warning("Skipping article at index {$index}: missing required fields", [
                    'has_title' => !empty($article['title']),
                    'has_link' => !empty($article['link']),
                    'has_summary' => !empty($article['summary'])
                ]);
                continue;
            }

            // Validate URL format
            if (!filter_var($article['link'], FILTER_VALIDATE_URL)) {
                Log::warning("Skipping article with invalid URL", [
                    'url' => $article['link'],
                    'title' => $article['title']
                ]);
                continue;
            }

            // Check for duplicates
            if (in_array($article['link'], $seenUrls)) {
                Log::warning("Skipping duplicate article", [
                    'url' => $article['link'],
                    'title' => $article['title']
                ]);
                continue;
            }

            $validatedArticles[] = [
                'title' => trim($article['title']),
                'link' => trim($article['link']),
                'summary' => trim($article['summary'])
            ];

            $seenUrls[] = $article['link'];

            // Limit to specified number of articles
            if (count($validatedArticles) >= $limit) {
                break;
            }
        }

        if (empty($validatedArticles)) {
            throw new NewsSyncException(
                "No valid articles found after validation",
                '',
                [
                    'original_count' => count($articles),
                    'limit' => $limit,
                    'validation_errors' => 'All articles failed validation'
                ]
            );
        }

        return $validatedArticles;
    }

    /**
     * Validate and clean extracted articles
     */
    private function validateArticles(array $articles): array
    {
        if (!is_array($articles)) {
            throw new NewsSyncException(
                "Invalid articles format: expected array",
                '',
                ['received_type' => gettype($articles)]
            );
        }

        $validatedArticles = [];
        $seenUrls = [];
        
        foreach ($articles as $index => $article) {
            if (!is_array($article)) {
                Log::warning("Skipping invalid article at index {$index}: not an array");
                continue;
            }

            if (empty($article['title']) || empty($article['link']) || empty($article['summary'])) {
                Log::warning("Skipping article at index {$index}: missing required fields", [
                    'has_title' => !empty($article['title']),
                    'has_link' => !empty($article['link']),
                    'has_summary' => !empty($article['summary'])
                ]);
                continue;
            }

            // Validate URL format
            if (!filter_var($article['link'], FILTER_VALIDATE_URL)) {
                Log::warning("Skipping article with invalid URL", [
                    'url' => $article['link'],
                    'title' => $article['title']
                ]);
                continue;
            }

            // Check for duplicates
            if (in_array($article['link'], $seenUrls)) {
                Log::warning("Skipping duplicate article", [
                    'url' => $article['link'],
                    'title' => $article['title']
                ]);
                continue;
            }

            $validatedArticles[] = [
                'title' => trim($article['title']),
                'link' => trim($article['link']),
                'summary' => trim($article['summary'])
            ];

            $seenUrls[] = $article['link'];

            // Limit to 5 articles
            if (count($validatedArticles) >= 5) {
                break;
            }
        }

        if (empty($validatedArticles)) {
            throw new NewsSyncException(
                "No valid articles found after validation",
                '',
                [
                    'original_count' => count($articles),
                    'validation_errors' => 'All articles failed validation'
                ]
            );
        }

        return $validatedArticles;
    }

    /**
     * Fetch latest limited number of news articles from URL
     */
    public function getLatestNewsFromUrl(string $url, int $limit = 3): array
    {
        try {
            Log::info("Starting latest news extraction for URL", ['url' => $url, 'limit' => $limit]);
            
            $content = $this->fetchContentWithJina($url);
            $articles = $this->extractLatestNewsArticles($content, $limit);
            
            Log::info("Successfully extracted latest articles", [
                'url' => $url,
                'article_count' => count($articles),
                'limit' => $limit
            ]);
            
            return $articles;
        } catch (NewsSyncException $e) {
            $e->report();
            throw $e;
        } catch (Exception $e) {
            $exception = new NewsSyncException(
                "Unexpected error in latest news extraction pipeline: {$e->getMessage()}",
                $url,
                [
                    'original_exception' => get_class($e),
                    'error_message' => $e->getMessage(),
                    'limit' => $limit
                ],
                $e
            );
            
            $exception->report();
            throw $exception;
        }
    }

    /**
     * Complete pipeline: fetch content and extract articles
     */
    public function getNewsFromUrl(string $url): array
    {
        try {
            Log::info("Starting news extraction for URL", ['url' => $url]);
            
            $content = $this->fetchContentWithJina($url);
            $articles = $this->extractNewsArticles($content);
            
            Log::info("Successfully extracted articles", [
                'url' => $url,
                'article_count' => count($articles)
            ]);
            
            return $articles;
        } catch (NewsSyncException $e) {
            $e->report();
            throw $e;
        } catch (Exception $e) {
            $exception = new NewsSyncException(
                "Unexpected error in news extraction pipeline: {$e->getMessage()}",
                $url,
                [
                    'original_exception' => get_class($e),
                    'error_message' => $e->getMessage()
                ],
                $e
            );
            
            $exception->report();
            throw $exception;
        }
    }
}
