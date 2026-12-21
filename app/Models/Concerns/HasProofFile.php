<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

trait HasProofFile
{
    public function getProofUrlAttribute(): ?string
    {
        return $this->proof_path ? Storage::disk('public')->url($this->proof_path) : null;
    }

    public function isProofPdf(): bool
    {
        return $this->proof_path
            ? str_ends_with(strtolower($this->proof_path), '.pdf')
            : false;
    }
}
