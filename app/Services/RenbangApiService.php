<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Fetches public-approved data strictly from the REN BANG Public Data Layer API.
 * Returns empty datasets when the upstream API has no data or is unreachable (no fake/dummy data).
 */
class RenbangApiService
{
    public function getSummary(): array
    {
        return $this->fetch('/api/public/summary', [], fn () => [
            'source' => 'unavailable',
            'data' => [
                'bidang_count' => 0,
                'program_count' => 0,
                'location_count' => 0,
                'beneficiaries_count' => 0,
                'years' => [],
                'bidang_list' => [],
                'program_categories' => [],
                'article_categories' => [],
            ],
        ]);
    }

    public function getMapLocations(array $filters = []): array
    {
        return $this->fetch('/api/public/map-locations', $filters, fn () => [
            'source' => 'unavailable',
            'data' => [],
        ]);
    }

    public function getPrograms(array $filters = []): array
    {
        return $this->fetch('/api/public/programs', $filters, fn () => [
            'source' => 'unavailable',
            'data' => [],
        ]);
    }

    public function getAgendas(array $filters = []): array
    {
        return $this->fetch('/api/public/agendas', $filters, fn () => [
            'source' => 'unavailable',
            'data' => [],
        ]);
    }

    public function getArticles(array $filters = []): array
    {
        return $this->fetch('/api/public/articles', $filters, fn () => [
            'source' => 'unavailable',
            'data' => [],
        ]);
    }

    public function getArticle(string $slug): ?array
    {
        return $this->fetch("/api/public/articles/{$slug}", [], fn () => null);
    }

    public function getImpacts(): array
    {
        return $this->fetch('/api/public/impacts', [], fn () => [
            'source' => 'unavailable',
            'data' => [
                'highlights' => [],
                'by_bidang' => [],
            ],
        ]);
    }

    public function getGallery(array $filters = []): array
    {
        return $this->fetch('/api/public/gallery', $filters, fn () => [
            'source' => 'unavailable',
            'data' => [],
        ]);
    }

    public function getOrganization(): array
    {
        return $this->fetch('/api/public/organization', [], fn () => [
            'source' => 'unavailable',
            'data' => [
                'name' => 'Kwartir Daerah Gerakan Pramuka Jawa Barat',
                'portal_name' => 'REN BANG Public Portal',
                'tagline' => 'Connecting Programs, Mapping Impact, Empowering Communities.',
                'description' => '',
                'vision' => '',
                'missions' => [],
                'bidang_list' => [],
            ],
        ]);
    }

    private function fetch(string $endpoint, array $query, callable $emptyFallback): mixed
    {
        $cleanQuery = array_filter($query, fn ($v) => $v !== null && $v !== '');
        $cacheKey = 'renbang_public:' . md5($endpoint . ':' . json_encode($cleanQuery));
        $ttl = config('services.renbang.cache_ttl', 300);

        return Cache::remember($cacheKey, $ttl, function () use ($endpoint, $cleanQuery, $emptyFallback) {
            $baseUrl = config('services.renbang.url');
            $timeout = config('services.renbang.timeout', 8);
            $token = config('services.renbang.token');

            try {
                $request = Http::baseUrl($baseUrl)
                    ->timeout($timeout)
                    ->acceptJson();

                if ($token) {
                    $request = $request->withToken($token);
                }

                $response = $request->get($endpoint, $cleanQuery);

                if ($response->successful()) {
                    $payload = $response->json();
                    if (is_array($payload)) {
                        $payload['source'] = 'renbang_api';
                        return $payload;
                    }
                }
            } catch (Throwable) {
                // Upstream REN BANG API unreachable; return empty dataset.
            }

            return $emptyFallback();
        });
    }
}
