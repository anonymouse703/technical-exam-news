<?php

namespace App\Services\News;

use Illuminate\Support\Facades\Http;
use Exception;

abstract class RequestBase
{
    protected string $baseUrl;
    protected string $relativeUrl;
    protected string $requestType;

    protected ?string $accessToken = null; // for public API keys
    protected string $lastOutput = '';
    protected int $lastOutputCode = 0;

    protected bool $isJson = true;

    /**
     * @param string $relativeUrl  The endpoint relative to the base URL.
     * @param string $type         The HTTP request type (e.g., 'GET', 'POST').
     */
    public function __construct(string $relativeUrl, string $type)
    {
        $this->baseUrl = config('news_fetch.base_url');
        $this->relativeUrl = $relativeUrl;
        $this->requestType = strtoupper($type);

        // You can still override this in child classes (e.g., NewsAPI)
        $this->accessToken = config('news_fetch.api_key');
    }

    abstract public function getBody(): array;

    /**
     * Get the query parameters for the request.
     */
    public function getParameters(): array
    {
        return [];
    }

    abstract public function lastOutputSuccessful(bool $throwException = false);

    public function getFullUrl(): string
    {
        return rtrim($this->baseUrl, '/') . '/' . ltrim($this->relativeUrl, '/');
    }

    public function getLastOutput(): string
    {
        return $this->lastOutput;
    }

    public function getParsedLastOutput(bool $assoc = false)
    {
        return json_decode($this->getLastOutput(), $assoc);
    }

    public function getLastOutputCode(): int
    {
        return $this->lastOutputCode;
    }

    public function getToken(): ?string
    {
        return $this->accessToken;
    }

    public function send(): bool
    {
        $result = false;

        try {
            $params = $this->getParameters();

            // ✅ Append API key as query param (for public APIs)
            if (!empty($this->accessToken)) {
                $params['apiKey'] = $this->accessToken;
            }

            $request = Http::acceptJson();

            $options = ['query' => $params];

            if ($this->isJson) {
                $options['json'] = $this->getBody();
            } else {
                $options['form_params'] = $this->getBody();
            }

            $response = $request->send($this->requestType, $this->getFullUrl(), $options);

            $this->lastOutput = $response->body();
            $this->lastOutputCode = $response->status();

            $result = $this->lastOutputSuccessful(true);

        } catch (Exception $ex) {
            report($ex);
        }

        return $result;
    }
}
