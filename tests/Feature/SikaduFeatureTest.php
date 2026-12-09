<?php

namespace Tests\Feature;

use App\Models\ActionMaster;
use App\Models\Client;
use App\Models\CounselingMaster;
use App\Models\PosyanduVisit;
use App\Models\User;
use Database\Seeders\MasterSeeder;
use Database\Seeders\WhoWeightStandardSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SikaduFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(WhoWeightStandardSeeder::class);
        $this->seed(MasterSeeder::class);
    }

    public function test_login_and_legacy_md5_bcrypt_password_auto_upgrade(): void
    {
        $legacyHash = password_hash(md5('rahasia123'), PASSWORD_BCRYPT);
        $user = User::create([
            'username' => 'legacy_kader',
            'name' => 'Legacy Kader',
            'password' => $legacyHash,
            'role' => 'kader',
        ]);

        // Ensure raw DB value still holds legacy hash before login
        $user->refresh();
        $this->assertTrue(password_verify(md5('rahasia123'), $user->password));

        $response = $this->post('/login', [
            'username' => 'legacy_kader',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $user->refresh();
        $this->assertTrue(Hash::check('rahasia123', $user->password));
    }

    public function test_rbac_blocks_kader_from_admin_routes_with_403(): void
    {
        $kader = User::create([
            'username' => 'kader1',
            'name' => 'Kader 1',
            'password' => Hash::make('password'),
            'role' => 'kader',
        ]);

        $this->actingAs($kader)->get('/dashboard')->assertOk();
        $this->actingAs($kader)->get('/users')->assertForbidden();
        $this->actingAs($kader)->get('/master-penyuluhan')->assertForbidden();
        $this->actingAs($kader)->get('/master-tindakan')->assertForbidden();

        $admin = User::create([
            'username' => 'admin1',
            'name' => 'Admin 1',
            'password' => Hash::make('password'),
            'role' => 'administrator',
        ]);

        $this->actingAs($admin)->get('/users')->assertOk();
        $this->actingAs($admin)->get('/master-penyuluhan')->assertOk();
        $this->actingAs($admin)->get('/master-tindakan')->assertOk();
    }

    public function test_meja_1_rejects_duplicate_period_and_client_registration(): void
    {
        $kader = User::create([
            'username' => 'kader1',
            'name' => 'Kader 1',
            'password' => Hash::make('password'),
            'role' => 'kader',
        ]);

        $client = Client::create([
            'nik' => '3215010101240001',
            'name' => 'Budi Santoso',
            'gender' => 'L',
            'birth_place' => 'Karawang',
            'birth_date' => '2024-01-01',
            'father_name' => 'Andi',
            'mother_name' => 'Siti',
            'address' => 'Tanjungpura',
        ]);

        $this->actingAs($kader)->post('/pendaftaran', [
            'client_id' => $client->id,
            'visited_at' => '2025-05-10 08:30:00',
        ])->assertRedirect();

        $this->assertDatabaseHas('posyandu_visits', [
            'client_id' => $client->id,
            'period' => '2025-05',
        ]);

        // Second registration in the same month must fail validation
        $this->actingAs($kader)->post('/pendaftaran', [
            'client_id' => $client->id,
            'visited_at' => '2025-05-25 09:00:00',
        ])->assertSessionHasErrors('client_id');

        $this->assertSame(1, PosyanduVisit::where('client_id', $client->id)->count());
    }

    public function test_meja_2_to_5_workflow_and_pdf_exports(): void
    {
        $kader = User::create([
            'username' => 'kader1',
            'name' => 'Kader 1',
            'password' => Hash::make('password'),
            'role' => 'kader',
        ]);

        $client = Client::create([
            'nik' => '3215010101240002',
            'name' => 'Aisyah',
            'gender' => 'P',
            'birth_place' => 'Karawang',
            'birth_date' => '2024-05-01',
            'father_name' => 'Ahmad',
            'mother_name' => 'Aminah',
            'address' => 'Tanjungpura',
        ]);

        $visit = PosyanduVisit::create([
            'period' => '2025-05',
            'client_id' => $client->id,
            'visited_at' => '2025-05-10 08:30:00',
        ]);

        // Meja 2: Weighing
        $this->actingAs($kader)->put("/penimbangan/{$visit->id}", [
            'height' => 74.5,
            'weight' => 8.9,
        ])->assertRedirect();

        $visit->refresh();
        $this->assertTrue($visit->isWeighed());

        // Meja 3: KMS Interpretation page
        $this->actingAs($kader)
            ->get("/interpretasi/{$visit->id}/kms")
            ->assertOk()
            ->assertSee('Gizi Baik/Normal');

        // Meja 4: Counseling
        $counseling = CounselingMaster::first();
        $this->actingAs($kader)->put("/penyuluhan/{$visit->id}", [
            'counseling_master_ids' => [$counseling->id],
            'counseling_note' => 'Tetap lanjutkan ASI dan MP-ASI bergizi.',
        ])->assertRedirect();

        $visit->refresh();
        $this->assertTrue($visit->isCounseled());

        // Meja 5: Action
        $action = ActionMaster::first();
        $this->actingAs($kader)->put("/tindakan/{$visit->id}", [
            'action_master_ids' => [$action->id],
        ])->assertRedirect();

        $visit->refresh();
        $this->assertTrue($visit->isActioned());

        // Monthly & Annual PDF exports
        $monthlyPdf = $this->actingAs($kader)->get("/laporan/bulanan/{$visit->id}");
        $monthlyPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $monthlyPdf->headers->get('content-type'));

        $annualPdf = $this->actingAs($kader)->get('/laporan/tahunan?year=2025');
        $annualPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $annualPdf->headers->get('content-type'));
    }
}
