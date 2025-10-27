<?php

namespace App\Services\News;

use Illuminate\Http\Response;
use App\Services\News\RequestBase;

class NewsApiService extends RequestBase
{
    protected string $query;
    protected ?string $searchIn = null;
    protected ?string $sources = null;
    protected ?string $domains = null;
    protected ?string $excludeDomains = null;
    protected \DateTime|string|null $from = null;
    protected \DateTime|string|null $to = null;
    protected ?string $sortBy = null;
    protected int $pageSize = 10;
    protected int $page = 1;

    public function __construct(string $query, array $options = [])
    {
        parent::__construct('v2/everything', 'GET');

        $this->baseUrl = config('news_fetch.base_url');
        $this->accessToken = config('news_fetch.api_key');
        $this->query = $query;

        $this->searchIn       = $options['searchIn']       ?? null;
        $this->sources        = $options['sources']        ?? null;
        $this->domains        = $options['domains']        ?? null;
        $this->excludeDomains = $options['excludeDomains'] ?? null;
        $this->from           = $options['from']           ?? null;
        $this->to             = $options['to']             ?? null;
        $this->sortBy         = $options['sortBy']         ?? null;
        $this->pageSize       = $options['pageSize']       ?? $this->pageSize;
        $this->page           = $options['page']           ?? $this->page;
    }

    public function getParameters(): array
    {
        $params = [
            'q'        => $this->query,
            'pageSize' => $this->pageSize,
            'page'     => $this->page,
        ];

        if ($this->searchIn)       { $params['searchIn']       = $this->searchIn; }
        if ($this->sources)        { $params['sources']        = $this->sources; }
        if ($this->domains)        { $params['domains']        = $this->domains; }
        if ($this->excludeDomains) { $params['excludeDomains'] = $this->excludeDomains; }
        if ($this->from)           { $params['from']           = $this->formatDate($this->from); }
        if ($this->to)             { $params['to']             = $this->formatDate($this->to); }
        if ($this->sortBy)         { $params['sortBy']         = $this->sortBy; }

        return $params;
    }

    public function getBody(): array
    {
        return [];
    }

    public function lastOutputSuccessful(bool $throwException = false)
    {
        $code = $this->getLastOutputCode();
        $success = ($code === Response::HTTP_OK);

        if (!$success && $throwException) {
            throw new \Exception("NewsAPI request failed with status {$code}");
        }

        return $success;
    }

    protected function formatDate($date): string
    {
        if ($date instanceof \DateTime) {
            return $date->format(\DateTime::ATOM);
        }
        return (string) $date;
    }
}
