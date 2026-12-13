<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Services\ReportMockService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;

class StoreCitizenReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(User::ROLE_MASYARAKAT) ?? false;
    }

    public function rules(): array
    {
        return [
            'phone' => ['required', 'regex:/^[0-9+]{10,15}$/'],
            'disaster_type' => ['required', Rule::in(array_column(app(ReportMockService::class)->getDisasterTypes(), 'id'))],
            'incident_date' => ['required', 'date', 'before_or_equal:' . now('Asia/Makassar')->toDateString()],
            'incident_time' => ['required', 'date_format:H:i'],
            'location' => ['required', 'string', 'min:8', 'max:250'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'description' => ['required', 'string', 'min:15', 'max:500'],
            'photos' => ['required', 'array', 'min:1', 'max:10', function ($attribute, $files, $fail) {
                if (is_array($files) && array_sum(array_map(fn ($file) => $file instanceof UploadedFile ? $file->getSize() : 0, $files)) > 30 * 1024 * 1024) {
                    $fail('Total ukuran foto maksimal 30 MB.');
                }
            }],
            'photos.*' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.required' => 'Nomor telepon wajib diisi untuk koordinasi petugas darurat.',
            'phone.regex' => 'Nomor telepon harus 10 sampai 15 digit.',
            'disaster_type.required' => 'Jenis bencana wajib dipilih.',
            'incident_date.required' => 'Tanggal kejadian wajib diisi.',
            'incident_date.before_or_equal' => 'Tanggal kejadian tidak boleh di masa depan.',
            'location.required' => 'Lokasi kejadian wajib diisi.',
            'location.min' => 'Tuliskan lokasi lebih spesifik, minimal 8 karakter.',
            'description.required' => 'Deskripsi kejadian wajib diisi.',
            'description.min' => 'Deskripsi minimal 15 karakter.',
            'description.max' => 'Deskripsi maksimal 500 karakter.',
            'photos.required' => 'Foto kejadian wajib diunggah.',
            'photos.max' => 'Maksimal 10 foto untuk setiap laporan.',
            'photos.*.mimes' => 'Gunakan foto JPG, PNG, atau WEBP.',
            'photos.*.max' => 'Ukuran tiap foto maksimal 5 MB.',
        ];
    }
}
