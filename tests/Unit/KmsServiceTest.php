<?php

namespace Tests\Unit;

use App\Models\Client;
use App\Models\PosyanduVisit;
use App\Services\KmsService;
use Database\Seeders\WhoWeightStandardSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KmsServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(WhoWeightStandardSeeder::class);
    }

    public function test_kms_service_classifies_all_nutritional_statuses_and_builds_chart_series(): void
    {
        // Boy aged 12 months:
        // WHO L month 12: sd_min_3=6.9, sd_min_2=7.7, sd_min_1=8.6, median=9.6, sd_plus_1=10.8, sd_plus_2=12.0, sd_plus_3=13.3
        $client = Client::create([
            'nik' => '3215010101240099',
            'name' => 'Test Boy',
            'gender' => 'L',
            'birth_place' => 'Karawang',
            'birth_date' => '2024-05-01',
            'father_name' => 'Ayah',
            'mother_name' => 'Ibu',
            'address' => 'Alamat',
        ]);

        $service = app(KmsService::class);

        $cases = [
            [6.5, 'Gizi Buruk'],
            [7.2, 'Gizi Kurang'],
            [9.6, 'Gizi Baik/Normal'],
            [11.5, 'Berisiko Gizi Lebih'],
            [12.5, 'Gizi Lebih/Obesitas'],
        ];

        foreach ($cases as [$weight, $expectedStatus]) {
            $visit = new PosyanduVisit([
                'period' => '2025-05',
                'client_id' => $client->id,
                'height' => 75.0,
                'weight' => $weight,
                'visited_at' => '2025-05-01 08:00:00',
            ]);
            $visit->setRelation('client', $client);

            $result = $service->interpret($visit);

            $this->assertSame(12, $result['age_in_months']);
            $this->assertSame($expectedStatus, $result['status']);
            // 7 WHO curves + 1 scatter point = 8 series
            $this->assertCount(8, $result['chart_series']);
            $this->assertCount(61, $result['chart_series'][0]['data']);
            $this->assertSame([12, $weight], $result['scatter_point']);
        }
    }
}
