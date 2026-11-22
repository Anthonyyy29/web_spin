<?php

use App\Models\AbsensiLog;
use Database\Seeders\AbsensiLogBackupSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('seeder backup riwayat absensi menyimpan 3 log sesi dan 2 log tamu', function () {
    $this->seed(AbsensiLogBackupSeeder::class);

    expect(AbsensiLog::count())->toBe(5)
        ->and(AbsensiLog::whereNotNull('session_id')->count())->toBe(3)
        ->and(AbsensiLog::whereNull('session_id')->count())->toBe(2);

    $terlambat = AbsensiLog::withCrew()->withSession()->where('absensi_logs.rfid_uid', '1547286496')->first();

    expect($terlambat?->nama)->toBe('Satriani')
        ->and($terlambat?->divisi)->toBe('Human Resource')
        ->and($terlambat?->program)->toBe('Attenthings')
        ->and($terlambat?->jam_sesi)->toBe('16:54:00')
        ->and($terlambat?->status)->toBe('Terlambat')
        ->and($terlambat?->jam_masuk)->toBe('16:56:26');
});

test('seeder backup riwayat absensi aman dijalankan dua kali tanpa duplikat', function () {
    $this->seed(AbsensiLogBackupSeeder::class);
    $this->seed(AbsensiLogBackupSeeder::class);

    expect(AbsensiLog::count())->toBe(5);
});
