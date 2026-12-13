<?php

namespace App\Services;

use App\Models\DisasterReport;
use Illuminate\Support\Facades\Storage;

class BpbdMockService
{
    private const SESSION_REPORTS_KEY = 'siagamanado_bpbd_reports';
    private const SESSION_LEAVES_KEY = 'siagamanado_bpbd_leaves';
    private const SESSION_OFFICERS_KEY = 'siagamanado_bpbd_officers';
    private const SESSION_PLOTTING_LOGS_KEY = 'siagamanado_bpbd_plotting_logs';

    public function getOperatorProfile(): array
    {
        return [
            'name' => 'Operator BPBD',
            'shift' => 'Piket 1 - Siaga',
            'newReportsCount' => 3,
        ];
    }

    public function getReports(): array
    {
        if (!session()->has(self::SESSION_REPORTS_KEY)) {
            session()->put(self::SESSION_REPORTS_KEY, $this->getInitialReports());
        }

        $saved = DisasterReport::with('user')->latest()->get()->map(fn ($report) => [
            'id' => 'RPT-' . str_pad((string) $report->id, 6, '0', STR_PAD_LEFT),
            'incidentCode' => 'RPT-' . $report->id,
            'title' => 'Laporan ' . $report->disaster_type,
            'category' => $report->disaster_type,
            'subCategory' => $report->disaster_type,
            'severity' => 'BELUM DINILAI',
            'severityLabel' => 'BELUM DINILAI',
            'waterLevel' => '-',
            'reporterName' => $report->user->name,
            'plottingReporterName' => $report->user->name,
            'phone' => $report->phone,
            'otpVerified' => true,
            'locationShort' => explode(',', $report->location)[0],
            'locationHeadline' => $report->location,
            'locationDetail' => $report->location,
            'locationFull' => $report->location,
            'coordinates' => $report->latitude . ', ' . $report->longitude,
            'geotagValid' => true,
            'status' => $report->status,
            'statusLabel' => ucfirst($report->status),
            'dashboardBadge' => ucfirst($report->status),
            'timeEntered' => $report->created_at->format('d M Y, H:i') . ' WITA',
            'incidentTimestamp' => $report->created_at->format('d M Y, H:i') . ' WITA',
            'relativeTime' => $report->created_at->diffForHumans(),
            'isUrgent' => false,
            'description' => $report->description,
            'thumbnail' => Storage::disk('public')->url($report->photo_path),
            'photos' => [['label' => 'Foto warga', 'url' => Storage::disk('public')->url($report->photo_path)]],
            'mapArea' => $report->location,
            'assignedTeam' => null,
            'operatorNote' => $report->operator_note,
        ])->all();

        return array_merge($saved, session()->get(self::SESSION_REPORTS_KEY, []));
    }

