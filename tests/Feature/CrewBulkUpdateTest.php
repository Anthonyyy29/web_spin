<?php

use App\Models\AuditLog;
use App\Models\Crew;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Reader\XLSX\Reader;
use OpenSpout\Writer\XLSX\Writer;

uses(RefreshDatabase::class);

/**
 * Buat file .xlsx sementara dari daftar baris untuk diunggah di pengujian.
 *
 * @param  list<list<mixed>>  $rows
 */
function buatFileBulkXlsx(array $rows): UploadedFile
{
    $path = tempnam(sys_get_temp_dir(), 'crew_bulk_').'.xlsx';
    $writer = new Writer;
    $writer->openToFile($path);

    foreach ($rows as $row) {
        $writer->addRow(Row::fromValues($row));
    }

    $writer->close();

    return new UploadedFile(
        $path,
        'bulk-crew.xlsx',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        null,
        true,
    );
}

test('bulk template dan bulk update hanya bisa diakses admin', function () {
    $this->actingAs(User::factory()->role('hr')->create());

    $this->get('/dashboard/crew/bulk-template')->assertForbidden();
    $this->post('/dashboard/crew/bulk-update')->assertForbidden();
});

test('admin dapat mengunduh template excel berisi data crew saat ini dan sheet daftar role', function () {
    $this->actingAs(User::factory()->role('admin')->create());

    $announcer = Crew::factory()->create([
        'name' => 'Budi Santoso',
        'role' => 'Announcer',
        'extra_role' => null,
        'about' => 'Penyiar pagi',
        'instagram_link' => 'https://instagram.com/budi',
        'linkedin_link' => 'https://linkedin.com/in/budi',
    ]);
    $gm = Crew::factory()->create([
        'name' => 'Siti Rahma',
        'role' => 'General Manager',
        'extra_role' => 'Announcer',
        'about' => null,
        'instagram_link' => null,
        'linkedin_link' => null,
    ]);

    $response = $this->get('/dashboard/crew/bulk-template');
    $response->assertOk();
    expect($response->headers->get('content-type'))
        ->toContain('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

    $tmpPath = tempnam(sys_get_temp_dir(), 'crew_tpl_').'.xlsx';
    file_put_contents($tmpPath, $response->streamedContent());

    $reader = new Reader;
    $reader->open($tmpPath);

    $sheets = [];
    foreach ($reader->getSheetIterator() as $sheet) {
        $sheetRows = [];
        foreach ($sheet->getRowIterator() as $row) {
            $sheetRows[] = $row->toArray();
        }
        $sheets[$sheet->getName()] = $sheetRows;
    }
    $reader->close();
    @unlink($tmpPath);

    expect(array_keys($sheets))->toBe(['Crew', 'Daftar Role'])
        ->and($sheets['Crew'][0])->toBe(['id', 'name', 'role', 'extra_role', 'about', 'instagram_link', 'linkedin_link'])
        ->and($sheets['Crew'][1])->toBe([$gm->id, 'Siti Rahma', 'General Manager', 'Announcer', '', '', ''])
        ->and($sheets['Crew'][2])->toBe([$announcer->id, 'Budi Santoso', 'Announcer', '', 'Penyiar pagi', 'https://instagram.com/budi', 'https://linkedin.com/in/budi'])
        ->and(array_slice(array_column($sheets['Daftar Role'], 0), 1))->toBe(array_keys(Crew::ROLES));
});

test('bulk update memperbarui banyak crew, mengosongkan kolom opsional, mempertahankan foto, dan mencatat audit log', function () {
    $this->actingAs(User::factory()->role('admin')->create());

    $crewA = Crew::factory()->create([
        'name' => 'Andi Lama',
        'role' => 'Announcer',
        'extra_role' => 'Sound Operator',
        'image' => 'crew/andi.webp',
        'about' => 'Bio lama',
        'instagram_link' => 'https://instagram.com/lama',
        'linkedin_link' => 'https://linkedin.com/in/lama',
    ]);
    $crewB = Crew::factory()->create([
        'name' => 'Dina',
        'role' => 'Creative',
        'extra_role' => null,
        'image' => 'crew/dina.webp',
        'about' => null,
        'instagram_link' => null,
        'linkedin_link' => null,
    ]);

    $file = buatFileBulkXlsx([
        ['id', 'name', 'role', 'extra_role', 'about', 'instagram_link', 'linkedin_link'],
        [$crewA->id, 'Andi Baru', 'Human Resource', '', '', 'https://instagram.com/andibaru', ''],
        [$crewB->id, 'Dina', 'Creative', 'Announcer', 'Tim kreatif Gen 7', 'https://instagram.com/dina', 'https://linkedin.com/in/dina'],
        ['', '', '', '', '', '', ''],
    ]);

    $this->post('/dashboard/crew/bulk-update', ['file' => $file])
        ->assertSessionHas('success', 'Berhasil memperbarui 2 data crew.')
        ->assertSessionMissing('bulk_errors');

    $crewA->refresh();
    $crewB->refresh();

    expect($crewA->name)->toBe('Andi Baru')
        ->and($crewA->role)->toBe('Human Resource')
        ->and($crewA->extra_role)->toBeNull()
        ->and($crewA->about)->toBeNull()
        ->and($crewA->instagram_link)->toBe('https://instagram.com/andibaru')
        ->and($crewA->linkedin_link)->toBeNull()
        ->and($crewA->image)->toBe('crew/andi.webp')
        ->and($crewB->extra_role)->toBe('Announcer')
        ->and($crewB->about)->toBe('Tim kreatif Gen 7')
        ->and($crewB->instagram_link)->toBe('https://instagram.com/dina')
        ->and($crewB->linkedin_link)->toBe('https://linkedin.com/in/dina')
        ->and($crewB->image)->toBe('crew/dina.webp')
        ->and(AuditLog::where('content', 'Crew')->where('action', 'UPDATE')->count())->toBe(1);
});

test('bulk update tanpa perubahan tidak mencatat audit log', function () {
    $this->actingAs(User::factory()->role('admin')->create());

    $crew = Crew::factory()->create([
        'name' => 'Sama Saja',
        'role' => 'Announcer',
        'extra_role' => null,
        'about' => 'Tetap',
        'instagram_link' => null,
        'linkedin_link' => null,
    ]);

    $file = buatFileBulkXlsx([
        ['id', 'name', 'role', 'extra_role', 'about', 'instagram_link', 'linkedin_link'],
        [$crew->id, 'Sama Saja', 'Announcer', '', 'Tetap', '', ''],
    ]);

    $this->post('/dashboard/crew/bulk-update', ['file' => $file])
        ->assertSessionHas('success', 'Tidak ada perubahan data crew.');

    expect(AuditLog::count())->toBe(0);
});

test('bulk update membatalkan seluruh perubahan jika ada baris tidak valid', function () {
    $this->actingAs(User::factory()->role('admin')->create());

    $crewValid = Crew::factory()->create([
        'name' => 'Nama Asli',
        'role' => 'Announcer',
    ]);
    $crewInvalid = Crew::factory()->create([
        'name' => 'Target Dua',
        'role' => 'Creative',
    ]);
    $crewSameExtra = Crew::factory()->create([
        'name' => 'Target Tiga',
        'role' => 'Creative',
    ]);

    $file = buatFileBulkXlsx([
        ['id', 'name', 'role', 'extra_role', 'about', 'instagram_link', 'linkedin_link'],
        [$crewValid->id, 'Harus Batal', 'Web Development', '', 'Berubah', '', ''],
        [$crewInvalid->id, 'Target Dua', 'Role Ngawur', '', '', '', ''],
        [$crewValid->id, 'Duplikat', 'Announcer', '', '', '', ''],
        [99999, 'Tidak Ada', 'Announcer', '', '', '', ''],
        [$crewSameExtra->id, 'Target Tiga', 'Creative', 'Creative', '', '', ''],
    ]);

    $response = $this->post('/dashboard/crew/bulk-update', ['file' => $file]);
    $response->assertSessionHas('error')
        ->assertSessionHas('bulk_errors');

    $bulkErrors = session('bulk_errors');
    expect($bulkErrors)->toHaveCount(4)
        ->and($crewValid->fresh()->name)->toBe('Nama Asli')
        ->and($crewValid->fresh()->role)->toBe('Announcer')
        ->and($crewSameExtra->fresh()->extra_role)->toBeNull()
        ->and(AuditLog::count())->toBe(0);
});

test('bulk update menolak file non-xlsx, header kurang, dan file tanpa baris data', function () {
    $this->actingAs(User::factory()->role('admin')->create());

    $this->post('/dashboard/crew/bulk-update', [
        'file' => UploadedFile::fake()->create('crew.csv', 10, 'text/csv'),
    ])->assertSessionHas('error');

    $this->travel(2)->seconds();
    $missingHeader = buatFileBulkXlsx([
        ['id', 'name'],
        [1, 'Tanpa Role'],
    ]);
    $this->post('/dashboard/crew/bulk-update', ['file' => $missingHeader])
        ->assertSessionHas('error');

    $this->travel(2)->seconds();
    $emptyData = buatFileBulkXlsx([
        ['id', 'name', 'role', 'extra_role', 'about', 'instagram_link', 'linkedin_link'],
    ]);
    $this->post('/dashboard/crew/bulk-update', ['file' => $emptyData])
        ->assertSessionHas('error', 'File tidak berisi data crew untuk diperbarui.');
});

test('halaman admin crew menampilkan tombol dan modal bulk update', function () {
    $this->actingAs(User::factory()->role('admin')->create());

    $this->get('/dashboard/crew')
        ->assertOk()
        ->assertSee('Bulk Update')
        ->assertSee('/dashboard/crew/bulk-template')
        ->assertSee('/dashboard/crew/bulk-update');
});
