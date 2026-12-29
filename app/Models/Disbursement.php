<?php

namespace App\Models;

use App\Models\Concerns\HasProofFile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Disbursement extends Model
{
    use SoftDeletes, HasProofFile;

    protected $fillable = [
        'voucher_number', 'program_id', 'program_code', 'program_type', 'coa_id',
        'recipient_name', 'recipient_kk', 'recipient_nik',
        'ktp_address', 'ktp_subdistrict', 'domicile_address', 'domicile_subdistrict',
        'birth_date', 'gender', 'religion',
        'amount', 'date', 'payment_method', 'description', 'classification', 'proof_path', 'recorded_by',
    ];

    protected $casts = [
        'date'       => 'date',
        'birth_date' => 'date',
        'amount'     => 'decimal:2',
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function coa(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'coa_id');
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function getProgramTypeLabelAttribute(): string
    {
        return match ($this->program_type) {
            'langsung'       => 'Langsung',
            'tidak_langsung' => 'Tidak Langsung',
            default          => '—',
        };
    }

    public function getGenderLabelAttribute(): string
    {
        return match ($this->gender) {
            'L' => 'Laki-laki',
            'P' => 'Perempuan',
            default => $this->gender ?: '—',
        };
    }
}
