<?php

namespace App\Http\Controllers;

use App\Services\BpbdMockService;
use Illuminate\Http\Request;

class BpbdAdminController extends Controller
{
    public function __construct(
        private BpbdMockService $bpbdService
    ) {
    }

    /**
     * 1. Dashboard Utama Pusdalops SiagaManado
     */
    public function dashboard()
    {
        $operator = $this->bpbdService->getOperatorProfile();
        $reports = array_slice($this->bpbdService->getReports(), 0, 3);
        $leaves = array_slice($this->bpbdService->getLeaves(), 0, 2);

        return view('bpbd.dashboard', [
            'operator' => $operator,
            'reports' => $reports,
            'leaves' => $leaves,
        ]);
    }

    /**
     * 2. Halaman Mengubah Status Laporan / Laporan Bencana
     */
    public function reports(Request $request)
    {
        $operator = $this->bpbdService->getOperatorProfile();
        $allReports = $this->bpbdService->getReports();
        $statusFilter = $request->query('status', 'semua');
        $search = trim($request->query('q', ''));

        $filteredReports = array_values(array_filter($allReports, function ($r) use ($statusFilter, $search) {
            $matchStatus = $statusFilter === 'semua' || $r['status'] === $statusFilter;
            $matchSearch = $search === ''
                || stripos($r['id'], $search) !== false
                || stripos($r['reporterName'], $search) !== false
                || stripos($r['locationShort'], $search) !== false
                || stripos($r['category'], $search) !== false;
            return $matchStatus && $matchSearch;
        }));

        return view('bpbd.reports', [
            'operator' => $operator,
            'reports' => $filteredReports,
            'allReports' => $allReports,
            'statusFilter' => $statusFilter,
            'search' => $search,
        ]);
    }

    /**
     * Action: Ubah Status Laporan
     */
    public function updateReportStatus(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:menunggu,diverifikasi,ditangani,selesai,ditolak'],
            'note' => ['nullable', 'string', 'max:300'],
        ]);

        $updated = $this->bpbdService->updateReportStatus(
            $id,
            $validated['status'],
            $validated['note'] ?? null
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Status laporan ' . $id . ' berhasil diperbarui menjadi ' . ($updated['statusLabel'] ?? $validated['status']),
                'report' => $updated,
            ]);
        }

        return redirect()->back()->with('bpbd_toast', 'Status laporan ' . $id . ' berhasil diperbarui menjadi ' . ($updated['statusLabel'] ?? $validated['status']) . '.');
    }

    /**
     * 3. Halaman Memplotting Petugas & Penugasan Cepat
     */
    public function plotting(Request $request)
    {
        $operator = $this->bpbdService->getOperatorProfile();
        $reports = $this->bpbdService->getReports();
        $reportId = $request->query('laporan', 'LP-8842');

        $selectedReport = $reports[0];
        foreach ($reports as $r) {
            if ($r['id'] === $reportId) {
                $selectedReport = $r;
                break;
            }
        }

        $personnel = $this->bpbdService->getPlottingPersonnel();
        $plottingLogs = $this->bpbdService->getPlottingLogs();

        return view('bpbd.plotting', [
            'operator' => $operator,
            'report' => $selectedReport,
            'reports' => $reports,
            'personnel' => $personnel,
            'plottingLogs' => $plottingLogs,
        ]);
    }

    /**
     * Action: Simpan Plotting Petugas
     */
    public function storePlotting(Request $request)
    {
        $validated = $request->validate([
            'report_id' => ['required', 'string'],
            'officer_ids' => ['required', 'array', 'min:1'],
            'instruction' => ['nullable', 'string', 'max:500'],
        ]);

        $log = $this->bpbdService->savePlottingAssignment(
            $validated['report_id'],
            $validated['officer_ids'],
            $validated['instruction'] ?? null
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Penugasan berhasil dikirim ke Regu Alfa (' . count($validated['officer_ids']) . ' petugas terpilih).',
                'log' => $log,
            ]);
        }

        return redirect()->back()->with('bpbd_toast', 'Penugasan berhasil dikirim ke Regu Alfa (' . count($validated['officer_ids']) . ' petugas terpilih).');
    }

    /**
     * 4. Halaman Memproses Pengajuan Izin Petugas
     */
    public function leaves(Request $request)
    {
        $operator = $this->bpbdService->getOperatorProfile();
        $leaves = $this->bpbdService->getLeaves();
        $selectedId = $request->query('id', $leaves[0]['id'] ?? 'IZ-2026-0518');

        $selectedLeave = $leaves[0] ?? null;
        foreach ($leaves as $item) {
            if ($item['id'] === $selectedId) {
                $selectedLeave = $item;
                break;
            }
        }

        return view('bpbd.leaves', [
            'operator' => $operator,
            'leaves' => $leaves,
            'selectedLeave' => $selectedLeave,
        ]);
    }

    /**
     * Action: Setujui / Tolak Pengajuan Izin
     */
    public function updateLeaveStatus(Request $request, string $id)
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:disetujui,ditolak'],
        ]);

        $updated = $this->bpbdService->updateLeaveStatus($id, $validated['decision']);
        $actionWord = $validated['decision'] === 'disetujui' ? 'disetujui' : 'ditolak';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pengajuan izin ' . ($updated['name'] ?? $id) . ' telah ' . $actionWord . '.',
                'leave' => $updated,
            ]);
        }

        return redirect()->back()->with('bpbd_toast', 'Pengajuan izin ' . ($updated['name'] ?? $id) . ' telah ' . $actionWord . '.');
    }

    /**
     * 5. Halaman Mengelola Akun Petugas
     */
    public function officers()
    {
        $operator = $this->bpbdService->getOperatorProfile();
        $officers = $this->bpbdService->getOfficers();

        return view('bpbd.officers', [
            'operator' => $operator,
            'officers' => $officers,
        ]);
    }

    /**
     * 6. Halaman Detail Akun Petugas (Html -> Body.png)
     */
    public function officerDetail(string $slug)
    {
        $operator = $this->bpbdService->getOperatorProfile();
        $officer = $this->bpbdService->getOfficerBySlug($slug);

        return view('bpbd.officer-detail', [
            'operator' => $operator,
            'officer' => $officer,
        ]);
    }

    /**
     * Action: Update Data Petugas
     */
    public function updateOfficer(Request $request, string $slug)
    {
        $validated = $request->validate([
            'fullNameWithTitle' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'unit' => ['required', 'string', 'max:80'],
            'status' => ['required', 'in:siaga,bertugas,cuti'],
        ]);

        $updated = $this->bpbdService->updateOfficer($slug, $validated);

        return redirect()->back()->with('bpbd_toast', 'Data personil ' . ($updated['fullNameWithTitle'] ?? '') . ' berhasil diperbarui.');
    }
}
