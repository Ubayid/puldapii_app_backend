<?php

namespace App\Http\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class QuranProxyService
{
    protected string $baseUrl = 'https://api.quranpedia.net/v1';

    public function getMushafs(): array
    {
        return Http::timeout(30)
            ->acceptJson()
            ->get("{$this->baseUrl}/mushafs")
            ->throw()
            ->json();
    }

    public function getMushafDetail(int|string $id): array
    {
        return Http::timeout(60)
            ->acceptJson()
            ->get("{$this->baseUrl}/mushafs/{$id}")
            ->throw()
            ->json();
    }

    public function getMushafZip(string $filename): Response
    {
        return Http::timeout(120)
            ->withHeaders([
                'Accept' => 'application/zip, application/octet-stream, */*',
            ])
            ->get("https://quranpedia.net/api-quran-svg/{$filename}")
            ->throw();
    }
}