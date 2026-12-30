<?php

namespace App\Models;

use Database\Factories\SikoSubmissionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SikoSubmission extends Model
{
    /** @use HasFactory<SikoSubmissionFactory> */
    use HasFactory;

    protected $fillable = [
        'application_id',
        'token',
        'link_1',
        'link_2',
        'catatan',
        'panduan_path',
        'sent_at',
        'proof_paths_1',
        'proof_paths_2',
        'proof_uploaded_at',
    ];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
            'proof_paths_1' => 'array',
            'proof_paths_2' => 'array',
            'proof_uploaded_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function isSent(): bool
    {
        return $this->sent_at !== null;
    }

    public function hasProof(): bool
    {
        return ! empty($this->proof_paths_1) && ! empty($this->proof_paths_2);
    }

    public function panduanUrl(): ?string
    {
        if (! $this->panduan_path) {
            return null;
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->url($this->panduan_path);
    }
}
