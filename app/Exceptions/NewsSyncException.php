<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NewsSyncException extends Exception
{
    protected $url;
    protected $context;

    public function __construct(string $message, string $url = '', array $context = [], Exception $previous = null)
    {
        parent::__construct($message, 0, $previous);
        $this->url = $url;
        $this->context = $context;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function getContext(): array
    {
        return $this->context;
    }

    public function report(): void
    {
        \Log::error('News Sync Exception', [
            'message' => $this->getMessage(),
            'url' => $this->url,
            'context' => $this->context,
            'trace' => $this->getTraceAsString()
        ]);
    }

    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'success' => false,
            'error' => $this->getMessage(),
            'url' => $this->url,
            'context' => $this->context
        ], 500);
    }
}