    public function getInitialReports(): array
    {
        return [
            [
                'id' => 'LP-8842',
                'incidentCode' => 'INC-2026-0520-04',
                'title' => 'Banjir Bandang & Luapan Sungai',
                'category' => 'Banjir Bandang',
                'subCategory' => 'Banjir Luapan',
                'severity' => 'TINGGI',
                'severityLabel' => 'DARURAT TINGGI',
                'waterLevel' => '90 - 120 cm',
                'reporterName' => 'Mario Salindeho',
                'plottingReporterName' => 'Raka Mahendra',
                'phone' => '0812-4421-9989',
                'otpVerified' => true,
                'locationShort' => 'Jl. Jakarta, Kel. Bailang',
                'locationHeadline' => 'Jl. Jakarta, Tuminting Lingkungan III',
                'locationDetail' => 'Kec. Tuminting (RT 03/RW 02)',
                'locationFull' => 'Jl. Jakarta, Kel. Bailang, Lingkungan 3, Kec. Tuminting',
                'coordinates' => '1.5032° N, 124.8461° E',
                'geotagValid' => true,
                'status' => 'menunggu',
                'statusLabel' => 'Menunggu',
                'dashboardBadge' => 'Menunggu Plotting',
                'timeEntered' => 'Hari ini, 14:22 WITA',
                'incidentTimestamp' => '20 Mei 2026, 09:42 WITA (18 menit lalu)',
                'relativeTime' => '18 menit lalu',
                'isUrgent' => true,
                'description' => 'Debit air Sungai Mahawu meluap ke badan jalan utama akibat hujan deras berdurasi 3 jam tanpa henti. Akses motor/mobil terputus total. Sebanyak 14 kepala keluarga terisolasi di rumah panggung dan lantai dua, membutuhkan evakuasi segera ke Balai Kelurahan Tuminting.',
                'thumbnail' => 'https://images.unsplash.com/photo-1547683905-f686c993aae5?auto=format&fit=crop&w=600&q=80',
                'photos' => [
                    [
                        'label' => 'Jl. Jakarta Titik A',
                        'url' => 'https://images.unsplash.com/photo-1547683905-f686c993aae5?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'label' => 'Lorong Masuk RT 03',
                        'url' => 'https://images.unsplash.com/photo-1509198397868-475647b2a1e5?auto=format&fit=crop&w=800&q=80',
                    ],
                ],
                'mapArea' => 'Tuminting Lk. 3',
                'assignedTeam' => null,
            ],
            [
                'id' => 'LP-8839',
                'incidentCode' => 'INC-2026-0520-03',
                'title' => 'Tanah Longsor Akses Jalan',
                'category' => 'Tanah Longsor',
                'subCategory' => 'Longsor Tebing',
                'severity' => 'SEDANG',
                'severityLabel' => 'DARURAT SEDANG',
                'waterLevel' => 'Material 2.5m',
                'reporterName' => 'Grace Karundeng',
                'plottingReporterName' => 'Grace Karundeng',
                'phone' => '0813-4012-7781',
                'otpVerified' => true,
                'locationShort' => 'Jl. Raya Sea, Km 4',
                'locationHeadline' => 'Jl. Raya Sea Km 4, Malalayang',
                'locationDetail' => 'Kec. Malalayang',
                'locationFull' => 'Jl. Raya Sea, Kec. Malalayang (Material tanah menutup separuh badan jalan)',
                'coordinates' => '1.4512° N, 124.8190° E',
                'geotagValid' => true,
                'status' => 'diverifikasi',
                'statusLabel' => 'Diverifikasi',
                'dashboardBadge' => 'Diverifikasi',
                'timeEntered' => 'Hari ini, 13:05 WITA',
                'incidentTimestamp' => '20 Mei 2026, 08:40 WITA (1 jam lalu)',
                'relativeTime' => '1 jam lalu',
                'isUrgent' => false,
                'description' => 'Material tanah tebing dan pepohonan menutup separuh badan jalan utama Jl. Raya Sea pasca hujan lebat. Lalu lintas tersendat satu arah dan membutuhkan alat berat mini / gergaji mesin.',
                'thumbnail' => 'https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?auto=format&fit=crop&w=600&q=80',
                'photos' => [
                    [
                        'label' => 'Tebing Jalan Raya Sea',
                        'url' => 'https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'label' => 'Bahu Jalan Tertutup',
                        'url' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=800&q=80',
                    ],
                ],
                'mapArea' => 'Malalayang Satu',
                'assignedTeam' => null,
            ],
            [
                'id' => 'LP-8834',
                'incidentCode' => 'INC-2026-0520-02',
                'title' => 'Pohon Tumbang & Kabel Listrik',
                'category' => 'Pohon Tumbang / Angin',
                'subCategory' => 'Angin Kencang',
                'severity' => 'SEDANG',
                'severityLabel' => 'DARURAT SEDANG',
                'waterLevel' => '-',
                'reporterName' => 'Frans Sumampouw',
                'plottingReporterName' => 'Frans Sumampouw',
                'phone' => '0852-5611-3390',
                'otpVerified' => true,
                'locationShort' => 'Jl. Balai Kota No. 12',
                'locationHeadline' => 'Jl. Balai Kota No. 12, Tikala',
                'locationDetail' => 'Kec. Tikala',
                'locationFull' => 'Jl. Balai Kota, Tikala (Pembersihan dahan bersama regu PLN)',
                'coordinates' => '1.4848° N, 124.8542° E',
                'geotagValid' => true,
                'status' => 'ditangani',
                'statusLabel' => 'Ditangani',
                'dashboardBadge' => 'Ditangani TRC Alfa',
                'timeEntered' => 'Hari ini, 11:45 WITA',
                'incidentTimestamp' => '20 Mei 2026, 07:35 WITA (3 jam lalu)',
                'relativeTime' => '3 jam lalu',
                'isUrgent' => false,
                'description' => 'Pohon mahoni berdiameter 60cm tumbang melintang di jalan dekat kantor pemerintahan dan menimpa jaringan kabel udara. Regu TRC Alfa sedang melakukan pemotongan batang.',
                'thumbnail' => 'https://images.unsplash.com/photo-1527482797697-8795b05a13fe?auto=format&fit=crop&w=600&q=80',
                'photos' => [
                    [
                        'label' => 'Area Pohon Tumbang',
                        'url' => 'https://images.unsplash.com/photo-1527482797697-8795b05a13fe?auto=format&fit=crop&w=800&q=80',
                    ],
                ],
                'mapArea' => 'Tikala Ares',
                'assignedTeam' => 'TRC Regu Alfa',
            ],
            [
                'id' => 'LP-8812',
                'incidentCode' => 'INC-2026-0519-11',
                'title' => 'Genangan Air Kompleks Stadion Klabat',
                'category' => 'Genangan Luapan',
                'subCategory' => 'Drainase Meluap',
                'severity' => 'RENDAH',
                'severityLabel' => 'SKALA RENDAH',
                'waterLevel' => '25 - 35 cm',
                'reporterName' => 'Debby Mandagi',
                'plottingReporterName' => 'Debby Mandagi',
                'phone' => '0821-8890-1122',
                'otpVerified' => true,
                'locationShort' => 'Kompleks Stadion Klabat',
                'locationHeadline' => 'Kompleks Stadion Klabat, Sario',
                'locationDetail' => 'Kec. Sario',
                'locationFull' => 'Kompleks Stadion Klabat, Kec. Sario (Penyedotan genangan selesai)',
                'coordinates' => '1.4620° N, 124.8395° E',
                'geotagValid' => true,
                'status' => 'selesai',
                'statusLabel' => 'Selesai',
                'dashboardBadge' => 'Selesai',
                'timeEntered' => 'Kemarin, 21:10 WITA',
                'incidentTimestamp' => '19 Mei 2026, 21:10 WITA',
                'relativeTime' => 'Tuntas ditangani',
                'isUrgent' => false,
                'description' => 'Genangan air setinggi 30cm akibat sumbatan saluran drainase di sekitar pintu barat Stadion Klabat. Telah dilakukan penyedotan pompa mobile dan pembersihan sedimen.',
                'thumbnail' => 'https://images.unsplash.com/photo-1509198397868-475647b2a1e5?auto=format&fit=crop&w=600&q=80',
                'photos' => [
                    [
                        'label' => 'Area Stadion Klabat',
                        'url' => 'https://images.unsplash.com/photo-1509198397868-475647b2a1e5?auto=format&fit=crop&w=800&q=80',
                    ],
                ],
                'mapArea' => 'Ranotana / Sario',
                'assignedTeam' => 'TRC Regu Bravo',
            ],
        ];
    }

