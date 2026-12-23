<?php

namespace App\Http\Controllers\Admin\Absensi;

use App\Http\Controllers\Controller;
use App\Models\AbsensiLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HistoryController extends Controller
{
    public function index(): View
    {
        return view('admin.absensi.history', ['navmenu' => 'History', 'title' => 'History Absensi']);
    }

    public function byUid(string $rfid): JsonResponse
    {
        return response()->json(['status' => 'success', 'data' => $this->history(30, rfid: $rfid)]);
    }

    public function all(): JsonResponse
    {
        return response()->json(['status' => 'success', 'data' => $this->history(jenis: $this->jenis(), tanggal: $this->tanggal())]);
    }

    public function exportExcel(): StreamedResponse
    {
        $rows = $this->history(jenis: $this->jenis(), tanggal: $this->tanggal())->map(fn (AbsensiLog $log): array => [
            $log->tanggal, $log->jam_masuk, $log->rfid_uid, $log->nama, $log->divisi,
            $log->program ?? '-', $log->jam_sesi ?? '-', $log->status,
        ])->all();

        return $this->downloadExcel(
            'History_Absensi_'.now()->format('Ymd_His'),
            ['Tanggal', 'Jam Masuk', 'RFID UID', 'Nama', 'Divisi', 'Program', 'Jam Sesi', 'Status'],
            $rows,
        );
    }

    private function jenis(): string
    {
        return request('jenis') === 'tamu' ? 'tamu' : 'sesi';
    }

    private function tanggal(): ?string
    {
        $tanggal = trim((string) request('tanggal'));

        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) === 1 ? $tanggal : null;
    }

    /**
     * Riwayat absensi; $jenis null memuat sesi dan tamu sekaligus.
     *
     * @return Collection<int, AbsensiLog>
     */
    private function history(int $limit = 200, ?string $rfid = null, ?string $jenis = null, ?string $tanggal = null): Collection
    {
        return AbsensiLog::withCrew()
            ->withSession()
            ->when($jenis === 'sesi', fn ($query) => $query->whereNotNull('absensi_logs.session_id'))
            ->when($jenis === 'tamu', fn ($query) => $query->whereNull('absensi_logs.session_id'))
            ->when($rfid !== null, fn ($query) => $query->where('absensi_logs.rfid_uid', $rfid))
            ->when($tanggal !== null, fn ($query) => $query->whereDate('absensi_logs.tanggal', $tanggal))
            ->orderByDesc('absensi_logs.tanggal')
            ->orderByDesc('absensi_logs.jam_masuk')
            ->when($tanggal === null, fn ($query) => $query->limit($limit))
            ->get();
    }
}
