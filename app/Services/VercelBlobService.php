<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class VercelBlobService
{
    private ?string $token;
    private ?string $storeHost;

    public function __construct()
    {
        $this->token = config('services.vercel-blob.token') ?: env('BLOB_READ_WRITE_TOKEN');
        $storeId = config('services.vercel-blob.store_id') ?: env('BLOB_STORE_ID');
        $this->storeHost = $storeId ? str_replace('store_', '', $storeId) : null;
    }

    public function isAvailable(): bool
    {
        return $this->token && $this->storeHost;
    }

    public function upload(string $directory, UploadedFile $file): string
    {
        $ext = strtolower((string) $file->getClientOriginalExtension());
        $ext = preg_match('/^[a-z0-9]{1,8}$/', $ext) ? $ext : 'bin';
        $filename = trim($directory, '/') . '/' . Str::uuid() . '.' . $ext;

        $contents = file_get_contents($file->getPathname());

        $url = "https://{$this->storeHost}.public.blob.vercel-storage.com/{$filename}";

        Http::withToken($this->token)
            ->withBody($contents, $file->getMimeType() ?: 'text/csv')
            ->put($url);

        return $filename;
    }

    public function delete(string $filename): void
    {
        $filename = ltrim($filename, '/');
        if ($filename === '' || str_contains($filename, '..')) {
            return;
        }

        $url = "https://{$this->storeHost}.public.blob.vercel-storage.com/{$filename}";

        Http::withToken($this->token)->delete($url);
    }

    public function url(string $filename): string
    {
        return "https://{$this->storeHost}.public.blob.vercel-storage.com/{$filename}";
    }
}
