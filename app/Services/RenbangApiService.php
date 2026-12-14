<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Fetches live data from RENBANG (renbang.kwardajabar.id).
 * Never caches failed/unreachable responses and never fabricates dummy data.
 */
class RenbangApiService
{
    public function getSummary(): array
    {
        return $this->fetch('/api/public/summary', [], [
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
        return $this->fetch('/api/public/map-locations', $filters, [
            'source' => 'unavailable',
            'data' => [],
        ]);
    }

    public function getPrograms(array $filters = []): array
    {
        return $this->fetch('/api/public/programs', $filters, [
            'source' => 'unavailable',
            'data' => [],
        ]);
    }

    public function getAgendas(array $filters = []): array
    {
        return $this->fetch('/api/public/agendas', $filters, [
            'source' => 'unavailable',
            'data' => [],
        ]);
    }

    public function getArticles(array $filters = []): array
    {
        return $this->fetch('/api/public/articles', $filters, [
            'source' => 'unavailable',
            'data' => [],
        ]);
    }

    public function getArticle(string $slug): ?array
    {
        return $this->fetch("/api/public/articles/{$slug}", [], null);
    }

    public function getImpacts(): array
    {
        return $this->fetch('/api/public/impacts', [], [
            'source' => 'unavailable',
            'data' => [
                'highlights' => [],
                'by_bidang' => [],
            ],
        ]);
    }

    public function getGallery(array $filters = []): array
    {
        return $this->fetch('/api/public/gallery', $filters, [
            'source' => 'unavailable',
            'data' => [],
        ]);
    }

    public function getOrganization(): array
    {
        return $this->fetch('/api/public/organization', [], [
            'source' => 'unavailable',
            'data' => [
                'name' => 'Kwartir Daerah Gerakan Pramuka Jawa Barat',
                'portal_name' => 'RENBANG Kwarda Jawa Barat',
                'tagline' => 'Satyaku Kudarmakan, Darmaku Kubaktikan.',
                'description' => 'Kwartir Daerah Gerakan Pramuka Jawa Barat membina generasi muda dan menggerakkan pengabdian masyarakat di 27 Kwartir Cabang se-Jawa Barat.',
                'vision' => '',
                'missions' => [],
                'bidang_list' => [],
            ],
        ]);
    }

    private function fetch(string $endpoint, array $query, mixed $emptyFallback): mixed
    {
        $cleanQuery = array_filter($query, fn ($v) => $v !== null && $v !== '');
        $cacheKey = 'renbang_live:' . md5($endpoint . ':' . json_encode($cleanQuery));
        $ttl = (int) config('services.renbang.cache_ttl', 60);

        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }

        $baseUrl = config('services.renbang.url');
        $timeout = (int) config('services.renbang.timeout', 8);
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
                    $payload['source'] = 'renbang_live';
                    Cache::put($cacheKey, $payload, $ttl);
                    return $payload;
                }
            }
        } catch (Throwable) {
            // Upstream unreachable; return empty without caching failure.
        }

        return $emptyFallback;
    }
}