    public function updateReportStatus(string $id, string $newStatus, ?string $note = null): ?array
    {
        if (preg_match('/^RPT-(\d+)$/', $id, $match)) {
            $report = DisasterReport::find((int) $match[1]);
            if (!$report) return null;
            $newNote = $note ? trim($note) : '';
            $report->update([
                'status' => $newStatus,
                'operator_note' => $newNote === '' ? $report->operator_note : trim(($report->operator_note ? $report->operator_note . "\n\n" : '') . 'Petugas BPBD: ' . $newNote),
            ]);
            return ['id' => $id, 'status' => $newStatus, 'statusLabel' => ucfirst($newStatus)];
        }

        $reports = $this->getReports();
        $labels = [
            'menunggu' => ['statusLabel' => 'Menunggu', 'dashboardBadge' => 'Menunggu Plotting'],
            'diverifikasi' => ['statusLabel' => 'Diverifikasi', 'dashboardBadge' => 'Diverifikasi'],
            'ditangani' => ['statusLabel' => 'Ditangani', 'dashboardBadge' => 'Ditangani TRC Alfa'],
            'selesai' => ['statusLabel' => 'Selesai', 'dashboardBadge' => 'Selesai'],
            'ditolak' => ['statusLabel' => 'Ditolak', 'dashboardBadge' => 'Ditolak'],
        ];

        $updatedReport = null;
        foreach ($reports as &$report) {
            if ($report['id'] === $id) {
                $report['status'] = $newStatus;
                $report['statusLabel'] = $labels[$newStatus]['statusLabel'] ?? ucfirst($newStatus);
                $report['dashboardBadge'] = $labels[$newStatus]['dashboardBadge'] ?? ucfirst($newStatus);
                if ($note) {
                    $report['operatorNote'] = $note;
                }
                $updatedReport = $report;
                break;
            }
        }

        session()->put(self::SESSION_REPORTS_KEY, $reports);
        return $updatedReport;
    }

    public function getPlottingPersonnel(): array
    {
        return [
            [
                'id' => 'off-1',
                'initials' => 'RA',
                'avatarBg' => 'bg-[#2563eb]',
                'name' => 'Rizky Anugrah, S.ST',
                'roleBadge' => 'Koordinator',
                'subtext' => 'NIP: 19880412 201101 1 002',
                'availability' => 'Tersedia',
                'available' => true,
                'selected' => true,
            ],
            [
                'id' => 'off-2',
                'initials' => 'NT',
                'avatarBg' => 'bg-[#263248]',
                'name' => 'Nannael Tumangkeng',
                'roleBadge' => null,
                'subtext' => 'Spesialis Penyelam & Evakuasi Air',
                'availability' => 'Tersedia',
                'available' => true,
                'selected' => true,
            ],
            [
                'id' => 'off-3',
                'initials' => 'FN',
                'avatarBg' => 'bg-[#263248]',
                'name' => 'Fajri Nugraha',
                'roleBadge' => null,
                'subtext' => 'Driver Armada TRC & Logistik',
                'availability' => 'Tersedia',
                'available' => true,
                'selected' => true,
            ],
            [
                'id' => 'off-4',
                'initials' => 'MH',
                'avatarBg' => 'bg-[#263248]',
                'name' => 'Muhammad Haikal',
                'roleBadge' => null,
                'subtext' => 'Tenaga Medis Pertama Lapangan',
                'availability' => 'Tersedia',
                'available' => true,
                'selected' => false,
            ],
            [
                'id' => 'off-5',
                'initials' => 'AS',
                'avatarBg' => 'bg-[#1e293b]',
                'name' => 'Andre Sumampouw',
                'roleBadge' => null,
                'subtext' => 'Operator Komunikasi Radio HT',
                'availability' => 'Izin',
                'available' => false,
                'selected' => false,
            ],
            [
                'id' => 'off-6',
                'initials' => 'RP',
                'avatarBg' => 'bg-[#1e293b]',
                'name' => 'Raka Putra Manopo',
                'roleBadge' => null,
                'subtext' => 'Piket Lapangan Tikala',
                'availability' => 'Sedang Tugas',
                'available' => false,
                'selected' => false,
            ],
        ];
    }

