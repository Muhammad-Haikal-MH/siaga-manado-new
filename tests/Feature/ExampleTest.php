<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContentSeeder::class);
    }

    public function test_public_information_pages_render(): void
    {
        $this->get('/')->assertOk()->assertSee('Ayo Tanggap Bencana');
        $this->get('/berita')->assertOk()->assertSee('Berita terkini');
        $this->get('/berita/hujan-intensitas-tinggi-manado-picu-genangan-longsor')->assertOk();
        $this->get('/mitigasi')->assertOk()->assertSee('Mitigasi Bencana');
        $this->get('/mitigasi/banjir')->assertOk()->assertSee('Panduan Kesiapsiagaan');
    }

    public function test_citizen_report_is_validated_saved_and_only_visible_to_owner(): void
    {
        Storage::fake('public');
        $citizen = User::factory()->create(['name' => 'Warga Tikala', 'role' => User::ROLE_MASYARAKAT]);
        $other = User::factory()->create(['name' => 'Warga Lain', 'role' => User::ROLE_MASYARAKAT]);

        $this->actingAs($citizen)->get('/profil')->assertOk()->assertSee('Warga Tikala');
        $this->postJson('/lapor-bencana', ['phone' => 'abc'])->assertUnprocessable();

        $this->postJson('/lapor-bencana', [
            'phone' => '081234567890',
            'disaster_type' => 'Banjir',
            'incident_date' => date('Y-m-d'),
            'incident_time' => '10:30',
            'location' => 'Kawasan Tikala Baru, Kota Manado',
            'latitude' => 1.4822,
            'longitude' => 124.8489,
            'description' => 'Genangan air setinggi 35 cm masuk ke halaman warga di Tikala Baru.',
            'photos' => [UploadedFile::fake()->createWithContent('bukti_banjir.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='))],
        ])->assertOk()->assertJsonPath('report.status', 'menunggu');

        $this->assertDatabaseHas('disaster_reports', ['user_id' => $citizen->id, 'status' => 'menunggu']);
        $this->assertCount(1, Storage::disk('public')->files('reports'));
        $this->get('/riwayat-laporan')->assertOk()->assertSee('Kawasan Tikala Baru');

        $this->actingAs($other)->get('/riwayat-laporan')->assertOk()->assertDontSee('Kawasan Tikala Baru');
    }

    public function test_feedback_is_validated_and_saved(): void
    {
        $citizen = User::factory()->create(['role' => User::ROLE_MASYARAKAT]);
        $this->actingAs($citizen)->postJson('/feedback', ['message' => ''])->assertUnprocessable();
        $this->postJson('/feedback', ['message' => 'Sangat membantu warga Kota Manado.'])->assertOk();
        $this->assertDatabaseHas('citizen_feedback', [
            'user_id' => $citizen->id,
            'message' => 'Sangat membantu warga Kota Manado.',
        ]);
    }
}
