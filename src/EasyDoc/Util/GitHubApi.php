<?php

namespace EasyDoc\Util;

class GitHubApi extends Http
{
    public function __construct(
        /**
         * Default GitHub repository.
         */
        protected string $defaultRepository,
        /**
         * Directory to download PHARs in.
         */
        protected string $downloadDirectory,
        /**
         * URL for web requests.
         */
        protected string $webUrl = 'https://github.com/',
        /**
         * URL for API requests.
         */
        protected string $apiUrl = 'https://api.github.com/repos/',
    ) {
    }

    protected function prefixRequest(
        string $prefix,
        string $url,
        ?string $repo = null,
        mixed $data = null,
        bool $withToken = true,
        ?string $file = null,
    ): string|bool {
        $repo = $repo ?: $this->defaultRepository;

        return $this->request("$prefix$repo/$url", $data, $withToken, $file);
    }

    protected function webRequest(
        string $url,
        ?string $repo = null,
        mixed $data = null,
        bool $withToken = true,
        ?string $file = null,
    ): string|bool {
        return $this->prefixRequest($this->webUrl, $url, $repo, $data, $withToken, $file);
    }

    protected function apiRequest(
        string $url,
        ?string $repo = null,
        mixed $data = null,
        bool $withToken = true,
        ?string $file = null,
    ): string|bool {
        return $this->prefixRequest($this->apiUrl, $url, $repo, $data, $withToken, $file);
    }

    public function download(
        string $file,
        string $url,
        ?string $repo = null,
        mixed $data = null,
        bool $withToken = true,
    ): string|bool {
        return $this->webRequest($url, $repo, $data, $withToken, $file);
    }

    public function json(string $url): mixed
    {
        return json_decode($this->apiRequest($url));
    }
}
