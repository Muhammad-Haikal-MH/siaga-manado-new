<?php

namespace Tests\Feature;

use App\Models\ContentItem;
use App\Models\DisasterReport;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CitizenEnhancementsTest extends TestCase
{
    use RefreshDatabase;

    private function png(string $name, bool $second = false): UploadedFile
    {
        $bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        return UploadedFile::fake()->createWithContent($name, $bytes . ($second ? 'different' : ''));
    }

    private function reportData(array $photos): array
    {
        return [
            'phone' => '081234567890', 'disaster_type' => 'Banjir',
            'incident_date' => date('Y-m-d'), 'incident_time' => '10:30',
            'location' => 'Tikala Baru, Kota Manado', 'latitude' => 1.4822, 'longitude' => 124.8489,
            'description' => 'Air meluap ke permukiman warga di Tikala Baru.', 'photos' => $photos,
        ];
    }

    public function test_duplicate_photos_are_rejected_and_distinct_photos_are_saved(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => User::ROLE_MASYARAKAT]));
        $this->postJson('/lapor-bencana', $this->reportData([
            $this->png('pertama.png'), $this->png('salinan.png'),
        ]))->assertUnprocessable()->assertJsonValidationErrors('photos');
        $this->assertDatabaseCount('disaster_reports', 0);

        $this->postJson('/lapor-bencana', $this->reportData([
            $this->png('pertama.png'), $this->png('kedua.png', true),
        ]))->assertOk()->assertJsonCount(2, 'report.mediaList');
        $this->assertDatabaseCount('report_photos', 2);
    }

    public function test_citizen_can_read_notes_after_admin_and_bpbd_status_updates(): void
    {
        Storage::fake('public');
        $citizen = User::factory()->create(['role' => User::ROLE_MASYARAKAT]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN_SIAGAMANADO]);
        $bpbd = User::factory()->create(['role' => User::ROLE_ADMIN_BPBD]);
        $this->actingAs($citizen)->postJson('/lapor-bencana', $this->reportData([$this->png('bukti.png')]))->assertOk();
        $id = 'RPT-' . str_pad((string) DisasterReport::first()->id, 6, '0', STR_PAD_LEFT);

        $this->actingAs($admin)->post('/admin/laporan/' . $id . '/verifikasi', [
            'action_notes' => 'Laporan terverifikasi, tim menuju lokasi.',
        ])->assertRedirect();
        $this->actingAs($citizen)->get('/riwayat-laporan')->assertOk()->assertSee('Laporan terverifikasi, tim menuju lokasi.');

        $this->actingAs($bpbd)->post('/bpbd/laporan/' . $id . '/status', [
            'status' => 'ditangani', 'note' => 'Petugas membawa perahu karet ke lokasi.',
        ])->assertRedirect();
        $this->actingAs($citizen)->get('/riwayat-laporan')->assertOk()->assertSee('Petugas membawa perahu karet ke lokasi.');
    }

    public function test_profile_photo_can_be_uploaded_and_replaced(): void
    {
        Storage::fake('public');
        $citizen = User::factory()->create(['role' => User::ROLE_MASYARAKAT]);
        $this->actingAs($citizen)->post('/profil', [
            'name' => 'Warga Manado', 'phone' => '081234567890', 'avatar' => $this->png('avatar.png'),
        ])->assertRedirect();
        $firstPath = $citizen->fresh()->avatar_path;
        Storage::disk('public')->assertExists($firstPath);
        $this->get('/profil')->assertOk()
            ->assertSee('src="/storage/'.$firstPath.'"', false)
            ->assertSee('Foto profil Warga Manado');

        $this->post('/profil', [
            'name' => 'Warga Manado', 'phone' => '081234567890', 'avatar' => $this->png('baru.png', true),
        ])->assertRedirect();
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($citizen->fresh()->avatar_path);
        $this->get('/profil')->assertOk()
            ->assertSee('src="/storage/'.$citizen->fresh()->avatar_path.'"', false);
    }

    public function test_admin_published_content_is_visible_to_citizens_in_newest_order(): void
    {
        $this->seed(ContentSeeder::class);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN_SIAGAMANADO]);
        $this->actingAs($admin)->post('/admin/berita', [
            'title' => 'Kabar Manado Terbaru', 'category' => 'Banjir',
            'summary' => 'Informasi banjir terkini di wilayah Kota Manado.',
            'body' => 'Petugas telah memantau debit sungai dan mengimbau warga untuk bersiap.',
            'status' => 'published',
        ])->assertRedirect('/admin/berita');
        $news = ContentItem::where('title', 'Kabar Manado Terbaru')->firstOrFail();
        $this->get('/berita')->assertOk()->assertSeeInOrder(['Kabar Manado Terbaru', 'Hujan Intensitas Tinggi di Manado']);
        $this->get('/berita/' . $news->slug)->assertOk()->assertSee('Petugas telah memantau debit sungai');

        $this->post('/admin/mitigasi', [
            'title' => 'Mitigasi Banjir Manado', 'category' => 'Banjir',
            'summary' => 'Panduan warga menghadapi banjir di Kota Manado.',
            'body' => 'Siapkan tas siaga, pantau informasi resmi, dan hindari aliran air deras.',
            'status' => 'published',
        ])->assertRedirect('/admin/mitigasi');
        $mitigation = ContentItem::where('title', 'Mitigasi Banjir Manado')->firstOrFail();
        $this->get('/mitigasi')->assertOk()->assertSee('Mitigasi Banjir Manado');
        $this->get('/mitigasi/' . $mitigation->slug)->assertOk()->assertSee('Siapkan tas siaga');

        $this->assertSame($news->id, ContentItem::where('type', 'news')->where('status', 'published')->orderByDesc('published_at')->orderByDesc('id')->first()->id);

        $this->post('/admin/berita', [
            'title' => 'Draft Khusus Warga', 'category' => 'Banjir',
            'summary' => 'Naskah berita yang belum selesai diperiksa admin.',
            'body' => 'Berita ini masih berupa draft dan belum boleh ditampilkan kepada masyarakat.',
            'status' => 'draft',
        ])->assertRedirect();
        $this->get('/berita')->assertDontSee('Draft Khusus Warga');
    }
}