    public function savePlottingAssignment(string $reportId, array $officerIds, ?string $instruction): array
    {
        $this->updateReportStatus($reportId, 'ditangani', $instruction);

        $logs = session()->get(self::SESSION_PLOTTING_LOGS_KEY, [
            [
                'id' => 'DISP-2026-089',
                'reportId' => 'LP-8834',
                'location' => 'Jl. Balai Kota No. 12, Tikala',
                'team' => 'Regu Alfa (4 Personil)',
                'time' => '20 Mei 2026, 07:50 WITA',
                'instruction' => 'Koordinasi pemadaman jalur kabel bersama tim teknis PLN Manado.',
            ],
        ]);

        $newLog = [
            'id' => 'DISP-2026-' . rand(100, 999),
            'reportId' => $reportId,
            'location' => 'Jl. Jakarta, Tuminting Lingkungan III',
            'team' => 'Regu Alfa (' . count($officerIds) . ' Personil)',
            'time' => '20 Mei 2026, ' . date('H:i') . ' WITA',
            'instruction' => $instruction ?: 'Penugasan evakuasi cepat sesuai SOP Pusdalops.',
        ];

        array_unshift($logs, $newLog);
        session()->put(self::SESSION_PLOTTING_LOGS_KEY, $logs);

        return $newLog;
    }

    public function getPlottingLogs(): array
    {
        return session()->get(self::SESSION_PLOTTING_LOGS_KEY, [
            [
                'id' => 'DISP-2026-089',
                'reportId' => 'LP-8834',
                'location' => 'Jl. Balai Kota No. 12, Tikala',
                'team' => 'Regu Alfa (4 Personil)',
                'time' => '20 Mei 2026, 07:50 WITA',
                'instruction' => 'Koordinasi pemadaman jalur kabel bersama tim teknis PLN Manado.',
            ],
            [
                'id' => 'DISP-2026-085',
                'reportId' => 'LP-8812',
                'location' => 'Kompleks Stadion Klabat, Sario',
                'team' => 'Regu Bravo (5 Personil)',
                'time' => '19 Mei 2026, 21:20 WITA',
                'instruction' => 'Kerahkan 2 unit pompa alkon mobile untuk penyedotan drainase barat.',
            ],
        ]);
    }

    public function getLeaves(): array
    {
        if (!session()->has(self::SESSION_LEAVES_KEY)) {
            session()->put(self::SESSION_LEAVES_KEY, $this->getInitialLeaves());
        }

        return session()->get(self::SESSION_LEAVES_KEY, []);
    }

