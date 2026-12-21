<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

abstract class Controller
{
    /**
     * Normalize Indonesian-formatted currency inputs (e.g. "1.000.000,00") to numeric strings ("1000000.00").
     */
    protected function normalizeRupiahInput(Request $request, string ...$fields): void
    {
        $normalized = [];

        foreach ($fields as $field) {
            if (! $request->has($field)) {
                continue;
            }

            $value = $request->input($field);
            if (! is_string($value)) {
                continue;
            }

            $trimmed = trim(str_replace(['Rp', 'rp', ' '], '', $value));
            if ($trimmed === '') {
                $normalized[$field] = $trimmed;
                continue;
            }

            if (str_contains($trimmed, ',')) {
                $trimmed = str_replace('.', '', $trimmed);
                $trimmed = str_replace(',', '.', $trimmed);
            } elseif (preg_match('/^\d{1,3}(\.\d{3})+$/', $trimmed)) {
                $trimmed = str_replace('.', '', $trimmed);
            }

            $normalized[$field] = $trimmed;
        }

        if ($normalized !== []) {
            $request->merge($normalized);
        }
    }

    /**
     * Store an optional uploaded proof file (JPG, JPEG, PNG, PDF) on the public disk.
     */
    protected function storeProofFile(Request $request, string $directory, ?string $existingPath = null): ?string
    {
        if (! $request->hasFile('proof_file')) {
            return $existingPath;
        }

        if ($existingPath) {
            Storage::disk('public')->delete($existingPath);
        }

        return Storage::disk('public')->putFile($directory, $request->file('proof_file'));
    }
}
