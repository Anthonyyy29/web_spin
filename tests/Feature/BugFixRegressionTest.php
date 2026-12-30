<?php

use App\Models\AbsensiLog;
use App\Models\BroadcastSession;
use App\Models\Content;
use App\Models\Crew;
use App\Models\Episode;
use App\Models\RfidCrew;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('dashboard hr menampilkan pesan kosong bila belum ada absensi dan grafik', function () {
    $this->actingAs(User::factory()->role('hr')->create());

    $this->get('/dashboard')
        ->assertOk()
        ->assertSee('Belum ada absensi hari ini')
        ->assertSee('Belum ada data absensi bulan ini')
        ->assertSee('Belum ada data status bulan ini')
        ->assertSee('Belum ada data trend 7 hari terakhir')
        ->assertDontSee('id="chartDivisi"', false)
        ->assertDontSee('id="chartStatus"', false)
        ->assertDontSee('id="chartTrend"', false);
});

test('halaman hr menampilkan error validasi dari error bag dan menandai menu crew rfid aktif', function () {
    $this->actingAs(User::factory()->role('hr')->create());
    $content = Content::factory()->create();

    $this->from('/dashboard/absensi/sesi')
        ->followingRedirects()
        ->post('/dashboard/absensi/sesi/simpan', [
            'content_id' => $content->id,
            'tanggal' => today()->toDateString(),
            'jam_mulai' => '11:00',
            'jam_selesai' => '10:00',
        ])
        ->assertOk()
        ->assertSee('icon: "error"', false)
        ->assertSee('jam_selesai', false);

    $this->get('/dashboard/absensi/crew')
        ->assertOk()
        ->assertSee('href="/dashboard/absensi/crew" class="nav-link active"', false);
});

test('prevent rapid posts mengembalikan json 429 untuk permintaan json termasuk tap rfid dashboard', function () {
    $this->freezeTime();
    $crew = Crew::factory()->create();
    RfidCrew::factory()->create(['rfid_uid' => 'TAP1', 'crew_id' => $crew->id]);
    RfidCrew::factory()->create(['rfid_uid' => 'TAP2', 'crew_id' => $crew->id]);

    $this->actingAs(User::factory()->role('hr')->create());

    $this->postJson('/dashboard/absensi/tap', ['rfid_uid' => 'TAP1'])
        ->assertOk()
        ->assertJson(['status' => 'success']);

    $this->postJson('/dashboard/absensi/tap', ['rfid_uid' => 'TAP2'])
        ->assertStatus(429)
        ->assertJson(['status' => 'error', 'message' => 'Too many actions']);
});

test('simpan episode menolak tautan spotify tanpa id episode di dashboard dan api', function () {
    config(['services.podcast_api.token' => 'rahasia-api']);
    $content = Content::factory()->create(['title' => 'Segmen Uji']);

    $this->actingAs(User::factory()->role('admin')->create());

    $this->post('/dashboard/podcast/episode/save', [
        'id_content' => $content->id,
        'title' => 'Episode Salah',
        'description' => 'Deskripsi',
        'audio' => 'https://open.spotify.com/show/invalid-only-show',
        'published_at' => '2026-12-01',
    ])->assertSessionHas('error', 'Tautan episode Spotify tidak valid.');

    $this->postJson('/api/uploadpodcast', [
        'content_name' => 'Segmen Uji',
        'title' => 'Episode Api Salah',
        'description' => 'Deskripsi',
        'audio' => 'bukan-link-spotify',
    ], ['Authorization' => 'rahasia-api'])
        ->assertStatus(422)
        ->assertJson(['status' => false, 'message' => 'Tautan episode Spotify tidak valid.']);

    $this->postJson('/api/uploadpodcast', [
        'id' => 999999,
        'content_name' => 'Segmen Uji',
        'title' => 'Episode Tidak Ada',
        'description' => 'Deskripsi',
        'audio' => 'https://open.spotify.com/episode/VALID123',
    ], ['Authorization' => 'rahasia-api'])
        ->assertStatus(404)
        ->assertJson(['status' => false, 'message' => 'Data tidak ditemukan.']);

    expect(Episode::count())->toBe(0);
});

test('halaman admin episode merender seluruh episode tanpa menutup row di dalam loop', function () {
    $this->actingAs(User::factory()->role('admin')->create());
    $content = Content::factory()->create();
    $episodes = Episode::factory()->count(2)->create(['id_content' => $content->id]);

    $html = $this->get('/dashboard/podcast/episode/open/'.$content->id)->assertOk()->getContent();

    expect(substr_count($html, 'class="col-12 mb-1"'))->toBe(2)
        ->and($html)->toContain('id="createEpisodeBtn"')
        ->and($html)->not->toContain('EpisodeImage')
        ->and($html)->toContain($episodes[0]->audio)
        ->and($html)->toContain($episodes[1]->audio);
});

test('sortedByRole dengan limit tetap memprioritaskan jabatan tertinggi meski dimasukkan belakangan', function () {
    Crew::factory()->count(10)->create(['role' => 'Announcer']);
    Crew::factory()->create(['name' => 'Ketua Akhir', 'role' => 'General Manager']);

    $top = Crew::sortedByRole(10);

    expect($top)->toHaveCount(10)
        ->and($top->first()->name)->toBe('Ketua Akhir')
        ->and($top->first()->role)->toBe('General Manager');
});

test('riwayat absensi dan ekspor excel mendukung filter tanggal dari query', function () {
    $this->actingAs(User::factory()->role('hr')->create());
    $sesi = BroadcastSession::factory()->create(['tanggal' => '2026-11-10']);
    $crew = Crew::factory()->create(['name' => 'Budi Filter']);
    RfidCrew::factory()->create(['rfid_uid' => 'UID10', 'crew_id' => $crew->id]);

    AbsensiLog::factory()->create([
        'rfid_uid' => 'UID10',
        'session_id' => $sesi->id,
        'tanggal' => '2026-11-10',
        'jam_masuk' => '10:00:00',
    ]);

    $sesiLain = BroadcastSession::factory()->create(['tanggal' => '2026-11-11']);
    AbsensiLog::factory()->create([
        'rfid_uid' => 'UID10',
        'session_id' => $sesiLain->id,
        'tanggal' => '2026-11-11',
        'jam_masuk' => '11:00:00',
    ]);

    $this->getJson('/dashboard/absensi/history/all?jenis=sesi&tanggal=2026-11-10')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.tanggal', '2026-11-10');

    $this->get('/dashboard/absensi/export-excel?jenis=sesi&tanggal=2026-11-10')
        ->assertOk()
        ->assertDownload();
});

test('rfid uid lebih dari 50 karakter ditolak saat simpan dan update', function () {
    $this->actingAs(User::factory()->role('hr')->create());
    $crew = Crew::factory()->create();
    RfidCrew::factory()->create(['rfid_uid' => 'VALID123', 'crew_id' => $crew->id]);
    $terlaluPanjang = str_repeat('A', 51);

    $this->post('/dashboard/absensi/crew/simpan', [
        'rfid_uid' => $terlaluPanjang,
        'crew_id' => $crew->id,
    ])->assertSessionHasErrors('rfid_uid');

    $this->travel(2)->seconds();
    $this->post('/dashboard/absensi/crew/update', [
        'rfid_lama' => 'VALID123',
        'rfid_uid' => $terlaluPanjang,
        'crew_id' => $crew->id,
    ])->assertSessionHasErrors('rfid_uid');

    expect(RfidCrew::count())->toBe(1)
        ->and(RfidCrew::find('VALID123'))->not->toBeNull();
});