    public function getInitialLeaves(): array
    {
        return [
            [
                'id' => 'IZ-2026-0518',
                'name' => 'Karel Sumilat',
                'nip' => '19880412 201201 1 004',
                'unitShort' => 'TRC Regu Bravo • Danru',
                'unitFull' => 'Komandan Regu (Danru) • TRC Regu Bravo',
                'dashboardRole' => 'Komandan Regu TRC Alfa',
                'dashboardSummary' => 'Diklat SAR Nasional (20 - 22 Mei)',
                'avatarUrl' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=240&q=80',
                'initials' => 'KS',
                'typeBadge' => 'Dinas Luar (Diklat)',
                'typeShort' => 'Dinas Luar',
                'dateRange' => '20 - 22 Mei 2026',
                'durationDays' => '3 Hari Kerja',
                'durationFull' => '3 Hari (20 - 22 Mei 2026)',
                'attachmentName' => 'Surat_Tugas_BASARNAS.pdf',
                'attachmentShort' => 'Surat_Tugas_BASARNAS...',
                'attachmentSize' => '1.4 MB',
                'attachmentVerified' => 'Terverifikasi Digital',
                'reason' => 'Penugasan Pelatihan Teknis Vertical Rescue & Water Safety Tingkat Lanjutan bersama BASARNAS Sulut di Danau Tondano. Wajib melampirkan laporan pasca-kegiatan.',
                'status' => 'menunggu',
                'statusLabel' => 'Menunggu Review',
            ],
            [
                'id' => 'IZ-2026-0519',
                'name' => 'Grace Mandagi, S.Kom',
                'nip' => '19930719 201703 2 008',
                'unitShort' => 'Pusdalops • Analis GIS',
                'unitFull' => 'Analis GIS & Pemetaan • Pusdalops BPBD',
                'dashboardRole' => 'Analis GIS & Pemetaan',
                'dashboardSummary' => 'Surat Dokter Terlampir (19 - 21 Mei)',
                'avatarUrl' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=240&q=80',
                'initials' => 'GM',
                'typeBadge' => 'Izin Sakit',
                'typeShort' => 'Izin Sakit',
                'dateRange' => '19 - 21 Mei 2026',
                'durationDays' => '2 Hari Kerja',
                'durationFull' => '2 Hari (19 - 21 Mei 2026)',
                'attachmentName' => 'Ket_Dokter_RSUP_Kandou.pdf',
                'attachmentShort' => 'Ket_Dokter_RSUP_Kandou.pdf',
                'attachmentSize' => '980 KB',
                'attachmentVerified' => 'Terverifikasi Digital',
                'reason' => 'Istirahat medis berdasarkan surat keterangan rawat jalan dari RSUP Prof. Dr. R. D. Kandou Manado dikarenakan observasi demam akut.',
                'status' => 'menunggu',
                'statusLabel' => 'Menunggu Review',
            ],
            [
                'id' => 'IZ-2026-0520',
                'name' => 'Denny Wenas',
                'nip' => '19901105 201502 1 003',
                'unitShort' => 'Logistik • Pengemudi Armada',
                'unitFull' => 'Pengemudi Armada • Divisi Logistik',
                'dashboardRole' => 'Logistik • Pengemudi Armada',
                'dashboardSummary' => 'Cuti Tahunan (24 - 28 Mei)',
                'avatarUrl' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=240&q=80',
                'initials' => 'DW',
                'typeBadge' => 'Cuti Tahunan',
                'typeShort' => 'Cuti Tahunan',
                'dateRange' => '24 - 28 Mei 2026',
                'durationDays' => '5 Hari Kerja',
                'durationFull' => '5 Hari (24 - 28 Mei 2026)',
                'attachmentName' => 'Form_Cuti_Tahunan.pdf',
                'attachmentShort' => 'Form_Cuti_Tahunan.pdf',
                'attachmentSize' => '1.1 MB',
                'attachmentVerified' => 'Terverifikasi Digital',
                'reason' => 'Pengajuan hak cuti tahunan semester pertama tahun anggaran 2026 untuk keperluan keluarga di Minahasa Selatan. Tugas pengemudi cadangan telah didelegasikan.',
                'status' => 'disetujui',
                'statusLabel' => 'Disetujui',
            ],
            [
                'id' => 'IZ-2026-0521',
                'name' => 'Vendy Polii',
                'nip' => '19940214 201901 1 011',
                'unitShort' => 'TRC Regu Charlie • Rescue',
                'unitFull' => 'Anggota Rescue • TRC Regu Charlie',
                'dashboardRole' => 'TRC Regu Charlie • Rescue',
                'dashboardSummary' => 'Izin Mendesak (18 Mei)',
                'avatarUrl' => null,
                'initials' => 'VP',
                'typeBadge' => 'Izin Mendesak (Keluarga)',
                'typeShort' => 'Izin Mendesak',
                'dateRange' => '18 Mei 2026',
                'durationDays' => '1 Hari Kerja',
                'durationFull' => '1 Hari (18 Mei 2026)',
                'attachmentName' => 'Suket_Keluarga.pdf',
                'attachmentShort' => 'Suket_Keluarga.pdf',
                'attachmentSize' => '640 KB',
                'attachmentVerified' => 'Lampiran Standar',
                'reason' => 'Izin mendesak mendampingi anggota keluarga inti yang menjalani tindakan operasi darurat di rumah sakit.',
                'status' => 'ditolak',
                'statusLabel' => 'Ditolak',
            ],
        ];
    }

    public function updateLeaveStatus(string $id, string $decision): ?array
    {
        $leaves = $this->getLeaves();
        $updated = null;

        foreach ($leaves as &$leave) {
            if ($leave['id'] === $id) {
                $leave['status'] = $decision; // 'disetujui' | 'ditolak'
                $leave['statusLabel'] = $decision === 'disetujui' ? 'Disetujui' : 'Ditolak';
                $updated = $leave;
                break;
            }
        }

        session()->put(self::SESSION_LEAVES_KEY, $leaves);
        return $updated;
    }

    public function getOfficers(): array
    {
        if (!session()->has(self::SESSION_OFFICERS_KEY)) {
            session()->put(self::SESSION_OFFICERS_KEY, $this->getInitialOfficers());
        }

        return session()->get(self::SESSION_OFFICERS_KEY, []);
    }

