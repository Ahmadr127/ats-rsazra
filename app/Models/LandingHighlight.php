<?php

namespace App\Models;

use Database\Factories\LandingHighlightFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LandingHighlight extends Model
{
    /** @use HasFactory<LandingHighlightFactory> */
    use HasFactory;

    protected $fillable = [
        'judul',
        'konten',
        'gambar_1_path',
        'gambar_2_path',
        'gambar_3_path',
        'urutan',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('urutan')->orderBy('id');
    }
}
