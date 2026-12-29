<?php

namespace App\Models;

use App\Models\Concerns\HasProofFile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use SoftDeletes, HasProofFile;

    protected $fillable = [
        'receipt_number', 'type', 'date', 'coa_id', 'muzaki_id', 'donor_nik', 'program_id',
        'amount', 'payment_method', 'description', 'classification', 'proof_path',
        'recorded_by', 'verification_status', 'verified_by', 'verified_at', 'verification_note',
    ];

    protected $casts = [
        'date'        => 'date',
        'amount'      => 'decimal:2',
        'verified_at' => 'datetime',
    ];

    public function coa(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'coa_id');
    }

    public function muzaki(): BelongsTo
    {
        return $this->belongsTo(Muzaki::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(FundAllocation::class);
    }

    public function scopeVerified($query)
    {
        return $query->where('verification_status', 'verified');
    }

    public function isPending(): bool
    {
        return ($this->verification_status ?? 'pending') === 'pending';
    }

    public function isVerified(): bool
    {
        return $this->verification_status === 'verified';
    }

    public function isRejected(): bool
    {
        return $this->verification_status === 'rejected';
    }

    public function getVerificationLabelAttribute(): string
    {
        return match ($this->verification_status) {
            'verified' => 'Terverifikasi',
            'rejected' => 'Ditolak',
            default    => 'Menunggu Verifikasi',
        };
    }

    public function getVerificationColorAttribute(): string
    {
        return match ($this->verification_status) {
            'verified' => 'green',
            'rejected' => 'red',
            default    => 'yellow',
        };
    }

    /**
     * Calculate & store allocations for a verified zakat/infaq transaction.
     */
    public function calculateAllocations(): void
    {
        $this->allocations()->delete();

        if (! $this->isVerified()) {
            return;
        }

        $fundType = $this->coa->fund_type ?? 'infaq_terikat';
        $amount = (float) $this->amount;

        $allocations = match ($fundType) {
            'zakat' => [
                ['pos_name' => 'Fakir Miskin (50%)',           'pos_key' => 'fakir_miskin',          'percentage' => 50.0,   'amount' => $amount * 0.50],
                ['pos_name' => 'Amilin (12.5%)',               'pos_key' => 'amilin',                'percentage' => 12.5,   'amount' => $amount * 0.125],
                ['pos_name' => 'Sabilillah Jamiyyah PJ (8.75%)','pos_key' => 'sabilillah_pj',       'percentage' => 8.75,   'amount' => $amount * 0.0875],
                ['pos_name' => 'Sabilillah Jamiyyah PC (7.5%)', 'pos_key' => 'sabilillah_pc',       'percentage' => 7.5,    'amount' => $amount * 0.075],
                ['pos_name' => 'Sabilillah Jamiyyah PD (2.5%)', 'pos_key' => 'sabilillah_pd',       'percentage' => 2.5,    'amount' => $amount * 0.025],
                ['pos_name' => 'Sabilillah Jamiyyah PW (2.5%)', 'pos_key' => 'sabilillah_pw',       'percentage' => 2.5,    'amount' => $amount * 0.025],
                ['pos_name' => 'Sabilillah Jamiyyah PP (3.75%)','pos_key' => 'sabilillah_pp',       'percentage' => 3.75,   'amount' => $amount * 0.0375],
                ['pos_name' => 'Sabilillah Pengelola KLP (7.125%)','pos_key' => 'sabilillah_klp',   'percentage' => 7.125,  'amount' => $amount * 0.07125],
                ['pos_name' => 'Sabilillah Pengelola KL (0.375%)','pos_key' => 'sabilillah_kl',     'percentage' => 0.375,  'amount' => $amount * 0.00375],
                ['pos_name' => 'Sabilillah LAZ Pusat (5%)',    'pos_key' => 'sabilillah_laz_pusat', 'percentage' => 5.0,    'amount' => $amount * 0.05],
            ],
            'infaq_umum' => [
                ['pos_name' => 'Fakir Miskin (50%)',           'pos_key' => 'fakir_miskin',          'percentage' => 50.0,   'amount' => $amount * 0.50],
                ['pos_name' => 'Amilin (12.5%)',               'pos_key' => 'amilin',                'percentage' => 12.5,   'amount' => $amount * 0.125],
                ['pos_name' => 'Sabilillah Jamiyyah (25%)',    'pos_key' => 'sabilillah_jamiyyah',   'percentage' => 25.0,   'amount' => $amount * 0.25],
                ['pos_name' => 'Sabilillah Pengelola (12.5%)', 'pos_key' => 'sabilillah_pengelola', 'percentage' => 12.5,   'amount' => $amount * 0.125],
            ],
            'infaq_terikat' => [
                ['pos_name' => 'Program (80%)',  'pos_key' => 'program', 'percentage' => 80.0, 'amount' => $amount * 0.80],
                ['pos_name' => 'Amil (20%)',     'pos_key' => 'amil',    'percentage' => 20.0, 'amount' => $amount * 0.20],
            ],
            default => [
                ['pos_name' => 'Program (100%)', 'pos_key' => 'program', 'percentage' => 100.0, 'amount' => $amount],
            ],
        };

        foreach ($allocations as $alloc) {
            $this->allocations()->create($alloc);
        }
    }
}