    public function getInitialOfficers(): array
    {
        return [
            [
                'slug' => 'karel-sumilat',
                'operatorId' => 'BPBD-MDO-2021-042',
                'initials' => 'KS',
                'name' => 'Karel Sumilat',
                'fullNameWithTitle' => 'Karel Sumilat, S.ST',
                'role' => 'Koordinator TRC Regu Alfa',
                'detailRole' => 'Koordinator Tim Reaksi Cepat (TRC)',
                'operationalPosition' => 'Koordinator Lapangan TRC Sektor Darurat',
                'rank' => 'Penata Muda Tk. I (III/b)',
                'workUnit' => 'Kesiapsiagaan BPBD',
                'mainStation' => 'Posko Induk Komando Tikala (Sektor Manado Timur & Utara)',
                'nip' => '19870412 201101 1 004',
                'detailNip' => '19870412 201201 1 004',
                'nipLines' => ['19870412', '201101 1', '004'],
                'unit' => 'TRC Regu Alfa',
                'unitDotColor' => 'bg-blue-400',
                'phone' => '0812-4456-9901',
                'email' => 'karel.sumilat@bpbd.manadokota.go.id',
                'status' => 'siaga',
                'statusLabel' => 'Siaga',
                'accountStatus' => 'AKTIF',
                'registeredSince' => '14 Maret 2021',
                'lastLogin' => 'Hari ini, 08:15 WITA',
                'totalAssignments' => 42,
                'activeLocationCount' => '1 Lokasi',
                'activeLocationName' => 'Banjir Mahasikok',
                'leaveBalance' => '8 Hari',
                'certifications' => [
                    'Water Rescue BASARNAS',
                    'Medical First Responder (MFR)',
                    'Navigasi Darat & GIS Taktis',
                ],
                'recentAssignments' => [
                    [
                        'id' => '#LP-8842',
                        'title' => 'Banjir Bandang Bailang',
                        'subtitle' => 'Peran: Koordinator Tim Evakuasi Sektor C',
                        'status' => 'Sedang Berjalan',
                        'isOngoing' => true,
                        'iconType' => 'flood',
                    ],
                    [
                        'id' => '#LP-8834',
                        'title' => 'Pembersihan Pohon Tumbang Tikala',
                        'subtitle' => 'Selesai dievakuasi • 19 Mei 2026 (04 jam operasional)',
                        'status' => 'Selesai',
                        'isOngoing' => false,
                        'iconType' => 'tree',
                    ],
                    [
                        'id' => '#LP-8790',
                        'title' => 'Evakuasi Longsor Malalayang',
                        'subtitle' => 'Selesai • 12 Mei 2026 (16 jam operasi gabungan)',
                        'status' => 'Selesai',
                        'isOngoing' => false,
                        'iconType' => 'landslide',
                    ],
                ],
                'latestLeave' => [
                    'id' => 'IZ-2026-0518',
                    'title' => 'Diklat SAR Nasional Lanjutan BASARNAS',
                    'period' => 'Periode: 20 Mei – 22 Mei 2026 (3 Hari Dinas Luar)',
                    'statusLabel' => 'Disetujui (Approved)',
                    'fileName' => 'Surat_Tugas_BASARNAS_Karel_S.pdf',
                    'fileMeta' => '1.4 MB • Disahkan Kabid Kedaruratan',
                ],
            ],
            [
                'slug' => 'rizky-anugrah',
                'operatorId' => 'BPBD-MDO-2021-058',
                'initials' => 'RA',
                'name' => 'Rizky Anugrah',
                'fullNameWithTitle' => 'Rizky Anugrah, S.ST',
                'role' => 'Paramedis Siaga Evakuasi',
                'detailRole' => 'Koordinator Paramedis & Evakuasi Darurat',
                'operationalPosition' => 'Spesialis Medis Lapangan TRC',
                'rank' => 'Penata Muda (III/a)',
                'workUnit' => 'Kedaruratan & Logistik',
                'mainStation' => 'Posko Siaga Malalayang & Boulevard',
                'nip' => '19920815 201602 1 009',
                'detailNip' => '19920815 201602 1 009',
                'nipLines' => ['19920815', '201602 1', '009'],
                'unit' => 'Tim Medis Darurat',
                'unitDotColor' => 'bg-orange-400',
                'phone' => '0852-9988-1244',
                'email' => 'rizky.anugrah@bpbd.manadokota.go.id',
                'status' => 'bertugas',
                'statusLabel' => 'Sedang Bertugas',
                'accountStatus' => 'AKTIF',
                'registeredSince' => '10 Juni 2021',
                'lastLogin' => 'Hari ini, 07:45 WITA',
                'totalAssignments' => 36,
                'activeLocationCount' => '1 Lokasi',
                'activeLocationName' => 'Evakuasi Tuminting',
                'leaveBalance' => '10 Hari',
                'certifications' => [
                    'Basic Trauma Cardiac Life Support (BTCLS)',
                    'Medical First Responder (MFR)',
                ],
                'recentAssignments' => [
                    [
                        'id' => '#LP-8842',
                        'title' => 'Banjir Bandang Bailang',
                        'subtitle' => 'Peran: Medis Lapangan Tim Alfa',
                        'status' => 'Sedang Berjalan',
                        'isOngoing' => true,
                        'iconType' => 'flood',
                    ],
                ],
                'latestLeave' => [
                    'id' => 'IZ-2026-0412',
                    'title' => 'Pelatihan Medis Bencana Regional Sulut',
                    'period' => 'Periode: 10 April – 12 April 2026 (3 Hari Dinas Luar)',
                    'statusLabel' => 'Disetujui (Approved)',
                    'fileName' => 'Surat_Tugas_Medis_Rizky.pdf',
                    'fileMeta' => '1.1 MB • Disahkan Kabid Kedaruratan',
                ],
            ],
            [
                'slug' => 'fajri-nugraha',
                'operatorId' => 'BPBD-MDO-2022-019',
                'initials' => 'FN',
                'name' => 'Fajri Nugraha',
                'fullNameWithTitle' => 'Fajri Nugraha, A.Md',
                'role' => 'Operator Dispatcher & Telemetri',
                'detailRole' => 'Operator Dispatcher & Armada TRC',
                'operationalPosition' => 'Dispatcher Pusdalops & Telemetri Cuaca',
                'rank' => 'Pengatur Tk. I (II/d)',
                'workUnit' => 'Pusdalops Komando',
                'mainStation' => 'Pusat Komando Pusdalops Balai Kota',
                'nip' => '19950322 201801 1 002',
                'detailNip' => '19950322 201801 1 002',
                'nipLines' => ['19950322', '201801 1', '002'],
                'unit' => 'Pusdalops Komando',
                'unitDotColor' => 'bg-blue-400',
                'phone' => '0813-5678-4321',
                'email' => 'fajri.nugraha@bpbd.manadokota.go.id',
                'status' => 'siaga',
                'statusLabel' => 'Siaga',
                'accountStatus' => 'AKTIF',
                'registeredSince' => '05 Januari 2022',
                'lastLogin' => 'Hari ini, 09:10 WITA',
                'totalAssignments' => 29,
                'activeLocationCount' => 'Standby Mako',
                'activeLocationName' => 'Piket Telemetri DAS',
                'leaveBalance' => '9 Hari',
                'certifications' => [
                    'Komunikasi Radio Darurat & ORARI',
                    'Sistem Peringatan Dini Banjir (EWS)',
                ],
                'recentAssignments' => [
                    [
                        'id' => '#LP-8834',
                        'title' => 'Pembersihan Pohon Tumbang Tikala',
                        'subtitle' => 'Selesai dievakuasi • 19 Mei 2026 (04 jam operasional)',
                        'status' => 'Selesai',
                        'isOngoing' => false,
                        'iconType' => 'tree',
                    ],
                ],
                'latestLeave' => [
                    'id' => 'IZ-2026-0301',
                    'title' => 'Cuti Tahunan Semester I',
                    'period' => 'Periode: 02 Maret – 04 Maret 2026 (3 Hari Kerja)',
                    'statusLabel' => 'Disetujui (Approved)',
                    'fileName' => 'Form_Cuti_Fajri_Nugraha.pdf',
                    'fileMeta' => '850 KB • Disahkan Kasubag Umum',
                ],
            ],
            [
                'slug' => 'meilani-rondonuwu',
                'operatorId' => 'BPBD-MDO-2020-011',
                'initials' => 'MR',
                'name' => 'Meilani Rondonuwu',
                'fullNameWithTitle' => 'Meilani Rondonuwu, S.AP',
                'role' => 'Kepala Gudang Logistik',
                'detailRole' => 'Koordinator Logistik & Dapur Umum',
                'operationalPosition' => 'Kepala Gudang Logistik & Peralatan',
                'rank' => 'Penata (III/c)',
                'workUnit' => 'Logistik & Peralatan',
                'mainStation' => 'Depo Logistik BPBD Paniki',
                'nip' => '19910604 201402 2 005',
                'detailNip' => '19910604 201402 2 005',
                'nipLines' => ['19910604', '201402 2', '005'],
                'unit' => 'Regu Logistik & Sarpras',
                'unitDotColor' => 'bg-slate-200',
                'phone' => '0821-9012-3488',
                'email' => 'meilani.rondonuwu@bpbd.manadokota.go.id',
                'status' => 'cuti',
                'statusLabel' => 'Cuti Sakit',
                'accountStatus' => 'AKTIF',
                'registeredSince' => '18 Agustus 2020',
                'lastLogin' => 'Kemarin, 16:20 WITA',
                'totalAssignments' => 51,
                'activeLocationCount' => 'Izin Medis',
                'activeLocationName' => 'Pemulihan Rawat Jalan',
                'leaveBalance' => '6 Hari',
                'certifications' => [
                    'Manajemen Logistik Bencana BNPB',
                    'Dapur Umum Lapangan',
                ],
                'recentAssignments' => [
                    [
                        'id' => '#LP-8790',
                        'title' => 'Distribusi Logistik Pengungsi Bailang',
                        'subtitle' => 'Selesai • 12 Mei 2026 (12 jam operasi)',
                        'status' => 'Selesai',
                        'isOngoing' => false,
                        'iconType' => 'flood',
                    ],
                ],
                'latestLeave' => [
                    'id' => 'IZ-2026-0515',
                    'title' => 'Izin Sakit Rawat Jalan',
                    'period' => 'Periode: 19 Mei – 21 Mei 2026 (3 Hari Kerja)',
                    'statusLabel' => 'Disetujui (Approved)',
                    'fileName' => 'Suket_Medis_Meilani.pdf',
                    'fileMeta' => '920 KB • Disahkan Kasubag Kepegawaian',
                ],
            ],
            [
                'slug' => 'donald-polii',
                'operatorId' => 'BPBD-MDO-2019-007',
                'initials' => 'DP',
                'name' => 'Donald Polii',
                'fullNameWithTitle' => 'Donald Polii, S.Sos',
                'role' => 'Komandan Regu Bravo',
                'detailRole' => 'Komandan Tim Reaksi Cepat Regu Bravo',
                'operationalPosition' => 'Danru Lapangan TRC Bravo',
                'rank' => 'Penata Muda Tk. I (III/b)',
                'workUnit' => 'Kedaruratan BPBD',
                'mainStation' => 'Posko Siaga Sario & Wenang',
                'nip' => '19891110 201203 1 007',
                'detailNip' => '19891110 201203 1 007',
                'nipLines' => ['19891110', '201203 1', '007'],
                'unit' => 'TRC Regu Bravo',
                'unitDotColor' => 'bg-orange-400',
                'phone' => '0811-4320-9988',
                'email' => 'donald.polii@bpbd.manadokota.go.id',
                'status' => 'bertugas',
                'statusLabel' => 'Sedang Bertugas',
                'accountStatus' => 'AKTIF',
                'registeredSince' => '02 Februari 2019',
                'lastLogin' => 'Hari ini, 06:30 WITA',
                'totalAssignments' => 64,
                'activeLocationCount' => '1 Lokasi',
                'activeLocationName' => 'Patroli DAS Tondano',
                'leaveBalance' => '7 Hari',
                'certifications' => [
                    'Jungle & Urban SAR BASARNAS',
                    'Incident Command System (ICS)',
                ],
                'recentAssignments' => [
                    [
                        'id' => '#LP-8812',
                        'title' => 'Penyedotan Genangan Stadion Klabat',
                        'subtitle' => 'Selesai • 19 Mei 2026 (05 jam operasional)',
                        'status' => 'Selesai',
                        'isOngoing' => false,
                        'iconType' => 'flood',
                    ],
                ],
                'latestLeave' => [
                    'id' => 'IZ-2026-0210',
                    'title' => 'Diklat Komandan Regu BNPB',
                    'period' => 'Periode: 14 Februari – 18 Februari 2026 (5 Hari Dinas Luar)',
                    'statusLabel' => 'Disetujui (Approved)',
                    'fileName' => 'Surat_Tugas_BNPB_Donald.pdf',
                    'fileMeta' => '1.6 MB • Disahkan Kepala Pelaksana BPBD',
                ],
            ],
        ];
    }

