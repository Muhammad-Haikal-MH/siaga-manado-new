<?php

namespace App\Services;

use App\Models\DisasterReport;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CitizenReportService
{
    public function forUser(User $user): array
    {
        return DisasterReport::query()->with(['user', 'photos'])->whereBelongsTo($user)->latest()->get()
            ->map(fn (DisasterReport $report) => $this->toViewData($report))->all();
    }

    public function create(array $data, User $user, array $photos): array
    {
        $hashes = array_map(fn (UploadedFile $photo) => hash_file('sha256', $photo->getRealPath()), $photos);
        if (count($hashes) !== count(array_unique($hashes))) {
            throw ValidationException::withMessages(['photos' => 'Ada foto yang sama. Pilih foto yang berbeda untuk setiap lampiran.']);
        }

        $storedPaths = [];
        try {
            $report = DB::transaction(function () use ($data, $user, $photos, $hashes, &$storedPaths) {
                $firstPath = $photos[0]->store('reports', 'public');
                $storedPaths[] = $firstPath;
                $report = DisasterReport::create([
                'user_id' => $user->id,
                'phone' => $data['phone'],
                'disaster_type' => $data['disaster_type'],
                'incident_date' => $data['incident_date'],
                'incident_time' => $data['incident_time'],
                'location' => trim($data['location']),
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'description' => trim($data['description']),
                'photo_path' => $firstPath,
                'status' => 'menunggu',
                ]);
                foreach ($photos as $index => $photo) {
                    $path = $index === 0 ? $firstPath : $photo->store('reports', 'public');
                    if ($index > 0) $storedPaths[] = $path;
                    $report->photos()->create([
                        'path' => $path,
                        'original_name' => $photo->getClientOriginalName(),
                        'sha256' => $hashes[$index],
                    ]);
                }
                return $report;
            });
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($storedPaths);
            throw $exception;
        }

        return $this->toViewData($report);
    }

    public function toViewData(DisasterReport $report): array
    {
        $report->loadMissing('user');
        $url = Storage::disk('public')->url($report->photo_path);
        $date = $report->incident_date->locale('id')->translatedFormat('j F Y');
        $coords = sprintf('%.4f° N, %.4f° E', $report->latitude, $report->longitude);
        $mediaList = $report->photos->map(fn ($photo) => [
            'type' => 'image',
            'url' => Storage::disk('public')->url($photo->path),
            'name' => $photo->original_name,
            'size' => '',
        ])->all();
        if (!$mediaList) {
            $mediaList = [['type' => 'image', 'url' => $url, 'name' => basename($report->photo_path), 'size' => '']];
        }

        return [
            'id' => 'RPT-' . str_pad((string) $report->id, 6, '0', STR_PAD_LEFT),
            'title' => 'Laporan ' . $report->disaster_type . ' di ' . (explode(',', $report->location)[0]),
            'reporterId' => (string) $report->user_id,
            'reporterName' => $report->user->name,
            'phone' => $report->phone,
            'disasterType' => $report->disaster_type,
            'disasterCategoryLabel' => $report->disaster_type,
            'incidentDate' => $report->incident_date->toDateString(),
            'incidentTime' => substr($report->incident_time, 0, 5),
            'createdAt' => $report->created_at->toDateTimeString(),
            'displayDate' => $date,
            'location' => $report->location,
            'district' => 'Manado',
            'latitude' => (float) $report->latitude,
            'longitude' => (float) $report->longitude,
            'coordinates' => $coords,
            'description' => $report->description,
            'photoUrl' => $url,
            'photoName' => basename($report->photo_path),
            'photoSize' => '',
            'mediaList' => $mediaList,
            'status' => $report->status,
            'operatorNote' => $report->operator_note,
        ];
    }
}
