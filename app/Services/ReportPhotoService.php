<?php

namespace App\Services;

use App\Models\Report;
use App\Models\ReportAttachment;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/** Stores photos for staff updates. Photos live in storage/, the database keeps only the path. */
class ReportPhotoService
{
    public const MAX_FILES = 5;
    public const MAX_KB    = 5120; // 5 MB

    public static function rules(): array
    {
        return [
            'photos'   => ['nullable', 'array', 'max:'.self::MAX_FILES],
            'photos.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.self::MAX_KB],
        ];
    }

    public static function messages(): array
    {
        return [
            'photos.max'        => 'You can attach up to '.self::MAX_FILES.' photos.',
            'photos.*.image'    => 'Each file must be a photo.',
            'photos.*.mimes'    => 'Photos must be JPG, PNG or WebP.',
            'photos.*.max'      => 'Each photo must be 5 MB or smaller.',
            'photos.*.uploaded' => 'A photo could not be uploaded. It may be too large.',
        ];
    }

    public function store(Report $report, ?array $files, User $user, string $stage): int
    {
        $count = 0;

        logger()->info('Staff photo upload', ['stage' => $stage, 'files' => is_array($files) ? count($files) : 0]);

        foreach ($files ?? [] as $photo) {
            if (! $photo instanceof UploadedFile) {
                continue;
            }

            $mime = $photo->getMimeType() ?? 'image/jpeg';
            $size = $photo->getSize();
            $name = Str::limit($photo->getClientOriginalName(), 250, '');
            $path = $photo->store("reports/{$report->id}", 'public');

            ReportAttachment::create([
                'report_id'     => $report->id,
                'uploaded_by'   => $user->id,
                'stage'         => $stage,
                'file_path'     => $path,
                'original_name' => $name,
                'mime_type'     => $mime,
                'size'          => $size,
            ]);

            $count++;
        }

        return $count;
    }
}