    public function getOfficerBySlug(string $slug): ?array
    {
        foreach ($this->getOfficers() as $officer) {
            if ($officer['slug'] === $slug) {
                return $officer;
            }
        }

        return $this->getOfficers()[0] ?? null;
    }

    public function updateOfficer(string $slug, array $payload): ?array
    {
        $officers = $this->getOfficers();
        $updated = null;

        foreach ($officers as &$officer) {
            if ($officer['slug'] === $slug) {
                $officer['fullNameWithTitle'] = $payload['fullNameWithTitle'] ?? $officer['fullNameWithTitle'];
                $officer['name'] = preg_replace('/,.*$/', '', $officer['fullNameWithTitle']);
                $officer['phone'] = $payload['phone'] ?? $officer['phone'];
                $officer['unit'] = $payload['unit'] ?? $officer['unit'];
                $officer['status'] = $payload['status'] ?? $officer['status'];
                $statusLabels = [
                    'siaga' => 'Siaga',
                    'bertugas' => 'Sedang Bertugas',
                    'cuti' => 'Cuti Sakit',
                ];
                $officer['statusLabel'] = $statusLabels[$officer['status']] ?? 'Siaga';
                $updated = $officer;
                break;
            }
        }

        session()->put(self::SESSION_OFFICERS_KEY, $officers);
        return $updated;
    }
}
