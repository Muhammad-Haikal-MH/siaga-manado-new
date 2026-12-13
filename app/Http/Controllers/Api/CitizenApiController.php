<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCitizenReportRequest;
use App\Http\Requests\UpdateCitizenProfileRequest;
use App\Models\CitizenFeedback;
use App\Models\DisasterReport;
use App\Services\AuthMockService;
use App\Services\CitizenReportService;
use App\Services\MitigationMockService;
use App\Services\NewsMockService;
use App\Services\ReportMockService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CitizenApiController extends Controller
{
    public function __construct(
        private CitizenReportService $reports,
        private ReportMockService $reportTypes,
        private NewsMockService $news,
        private MitigationMockService $mitigations,
        private AuthMockService $profiles,
    ) {}

    public function disasterTypes(): JsonResponse
    {
        return response()->json(['data' => $this->reportTypes->getDisasterTypes()]);
    }

    public function newsIndex(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:100'],
        ]);
        return response()->json(['data' => $this->news->getPublishedNews($filters['q'] ?? '', $filters['kategori'] ?? 'Semua Berita')]);
    }

    public function newsShow(string $slug): JsonResponse
    {
        $article = $this->news->getNewsBySlug($slug);
        abort_unless($article, 404, 'Berita tidak ditemukan.');
        return response()->json(['data' => $article]);
    }

    public function mitigationIndex(): JsonResponse
    {
        return response()->json(['data' => $this->mitigations->getPublishedMitigations()]);
    }

    public function mitigationShow(string $slug): JsonResponse
    {
        $item = $this->mitigations->getMitigationBySlug($slug);
        abort_unless($item, 404, 'Panduan mitigasi tidak ditemukan.');
        return response()->json(['data' => $item]);
    }

    public function reportIndex(Request $request): JsonResponse
    {
        return response()->json(['data' => $this->reports->forUser($request->user())]);
    }

    public function reportShow(Request $request, string $id): JsonResponse
    {
        abort_unless(preg_match('/^RPT-(\d+)$/', $id, $match), 404);
        $report = DisasterReport::with(['user', 'photos'])
            ->where('user_id', $request->user()->id)->findOrFail((int) $match[1]);
        return response()->json(['data' => $this->reports->toViewData($report)]);
    }

    public function reportStore(StoreCitizenReportRequest $request): JsonResponse
    {
        $report = $this->reports->create($request->validated(), $request->user(), $request->file('photos'));
        return response()->json(['message' => 'Laporan berhasil dikirim.', 'data' => $report], 201);
    }

    public function feedbackStore(Request $request): JsonResponse
    {
        $data = $request->validate(['message' => ['required', 'string', 'min:5', 'max:500']]);
        $feedback = CitizenFeedback::create([
            'user_id' => $request->user()->id,
            'message' => trim($data['message']),
        ]);
        return response()->json(['message' => 'Feedback berhasil dikirim.', 'data' => [
            'id' => $feedback->id,
            'message' => $feedback->message,
            'created_at' => $feedback->created_at->toIso8601String(),
        ]], 201);
    }

    public function updateProfile(UpdateCitizenProfileRequest $request): JsonResponse
    {
        $this->profiles->updateProfile($request->validated(), $request->user());
        return response()->json(['message' => 'Profil berhasil diperbarui.', 'user' => app(ApiAuthController::class)->userData($request->user()->fresh())]);
    }
}
