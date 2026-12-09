<?php

namespace App\Services;

use App\Models\PosyanduVisit;
use App\Models\WhoWeightStandard;
use Carbon\Carbon;

class KmsService
{
    /**
     * Interpret nutritional status and build WHO growth chart data for a visit.
     *
     * @return array{
     *     age_in_months: int,
     *     formatted_age: string,
     *     standard: ?WhoWeightStandard,
     *     status: string,
     *     badge_class: string,
     *     chart_series: array<int, array<string, mixed>>,
     *     scatter_point: array{0: int, 1: float}|null
     * }
     */
    public function interpret(PosyanduVisit $visit): array
    {
        $visit->loadMissing('client');
        $client = $visit->client;
        $visitedAt = $visit->visited_at ? Carbon::parse($visit->visited_at) : Carbon::now();

        $ageInMonths = $client->getAgeInMonths($visitedAt);
        $formattedAge = $client->getFormattedAge($visitedAt);

        $standards = WhoWeightStandard::query()
            ->where('gender', $client->gender)
            ->orderBy('month')
            ->get();

        $currentStandard = $standards->firstWhere('month', $ageInMonths);

        $classification = $this->classifyWeight(
            $visit->weight !== null ? (float) $visit->weight : null,
            $currentStandard
        );

        $chartSeries = $this->buildChartSeries($standards, $ageInMonths, $visit->weight);

        return [
            'age_in_months' => $ageInMonths,
            'formatted_age' => $formattedAge,
            'standard' => $currentStandard,
            'status' => $classification['status'],
            'badge_class' => $classification['badge_class'],
            'chart_series' => $chartSeries,
            'scatter_point' => $visit->weight !== null ? [$ageInMonths, (float) $visit->weight] : null,
        ];
    }

    /**
     * Classify weight-for-age according to WHO SD thresholds.
     *
     * @return array{status: string, badge_class: string}
     */
    public function classifyWeight(?float $weight, ?WhoWeightStandard $standard): array
    {
        if ($weight === null || $standard === null) {
            return [
                'status' => 'Belum Ditimbang',
                'badge_class' => 'bg-secondary',
            ];
        }

        if ($weight < (float) $standard->sd_min_3) {
            return [
                'status' => 'Gizi Buruk',
                'badge_class' => 'bg-danger',
            ];
        }

        if ($weight < (float) $standard->sd_min_2) {
            return [
                'status' => 'Gizi Kurang',
                'badge_class' => 'bg-warning text-dark',
            ];
        }

        if ($weight <= (float) $standard->sd_plus_1) {
            return [
                'status' => 'Gizi Baik/Normal',
                'badge_class' => 'bg-success',
            ];
        }

        if ($weight <= (float) $standard->sd_plus_2) {
            return [
                'status' => 'Berisiko Gizi Lebih',
                'badge_class' => 'bg-info text-dark',
            ];
        }

        return [
            'status' => 'Gizi Lebih/Obesitas',
            'badge_class' => 'bg-danger',
        ];
    }

    /**
     * Build 7 WHO reference curve series (61 points: 0..60 months) + scatter point.
     *
     * @param  \Illuminate\Support\Collection<int, WhoWeightStandard>  $standards
     * @return array<int, array<string, mixed>>
     */
    private function buildChartSeries($standards, int $ageInMonths, ?float $weight): array
    {
        $curves = [
            ['key' => 'sd_min_3', 'name' => '-3 SD', 'color' => '#dc3545', 'dashStyle' => 'ShortDash'],
            ['key' => 'sd_min_2', 'name' => '-2 SD', 'color' => '#fd7e14', 'dashStyle' => 'ShortDash'],
            ['key' => 'sd_min_1', 'name' => '-1 SD', 'color' => '#ffc107', 'dashStyle' => 'Dot'],
            ['key' => 'median', 'name' => 'Median (0 SD)', 'color' => '#198754', 'dashStyle' => 'Solid'],
            ['key' => 'sd_plus_1', 'name' => '+1 SD', 'color' => '#ffc107', 'dashStyle' => 'Dot'],
            ['key' => 'sd_plus_2', 'name' => '+2 SD', 'color' => '#fd7e14', 'dashStyle' => 'ShortDash'],
            ['key' => 'sd_plus_3', 'name' => '+3 SD', 'color' => '#dc3545', 'dashStyle' => 'ShortDash'],
        ];

        $series = [];

        foreach ($curves as $curve) {
            $points = [];
            foreach ($standards as $row) {
                $points[] = [(int) $row->month, (float) $row->{$curve['key']}];
            }

            $series[] = [
                'type' => 'line',
                'name' => $curve['name'],
                'data' => $points,
                'color' => $curve['color'],
                'dashStyle' => $curve['dashStyle'],
                'marker' => ['enabled' => false],
                'lineWidth' => $curve['key'] === 'median' ? 2.5 : 1.5,
            ];
        }

        if ($weight !== null) {
            $series[] = [
                'type' => 'scatter',
                'name' => 'Berat Anak',
                'data' => [[$ageInMonths, (float) $weight]],
                'color' => '#0d6efd',
                'marker' => [
                    'radius' => 6,
                    'symbol' => 'circle',
                ],
            ];
        }

        return $series;
    }
}
