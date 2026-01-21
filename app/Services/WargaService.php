<?php

namespace App\Services;

use App\Models\Warga;
use App\Models\ActivityLog;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\WargaExport;
use App\Imports\WargaImport;

class WargaService
{
    /**
     * Handle photo upload from either base64 or file upload.
     *
     * @param  string|UploadedFile|null  $photo
     * @param  Warga|null  $existingWarga  Existing warga for update operations
     * @return string|null  The relative path to the uploaded photo
     */
    public function handlePhotoUpload(mixed $photo, ?Warga $existingWarga = null): ?string
    {
        // Delete old photo if updating
        if ($existingWarga) {
            $this->deletePhoto($existingWarga->foto);
        }

        // Handle base64 encoded image (from cropper)
        if (is_string($photo) && str_starts_with($photo, 'data:image')) {
            return $this->uploadBase64Photo($photo);
        }

        // Handle traditional file upload
        if ($photo instanceof UploadedFile) {
            return $this->uploadFilePhoto($photo);
        }

        return null;
    }

    /**
     * Upload a base64 encoded photo.
     */
    protected function uploadBase64Photo(string $base64Image): string
    {
        $this->ensureUploadDirectoryExists();

        $imageData = explode(',', $base64Image)[1];
        $imageData = base64_decode($imageData);
        $filename = 'warga_' . time() . '_' . uniqid() . '.jpg';
        $path = public_path('uploads/warga/' . $filename);

        file_put_contents($path, $imageData);

        return 'warga/' . $filename;
    }

    /**
     * Upload a file photo.
     */
    protected function uploadFilePhoto(UploadedFile $file): string
    {
        $this->ensureUploadDirectoryExists();

        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/warga'), $filename);

        return 'warga/' . $filename;
    }

    /**
     * Delete a photo from storage.
     */
    public function deletePhoto(?string $photoPath): bool
    {
        if (!$photoPath) {
            return false;
        }

        $fullPath = public_path('uploads/' . $photoPath);

        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }

        return false;
    }

    /**
     * Ensure the upload directory exists.
     */
    protected function ensureUploadDirectoryExists(): void
    {
        $path = public_path('uploads/warga');

        if (!file_exists($path)) {
            mkdir($path, 0755, true);
        }
    }

    /**
     * Export warga data to Excel.
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportToExcel()
    {
        ActivityLog::log('export', 'Mengekspor data warga ke Excel');

        return Excel::download(new WargaExport, 'data-warga-' . date('Y-m-d') . '.xlsx');
    }

    /**
     * Import warga data from Excel file.
     *
     * @param  UploadedFile  $file
     * @return void
     *
     * @throws \Maatwebsite\Excel\Validators\ValidationException
     */
    public function importFromExcel(UploadedFile $file): void
    {
        Excel::import(new WargaImport, $file);

        ActivityLog::log('import', 'Mengimport data warga dari file Excel');
    }

    /**
     * Create a new warga with photo handling.
     *
     * @param  array  $data  Validated data
     * @param  mixed  $photo  Photo data (base64 or UploadedFile)
     * @return Warga
     */
    public function create(array $data, mixed $photo = null): Warga
    {
        if ($photo) {
            $data['foto'] = $this->handlePhotoUpload($photo);
        }

        $warga = Warga::create($data);

        ActivityLog::logCreate($warga, "Menambahkan data warga: {$warga->nama}");

        return $warga;
    }

    /**
     * Update an existing warga with photo handling.
     *
     * @param  Warga  $warga
     * @param  array  $data  Validated data
     * @param  mixed  $photo  Photo data (base64 or UploadedFile)
     * @return Warga
     */
    public function update(Warga $warga, array $data, mixed $photo = null): Warga
    {
        $oldValues = $warga->toArray();

        if ($photo) {
            $data['foto'] = $this->handlePhotoUpload($photo, $warga);
        }

        $warga->update($data);

        ActivityLog::logUpdate($warga, $oldValues, "Memperbarui data warga: {$warga->nama}");

        return $warga;
    }

    /**
     * Delete a warga and their photo.
     *
     * @param  Warga  $warga
     * @return bool
     */
    public function delete(Warga $warga): bool
    {
        $wargaNama = $warga->nama;

        $this->deletePhoto($warga->foto);

        ActivityLog::logDelete($warga, "Menghapus data warga: {$wargaNama}");

        return $warga->delete();
    }

    /**
     * Bulk delete warga records.
     *
     * @param  array  $ids
     * @return int  Number of deleted records
     */
    public function bulkDelete(array $ids): int
    {
        $wargas = Warga::whereIn('id', $ids)->get();
        $count = 0;

        foreach ($wargas as $warga) {
            $this->delete($warga);
            $count++;
        }

        return $count;
    }
}
