<?php

namespace App\Http\Controllers\Admin;

use App\Models\AuditLog;
use App\Models\Crew;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Exception\OpenSpoutException;
use OpenSpout\Reader\XLSX\Reader;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CrewController extends ImageCrudController
{
    /**
     * Urutan kolom pada template Excel bulk update crew.
     *
     * @var list<string>
     */
    private const array BULK_HEADERS = [
        'id',
        'name',
        'role',
        'extra_role',
        'about',
        'instagram_link',
        'linkedin_link',
    ];

    protected string $uploadFolder = 'crew';

    protected function modelClass(): string
    {
        return Crew::class;
    }

    protected function auditName(): string
    {
        return 'Crew';
    }

    protected function fieldRules(): array
    {
        return [
            'name' => ['required', 'max:30'],
            'role' => ['required', Rule::in(array_keys(Crew::ROLES))],
            'extra_role' => ['nullable', Rule::in(array_keys(Crew::ROLES)), 'different:role'],
            'about' => ['nullable'],
            'instagram_link' => ['nullable'],
            'linkedin_link' => ['nullable'],
        ];
    }

    public function index(Request $request): View
    {
        $filter = (string) $request->query('filter', 'All');

        $crews = Crew::query()
            ->when($filter !== '' && $filter !== 'All', fn ($query) => $query->where('role', $filter))
            ->latest()
            ->paginate(12, pageName: 'crewPage')
            ->withQueryString();

        return view('admin.crew', [
            'navmenu' => 'Crew',
            'crews' => $crews,
            'pager' => $crews,
            'roleList' => array_keys(Crew::ROLES),
            'activefilter' => $filter === '' ? 'All' : $filter,
        ]);
    }

    public function filter(string $role): RedirectResponse
    {
        return redirect('/dashboard/crew?filter='.urlencode($role));
    }

    /**
     * Unduh template .xlsx berisi data seluruh crew saat ini dan sheet referensi role valid.
     */
    public function downloadBulkTemplate(): StreamedResponse
    {
        $roleOrder = array_keys(Crew::ROLES);

        $crews = Crew::query()
            ->orderBy('id')
            ->get()
            ->sortBy(function (Crew $crew) use ($roleOrder): array {
                $position = array_search($crew->role, $roleOrder, true);

                return [$position === false ? PHP_INT_MAX : $position, $crew->id];
            })
            ->values();

        $filename = 'Template_Bulk_Update_Crew_'.now()->format('Ymd_His').'.xlsx';

        return response()->streamDownload(function () use ($crews, $roleOrder): void {
            $writer = new Writer;
            $writer->openToFile('php://output');

            $writer->getCurrentSheet()->setName('Crew');
            $writer->addRow(Row::fromValues(self::BULK_HEADERS));

            foreach ($crews as $crew) {
                $writer->addRow(Row::fromValues([
                    $crew->id,
                    $crew->name,
                    $crew->role,
                    $crew->extra_role ?? '',
                    $crew->about ?? '',
                    $crew->instagram_link ?? '',
                    $crew->linkedin_link ?? '',
                ]));
            }

            $roleSheet = $writer->addNewSheetAndMakeItCurrent();
            $roleSheet->setName('Daftar Role');
            $writer->addRow(Row::fromValues(['Role Valid (salin persis ke kolom role / extra_role)']));

            foreach ($roleOrder as $role) {
                $writer->addRow(Row::fromValues([$role]));
            }

            $writer->close();
        }, $filename, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }

    /**
     * Perbarui data profil teks banyak crew sekaligus dari berkas .xlsx secara atomik.
     */
    public function bulkUpdate(Request $request): RedirectResponse
    {
        $fileValidator = Validator::make($request->all(), [
            'file' => ['required', 'file', 'mimes:xlsx', 'max:5120'],
        ], [
            'file.required' => 'Pilih file template .xlsx terlebih dahulu.',
            'file.mimes' => 'File harus berformat .xlsx.',
            'file.max' => 'Ukuran file maksimal 5MB.',
        ]);

        if ($fileValidator->fails()) {
            return back()->with('error', $fileValidator->errors()->first());
        }

        $parsed = $this->readBulkRows($request->file('file')->getRealPath());

        if (is_string($parsed)) {
            return back()->with('error', $parsed);
        }

        if ($parsed['rows'] === []) {
            return back()->with('error', 'File tidak berisi data crew untuk diperbarui.');
        }

        $existingCrews = Crew::query()
            ->whereIn('id', collect($parsed['rows'])->pluck('id')->filter(fn (mixed $id): bool => is_int($id))->all())
            ->get()
            ->keyBy('id');

        $errors = [];
        $seenIds = [];
        $updates = [];

        foreach ($parsed['rows'] as $row) {
            $rowNumber = $row['row_number'];
            $crewId = $row['id'];

            if ($crewId === null) {
                $errors[] = "Baris {$rowNumber}: kolom id wajib berupa angka.";

                continue;
            }

            if (isset($seenIds[$crewId])) {
                $errors[] = "Baris {$rowNumber}: ID {$crewId} duplikat dengan baris {$seenIds[$crewId]}.";

                continue;
            }

            $seenIds[$crewId] = $rowNumber;

            $crew = $existingCrews->get($crewId);

            if ($crew === null) {
                $errors[] = "Baris {$rowNumber}: Crew dengan ID {$crewId} tidak ditemukan.";

                continue;
            }

            $payload = [
                'name' => $row['name'],
                'role' => $row['role'],
                'extra_role' => array_key_exists('extra_role', $row) ? $row['extra_role'] : $crew->extra_role,
                'about' => array_key_exists('about', $row) ? $row['about'] : $crew->about,
                'instagram_link' => array_key_exists('instagram_link', $row) ? $row['instagram_link'] : $crew->instagram_link,
                'linkedin_link' => array_key_exists('linkedin_link', $row) ? $row['linkedin_link'] : $crew->linkedin_link,
            ];

            $rowValidator = Validator::make($payload, $this->fieldRules());

            if ($rowValidator->fails()) {
                $errors[] = "Baris {$rowNumber} (ID {$crewId}): ".$rowValidator->errors()->first();

                continue;
            }

            $updates[] = [
                'crew' => $crew,
                'data' => $rowValidator->validated(),
            ];
        }

        if ($errors !== []) {
            return back()
                ->with('error', 'Bulk update dibatalkan karena ada '.count($errors).' baris yang tidak valid.')
                ->with('bulk_errors', $errors);
        }

        $updatedCount = DB::transaction(function () use ($updates): int {
            $count = 0;

            foreach ($updates as $item) {
                $item['crew']->fill($item['data']);

                if ($item['crew']->isDirty()) {
                    $item['crew']->save();
                    $count++;
                }
            }

            return $count;
        });

        if ($updatedCount > 0) {
            AuditLog::record($this->auditName(), 'UPDATE');
        }

        return back()->with('success', $updatedCount > 0
            ? "Berhasil memperbarui {$updatedCount} data crew."
            : 'Tidak ada perubahan data crew.');
    }

    /**
     * Baca baris data dari sheet pertama berkas .xlsx.
     *
     * @return string|array{rows: list<array<string, mixed>>}
     */
    private function readBulkRows(string $filePath): string|array
    {
        $reader = new Reader;

        try {
            $reader->open($filePath);

            $headerMap = null;
            $rows = [];

            foreach ($reader->getSheetIterator() as $sheet) {
                foreach ($sheet->getRowIterator() as $rowNumber => $row) {
                    $values = $row->toArray();

                    if ($headerMap === null) {
                        $headerMap = $this->parseHeaderMap($values);

                        if (is_string($headerMap)) {
                            return $headerMap;
                        }

                        continue;
                    }

                    if ($this->isBlankRow($values)) {
                        continue;
                    }

                    $entry = [
                        'row_number' => $rowNumber,
                        'id' => $this->parsePositiveInt($values[$headerMap['id']] ?? null),
                        'name' => $this->normalizeCell($values[$headerMap['name']] ?? null) ?? '',
                        'role' => $this->normalizeCell($values[$headerMap['role']] ?? null) ?? '',
                    ];

                    foreach (['extra_role', 'about', 'instagram_link', 'linkedin_link'] as $optionalColumn) {
                        if (isset($headerMap[$optionalColumn])) {
                            $entry[$optionalColumn] = $this->normalizeCell($values[$headerMap[$optionalColumn]] ?? null);
                        }
                    }

                    $rows[] = $entry;
                }

                break;
            }

            if ($headerMap === null) {
                return 'File Excel kosong atau tidak memiliki header kolom.';
            }

            return ['rows' => $rows];
        } catch (OpenSpoutException) {
            return 'File Excel tidak dapat dibaca. Pastikan format .xlsx valid.';
        } finally {
            $reader->close();
        }
    }

    /**
     * Petakan nama kolom header (case-insensitive) ke indeks kolom.
     *
     * @param  array<int, mixed>  $values
     * @return string|array<string, int>
     */
    private function parseHeaderMap(array $values): string|array
    {
        $map = [];

        foreach ($values as $index => $value) {
            $normalized = strtolower(trim((string) $value));

            if ($normalized !== '') {
                $map[$normalized] = $index;
            }
        }

        $missing = array_values(array_diff(['id', 'name', 'role'], array_keys($map)));

        if ($missing !== []) {
            return 'Header kolom wajib tidak lengkap: '.implode(', ', $missing).'. Gunakan template resmi.';
        }

        return $map;
    }

    /**
     * @param  array<int, mixed>  $values
     */
    private function isBlankRow(array $values): bool
    {
        foreach ($values as $value) {
            if ($this->normalizeCell($value) !== null) {
                return false;
            }
        }

        return true;
    }

    private function normalizeCell(mixed $value): ?string
    {
        if ($value === null || is_array($value)) {
            return null;
        }

        $trimmed = trim((string) $value);

        return $trimmed === '' ? null : $trimmed;
    }

    private function parsePositiveInt(mixed $value): ?int
    {
        if (is_int($value)) {
            return $value > 0 ? $value : null;
        }

        if (is_float($value) && floor($value) === $value && $value > 0) {
            return (int) $value;
        }

        if (is_string($value)) {
            $trimmed = trim($value);

            if (ctype_digit($trimmed) && (int) $trimmed > 0) {
                return (int) $trimmed;
            }
        }

        return null;
    }
}
