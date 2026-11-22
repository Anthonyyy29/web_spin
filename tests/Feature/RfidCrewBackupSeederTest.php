<?php

use App\Models\Crew;
use App\Models\RfidCrew;
use Database\Seeders\RfidCrewBackupSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('seeder backup rfid crew menyimpan 79 data crew beserta kartu rfid-nya', function () {
    $this->seed(RfidCrewBackupSeeder::class);

    expect(Crew::count())->toBe(79)
        ->and(RfidCrew::count())->toBe(79);

    $kartuPertama = RfidCrew::with('crew')->find('1859664257');
    $kartuTerakhir = RfidCrew::with('crew')->find('1553714400');

    expect($kartuPertama?->crew?->name)->toBe('Nurul Afifah Azzahra')
        ->and($kartuPertama?->crew?->role)->toBe('General Manager')
        ->and($kartuTerakhir?->crew?->name)->toBe('Rayya Mahira')
        ->and($kartuTerakhir?->crew?->role)->toBe('Web Development');
});

test('seeder backup rfid crew aman dijalankan dua kali tanpa duplikat', function () {
    $this->seed(RfidCrewBackupSeeder::class);
    $this->seed(RfidCrewBackupSeeder::class);

    expect(Crew::count())->toBe(79)
        ->and(RfidCrew::count())->toBe(79);
});
