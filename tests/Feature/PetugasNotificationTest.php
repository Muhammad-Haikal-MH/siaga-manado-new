<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class PetugasNotificationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(new User([
            'name' => 'Petugas BPBD',
            'email' => 'petugas@example.test',
            'role' => User::ROLE_PETUGAS_BPBD,
        ]));
    }

    public function test_notifications_page_renders_with_modals_and_action_buttons(): void
    {
        $response = $this->get('/petugas/notifikasi');

        $response->assertStatus(200);
        $response->assertSee('Notifikasi & Peringatan Tugas', false);
        $response->assertSee('Buka Detail');
        $response->assertSee('Lihat Berkas');
        $response->assertSee('assignmentDetailModal');
        $response->assertSee('documentPreviewModal');
        $response->assertSee('SK_Izin_Karel_Sumilat_IZIN-2024-019.pdf');
    }

    public function test_mark_single_notification_as_read_returns_updated_unread_count(): void
    {
        $response = $this->postJson('/petugas/notifikasi/notif-001/baca');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'unreadCount' => 1,
            ]);
    }

    public function test_accept_assignment_from_notifications_redirects_back_to_notifications(): void
    {
        $response = $this->post('/petugas/penugasan/DISP-2024-092/terima', [
            'from_notifications' => '1',
            'tab' => 'semua',
            'pilih' => 'notif-001',
        ]);

        $response->assertRedirect('/petugas/notifikasi?tab=semua&pilih=notif-001');
        $response->assertSessionHas('petugas_success');
    }

    public function test_all_petugas_pages_use_user_home_color_palette(): void
    {
        $urls = [
            '/petugas',
            '/petugas/penugasan',
            '/petugas/penugasan/DISP-2024-092',
            '/petugas/pengajuan-izin',
            '/petugas/notifikasi',
        ];

        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $response->assertSee('#f4f7fb', false);
            $response->assertSee('#163672', false);
            $response->assertDontSee('#0b111e', false);
        }
    }
}
