<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Services\QuranProxyService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use ZipArchive;


class QuranProxyController extends Controller
{
    public function __construct(
        protected QuranProxyService $quranProxyService
    ) {}

    public function mushafs(): JsonResponse
    {
        try {
            $data = $this->quranProxyService->getMushafs();

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil daftar mushaf',
                'data' => $data,
            ]);
        } catch (RequestException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil daftar mushaf dari Quranpedia',
                'error' => $this->extractError($e),
            ], $e->response?->status() ?? 500);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function mushafDetail(int|string $id): JsonResponse
    {
        try {
            $data = $this->quranProxyService->getMushafDetail($id);

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil detail mushaf',
                'data' => $data,
            ]);
        } catch (RequestException $e) {
            return response()->json([
                'success' => false,
                'message' => "Gagal mengambil detail mushaf id {$id} dari Quranpedia",
                'error' => $this->extractError($e),
            ], $e->response?->status() ?? 500);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

public function mushafPage(string $mushaf, int $page)
{
    set_time_limit(0);

    try {
        if (!preg_match('/^[a-zA-Z0-9_-]+$/', $mushaf)) {
            return response()->json([
                'success' => false,
                'message' => 'Nama mushaf tidak valid',
            ], 422);
        }

        if ($page < 1 || $page > 604) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor halaman tidak valid',
            ], 422);
        }

        $baseDir = storage_path("app/quran_mushaf/{$mushaf}");
        $zipPath = storage_path("app/quran_mushaf/{$mushaf}.zip");

        if (!File::exists($baseDir)) {
            File::makeDirectory($baseDir, 0755, true);
        }

        $existingFile = $this->findMushafPageFile($baseDir, $page);

        if ($existingFile !== null) {
            return response()->file($existingFile, [
                'Content-Type' => str_ends_with($existingFile, '.svg')
                    ? 'image/svg+xml'
                    : 'image/png',
                'Cache-Control' => 'public, max-age=604800',
            ]);
        }

        if (!File::exists($zipPath)) {
            $zipUrl = "https://quranpedia.net/api-quran-svg/{$mushaf}.zip";

            $response = Http::timeout(300)
                ->withOptions([
                    'verify' => false,
                ])
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0',
                    'Accept' => 'application/zip,application/octet-stream,*/*',
                ])
                ->get($zipUrl)
                ->throw();

            File::put($zipPath, $response->body());
        }

        $zip = new ZipArchive();

        if ($zip->open($zipPath) !== true) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuka file ZIP mushaf',
            ], 500);
        }

        $zip->extractTo($baseDir);
        $zip->close();

        $extractedFile = $this->findMushafPageFile($baseDir, $page);

        if ($extractedFile !== null) {
            return response()->file($extractedFile, [
                'Content-Type' => str_ends_with($extractedFile, '.svg')
                    ? 'image/svg+xml'
                    : 'image/png',
                'Cache-Control' => 'public, max-age=604800',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => "Halaman {$page} tidak ditemukan",
        ], 404);
    } catch (\Throwable $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengambil halaman mushaf',
            'error' => $e->getMessage(),
        ], 500);
    }
}

private function findMushafPageFile(string $baseDir, int $page): ?string
{
    if (!File::exists($baseDir)) {
        return null;
    }

    foreach (File::allFiles($baseDir) as $file) {
        $extension = strtolower($file->getExtension());

        if (!in_array($extension, ['svg', 'png'])) {
            continue;
        }

        $filename = $file->getFilename();
        $number = (int) preg_replace('/\D/', '', $filename);

        if ($number === $page) {
            return $file->getPathname();
        }
    }

    return null;
}

    protected function extractError(RequestException $e): mixed
    {
        return $e->response?->json() ?? $e->getMessage();
    }


}