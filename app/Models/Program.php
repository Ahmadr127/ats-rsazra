<?php

namespace App\Models;

use App\Enums\ProgramCategory;
use Database\Factories\ProgramFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    /** @use HasFactory<ProgramFactory> */
    use HasFactory;

    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'ringkasan',
        'konten',
        'gambar_path',
        'alt_text',
        'link_url',
        'urutan',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'kategori' => ProgramCategory::class,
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

    public function scopeCategory(Builder $query, ProgramCategory|string $category): Builder
    {
        $value = $category instanceof ProgramCategory ? $category->value : $category;

        return $query->where('kategori', $value);
    }
}
