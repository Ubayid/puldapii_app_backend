<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Dakwah;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Http\Services\FirebaseNotificationService;

class SendTodayDakwahNotification extends Command
{
    protected $signature = 'dakwah:notify-today';

    protected $description = 'Mengirim notifikasi kajian yang sedang berlangsung hari ini';

    public function handle(
        FirebaseNotificationService $firebaseNotificationService
    ): int {
        try {
            $now = Carbon::now('Asia/Jakarta');
            $today = $now->toDateString();

            $kajianHariIni = Dakwah::query()
                ->with('ustadz:code,name')
                ->whereDate('date', $today)
                ->orderBy('time')
                ->get();

            if ($kajianHariIni->isEmpty()) {
                $this->info("Tidak ada kajian pada {$today}.");

                return self::SUCCESS;
            }

            $kajianAktif = $kajianHariIni->filter(function (Dakwah $kajian) use ($today, $now) {
                $waktu = $this->parseKajianTime(
                    $today,
                    $kajian->time
                );

                if (!$waktu) {
                    return false;
                }

                /*
                 * Notifikasi dianggap aktif mulai 30 menit sebelum kajian
                 * sampai jam kajian selesai.
                 */
               	$startOfDay = Carbon::parse(
    				$today,
    				'Asia/Jakarta'
				)->startOfDay();

				return $now->between(
    				$startOfDay,
    				$waktu['end'],
    				true
				);
  
            })->values();

            if ($kajianAktif->isEmpty()) {
                $this->info(
                    'Belum ada kajian yang masuk waktu notifikasi atau semua kajian sudah selesai.'
                );

                return self::SUCCESS;
            }
        
        	$sentCount = 0;

            foreach ($kajianAktif as $kajian) {
                $waktu = $this->parseKajianTime(
                    $today,
                    $kajian->time
                );
            
            	$cacheKey = 'dakwah_ongoing_notification_' . $kajian->id . '_' . $today;
				if (Cache::has($cacheKey)) {
   					 continue;
				}

                $title = 'Kajian Hari Ini';
				$ustadzName = $kajian->ustadz?->name ?? '';
				$body = $kajian->title;

				if ($ustadzName !== '') {
    				$body .= ' bersama ' . $ustadzName;
				}

				if (!empty($kajian->time)) {
    				$body .= ' • ' . $kajian->time;
				}

                if (!empty($kajian->location)) {
                    $body .= ' • ' . $kajian->location;
                }

                $firebaseNotificationService->sendToTopic(
                    'kajian',
                    $title,
                    $body,
                    [
                        'type' => 'dakwah_ongoing',
                        'dakwah_id' => (string) $kajian->id,
                        'title' => (string) $kajian->title,
                    	'ustadz_name' => (string) $ustadzName,
                        'time' => (string) $kajian->time,
                        'location' => (string) ($kajian->location ?? ''),
                        'start_at' => $waktu['start']->toIso8601String(),
                        'end_at' => $waktu['end']->toIso8601String(),
                    ]
                );
            
            	Cache::put(
    				$cacheKey,
    				true,
    				$waktu['end']
				);
            
            	$sentCount++;

                Log::info('Notifikasi kajian aktif berhasil dikirim.', [
                    'dakwah_id' => $kajian->id,
                    'start_at' => $waktu['start']->toDateTimeString(),
                    'end_at' => $waktu['end']->toDateTimeString(),
                ]);
            }
        	
        	if ($sentCount === 0) {
    			$this->info(
        			'Semua notifikasi kajian aktif sudah pernah dikirim.'
    			);

    			return self::SUCCESS;
			}

            $this->info(
    			"Notifikasi berhasil dikirim untuk {$sentCount} kajian."
			);

            return self::SUCCESS;
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim notifikasi kajian.', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            $this->error('Gagal mengirim notifikasi: ' . $e->getMessage());

            return self::FAILURE;
        }
    }

    /**
     * Mengubah:
     * 07.45 - 09.54 WIB
     *
     * Menjadi waktu Carbon mulai dan selesai.
     */
    private function parseKajianTime(
        string $date,
        ?string $time
    ): ?array {
        if (empty($time)) {
            return null;
        }

        // Hapus tulisan WIB
        $cleanTime = strtoupper($time);
        $cleanTime = str_replace('WIB', '', $cleanTime);
        $cleanTime = trim($cleanTime);

        // Pisahkan jam mulai dan selesai
        $parts = preg_split('/\s*-\s*/', $cleanTime);

        if (!$parts || count($parts) !== 2) {
            return null;
        }

        $startTime = $this->normalizeTime($parts[0]);
        $endTime = $this->normalizeTime($parts[1]);

        if (!$startTime || !$endTime) {
            return null;
        }

        try {
            $start = Carbon::createFromFormat(
                'Y-m-d H:i',
                "{$date} {$startTime}",
                'Asia/Jakarta'
            );

            $end = Carbon::createFromFormat(
                'Y-m-d H:i',
                "{$date} {$endTime}",
                'Asia/Jakarta'
            );

            /*
             * Mengantisipasi kajian melewati tengah malam.
             * Contoh: 23.00 - 01.00 WIB.
             */
            if ($end->lessThanOrEqualTo($start)) {
                $end->addDay();
            }

            return [
                'start' => $start,
                'end' => $end,
            ];
        } catch (\Throwable $e) {
            Log::warning('Format waktu kajian tidak valid.', [
                'date' => $date,
                'time' => $time,
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Mengubah 07.45 menjadi 07:45.
     */
    private function normalizeTime(string $time): ?string
    {
        $time = trim($time);
        $time = str_replace('.', ':', $time);

        if (!preg_match('/^\d{1,2}:\d{2}$/', $time)) {
            return null;
        }

        [$hour, $minute] = explode(':', $time);

        $hour = (int) $hour;
        $minute = (int) $minute;

        if ($hour < 0 || $hour > 23) {
            return null;
        }

        if ($minute < 0 || $minute > 59) {
            return null;
        }

        return sprintf('%02d:%02d', $hour, $minute);
    }
}