<?php

namespace App\Models;

use App\Models\Concerns\CountsByWeekday;
use Database\Factories\EpisodeFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Episode extends Model
{
    use CountsByWeekday;

    /** @use HasFactory<EpisodeFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = ['id_content', 'title', 'description', 'image', 'audio', 'published_at'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'date',
        ];
    }

    /**
     * Episode yang sudah tayang (termasuk data lama yang belum diisi tanggalnya).
     *
     * @param  Builder<Episode>  $query
     * @return Builder<Episode>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where(function (Builder $builder): void {
            $builder->whereNull('published_at')
                ->orWhereDate('published_at', '<=', now()->toDateString());
        });
    }

    /**
     * Urutkan menurut tanggal upload Spotify terbaru, dengan fallback ID terbaru untuk data yang belum diisi.
     *
     * @param  Builder<Episode>  $query
     * @return Builder<Episode>
     */
    public function scopeLatestPublished(Builder $query): Builder
    {
        return $query
            ->orderByRaw('published_at IS NULL')
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    /**
     * Ambil ID episode dari tautan Spotify (bagian setelah /episode/).
     */
    public static function extractSpotifyEpisodeId(string $url): ?string
    {
        $parts = explode('/episode/', $url);

        return isset($parts[1]) ? explode('?', $parts[1])[0] : null;
    }
}
