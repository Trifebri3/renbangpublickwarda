<?php

namespace App\Services;

/**
 * Public portal data service.
 * Currently returns empty datasets as requested (no kegiatan/content exposed).
 */
class RenbangApiService
{
    public function getSummary(): array
    {
        return [
            'source' => 'empty',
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
        ];
    }

    public function getMapLocations(array $filters = []): array
    {
        return ['source' => 'empty', 'data' => []];
    }

    public function getPrograms(array $filters = []): array
    {
        return ['source' => 'empty', 'data' => []];
    }

    public function getAgendas(array $filters = []): array
    {
        return ['source' => 'empty', 'data' => []];
    }

    public function getArticles(array $filters = []): array
    {
        return ['source' => 'empty', 'data' => []];
    }

    public function getArticle(string $slug): ?array
    {
        return null;
    }

    public function getImpacts(): array
    {
        return [
            'source' => 'empty',
            'data' => [
                'highlights' => [],
                'by_bidang' => [],
            ],
        ];
    }

    public function getGallery(array $filters = []): array
    {
        return ['source' => 'empty', 'data' => []];
    }

    public function getOrganization(): array
    {
        return [
            'source' => 'empty',
            'data' => [
                'name' => 'Kwartir Daerah Gerakan Pramuka Jawa Barat',
                'portal_name' => 'RENBANG Kwarda Jawa Barat',
                'tagline' => 'Satyaku Kudarmakan, Darmaku Kubaktikan.',
                'description' => '',
                'vision' => '',
                'missions' => [],
                'bidang_list' => [],
            ],
        ];
    }
}
