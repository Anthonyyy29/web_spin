<?php

namespace Database\Seeders;

use App\Models\AbsensiLog;
use App\Models\BroadcastSession;
use App\Models\Content;
use Illuminate\Database\Seeder;

class AbsensiLogBackupSeeder extends Seeder
{
    /**
     * Data cadangan 5 riwayat absensi dari produksi (spintheradiofm.com):
     * 3 log sesi (memiliki program & jam_sesi) dan 2 log tamu (program null).
     *
     * @var list<array{rfid_uid: string, tanggal: string, jam_masuk: string, status: string, program: ?string, jam_sesi: ?string}>
     */
    private const array DATA = [
        ['rfid_uid' => '1547938752', 'tanggal' => '2026-11-20', 'jam_masuk' => '19:59:38', 'status' => 'Hadir', 'program' => 'ERROR (ERA HORROR)', 'jam_sesi' => '19:58:00'],
        ['rfid_uid' => '1551606240', 'tanggal' => '2026-11-21', 'jam_masuk' => '16:51:50', 'status' => 'Hadir', 'program' => null, 'jam_sesi' => null],
        ['rfid_uid' => '1547286496', 'tanggal' => '2026-11-21', 'jam_masuk' => '16:56:26', 'status' => 'Terlambat', 'program' => 'Attenthings', 'jam_sesi' => '16:54:00'],
        ['rfid_uid' => '1860844929', 'tanggal' => '2026-11-21', 'jam_masuk' => '16:58:14', 'status' => 'Hadir', 'program' => 'Attenthings', 'jam_sesi' => '16:57:00'],
        ['rfid_uid' => '1851550593', 'tanggal' => '2026-11-21', 'jam_masuk' => '17:03:49', 'status' => 'Hadir', 'program' => null, 'jam_sesi' => null],
    ];

    /**
     * Isi tabel absensi_logs (dan broadcast_sessions terkait) secara idempoten.
     */
    public function run(): void
    {
        $this->call([RfidCrewBackupSeeder::class, ProgramPodcastSeeder::class]);

        foreach (self::DATA as $item) {
            $sessionId = null;

            if ($item['program'] !== null && $item['jam_sesi'] !== null) {
                $content = Content::firstWhere('title', $item['program']);

                if ($content !== null) {
                    $session = BroadcastSession::firstOrCreate(
                        [
                            'content_id' => $content->id,
                            'tanggal' => $item['tanggal'],
                            'jam_mulai' => $item['jam_sesi'],
                        ],
                        [
                            'jam_selesai' => $item['jam_sesi'],
                        ],
                    );

                    $sessionId = $session->id;
                }
            }

            AbsensiLog::updateOrCreate(
                ['rfid_uid' => $item['rfid_uid'], 'tanggal' => $item['tanggal']],
                [
                    'session_id' => $sessionId,
                    'jam_masuk' => $item['jam_masuk'],
                    'status' => $item['status'],
                ],
            );
        }
    }
}
