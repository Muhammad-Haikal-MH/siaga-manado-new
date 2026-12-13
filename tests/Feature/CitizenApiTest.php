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

class CitizenApiTest extends TestCase
{
    use RefreshDatabase;

    private function png(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
    }

    public function test_public_api_lists_only_published_content(): void
    {
        $this->seed(ContentSeeder::class);
        ContentItem::create([
            'type' => 'news', 'slug' => 'draft-api', 'title' => 'Draft Tidak Terbit',
            'summary' => 'Berita ini masih disusun.', 'body' => 'Naskah belum selesai.', 'status' => 'draft',
        ]);

        $this->getJson('/api/jenis-bencana')->assertOk()->assertJsonFragment(['id' => 'Banjir']);
        $this->getJson('/api/berita')->assertOk()->assertJsonMissing(['slug' => 'draft-api'])
            ->assertJsonPath('data.0.slug', 'hujan-intensitas-tinggi-manado-picu-genangan-longsor');
        $this->getJson('/api/berita/hujan-intensitas-tinggi-manado-picu-genangan-longsor')->assertOk();
        $this->getJson('/api/berita/draft-api')->assertNotFound();
        $this->getJson('/api/mitigasi')->assertOk()->assertJsonFragment(['slug' => 'banjir']);
        $this->getJson('/api/mitigasi/banjir')->assertOk();
    }

    public function test_register_login_and_logout_use_bearer_tokens(): void
    {
        $this->getJson('/api/me')->assertUnauthorized();

        $registered = $this->postJson('/api/register', [
            'name' => 'Warga Baru', 'email' => 'warga-api@example.test',
            'password' => 'password123', 'password_confirmation' => 'password123',
            'device_name' => 'Flutter Android', 'role' => User::ROLE_ADMIN_BPBD,
        ])->assertCreated()->assertJsonPath('user.role', User::ROLE_MASYARAKAT);
        $token = $registered->json('token');
        $this->withToken($token)->getJson('/api/me')->assertOk()->assertJsonPath('user.name', 'Warga Baru');
        $this->postJson('/api/logout')->assertOk();
        $this->assertDatabaseCount('personal_access_tokens', 0);
        auth()->forgetGuards();
        $this->withToken($token)->getJson('/api/me')->assertUnauthorized();

        $this->postJson('/api/login', [
            'email' => 'warga-api@example.test', 'password' => 'salah', 'device_name' => 'Flutter Android',
        ])->assertUnauthorized();
        $this->postJson('/api/login', [
            'email' => 'warga-api@example.test', 'password' => 'password123', 'device_name' => 'Flutter Android',
        ])->assertOk()->assertJsonStructure(['token', 'user']);
    }

    public function test_api_report_feedback_and_profile_share_web_data_and_enforce_ownership(): void
    {
        Storage::fake('public');
        $citizen = User::factory()->create(['role' => User::ROLE_MASYARAKAT]);
        $other = User::factory()->create(['role' => User::ROLE_MASYARAKAT]);
        $token = $citizen->createToken('Flutter')->plainTextToken;
        $otherToken = $other->createToken('Flutter')->plainTextToken;

        $this->withToken($token)->withHeader('Accept', 'application/json')
            ->post('/api/laporan', [
                'phone' => '081234567890', 'disaster_type' => 'Banjir',
                'incident_date' => now('Asia/Makassar')->toDateString(), 'incident_time' => '10:30',
                'location' => 'Tikala Baru, Kota Manado', 'latitude' => 1.4822, 'longitude' => 124.8489,
                'description' => 'Air sungai meluap ke rumah warga di Tikala Baru.',
                'photos' => [$this->png('bukti.png')],
            ])->assertCreated()->assertJsonPath('data.status', 'menunggu');

        $id = 'RPT-' . str_pad((string) DisasterReport::first()->id, 6, '0', STR_PAD_LEFT);
        $this->getJson('/api/laporan')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/laporan/' . $id)->assertOk()->assertJsonPath('data.id', $id);
        $this->postJson('/api/feedback', ['message' => 'Aplikasi ini membantu warga Manado.'])->assertCreated();
        $this->assertDatabaseHas('citizen_feedback', ['user_id' => $citizen->id]);
        $this->post('/api/me', [
            'name' => 'Warga Tikala', 'phone' => '081234567890', 'avatar' => $this->png('avatar.png'),
        ])->assertOk()->assertJsonPath('user.name', 'Warga Tikala');
        $this->assertNotNull($citizen->fresh()->avatar_path);

        auth()->forgetGuards();
        $this->withToken($otherToken)->getJson('/api/laporan')->assertOk()->assertJsonCount(0, 'data');
        $this->getJson('/api/laporan/' . $id)->assertNotFound();
    }

    public function test_non_citizen_token_cannot_access_citizen_api(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN_BPBD]);
        $this->withToken($admin->createToken('Flutter')->plainTextToken)
            ->getJson('/api/laporan')->assertForbidden();
    }
}
