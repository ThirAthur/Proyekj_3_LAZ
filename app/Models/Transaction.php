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
     * Calculate & store allocations for a verified zakat/infaq transaction
     * based on the PERSENTASE PENERIMAAN sheet.
     */
    public function calculateAllocations(): void
    {
        $this->allocations()->delete();

        if (! $this->isVerified()) {
            return;
        }

        $coaCode        = $this->coa->code ?? '';
        $fundType       = $this->coa->fund_type ?? 'infaq_terikat';
        $classification = strtoupper(trim((string) ($this->classification ?? '')));
        $amount         = (float) $this->amount;

        // 1. Klasifikasi / COA yang 100% masuk ke Program
        $fullProgramCoas = [
            '40100003', // Zakat Fitrah
            '40100004', // Bagi Hasil Bank Zakat
            '40200002', // Infaq Tidak Terikat - CSR
            '40200003', // Bagi Hasil Bank Infaq
            '40300005.1', // Kemanusiaan Luar Negeri
            '40300009', // Aqiqah
            '40300010', // Fidyah
            '40300012', // Infaq Terikat - CSR
            '40500001', // Amil / Pengelolaan
            '40600001', // Dana Sabilillah PC
            '40600002', // Infaq Titipan / Wakaf Tunai / Dana Dakwah PC
            '40600003', // Bagi Hasil Bank
            '40600004', // Dana Non Halal
        ];

        $fullProgramClassifications = [
            'DAKWAH/ZAKAT FITRAH',
            'DAKWAH/QSB',
            'INFAQ TIDAK TERIKAT-CSR',
            'KEMANUSIAAN LUAR NEGERI',
            'AQIQAH',
            'FIDYAH',
            'INFAQ TERIKAT-CSR',
            'AMIL/PENGELOLAAN',
            'DANA SABILILLAH PC',
            'TITIPAN WAKAF TUNAI',
            'TITIPAN DANA DAKWAH PC',
            'INFAQ TITIPAN',
            'BAGI HASIL BANK ZAKAT',
            'BAGI HASIL BANK INFAQ',
            'BAGI HASIL BANK',
        ];

        if (in_array($coaCode, $fullProgramCoas, true) || in_array($classification, $fullProgramClassifications, true)) {
            $allocations = [
                ['pos_name' => 'Program (100%)', 'pos_key' => 'program', 'percentage' => 100.0, 'amount' => $amount],
            ];
        } elseif ($classification === 'KEMANUSIAAN UMUM') {
            $allocations = [
                ['pos_name' => 'Program (90%)', 'pos_key' => 'program', 'percentage' => 90.0, 'amount' => $amount * 0.90],
                ['pos_name' => 'OPS (10%)',     'pos_key' => 'ops',     'percentage' => 10.0, 'amount' => $amount * 0.10],
            ];
        } elseif ($classification === 'PA PJ / LEMBAGA') {
            $allocations = [
                ['pos_name' => 'PJ. Persistri (39.9%)', 'pos_key' => 'pj_persistri', 'percentage' => 39.9, 'amount' => $amount * 0.399],
                ['pos_name' => 'PC. Persistri (9.8%)',  'pos_key' => 'pc_persistri', 'percentage' => 9.8,  'amount' => $amount * 0.098],
                ['pos_name' => 'Program (20.3%)',       'pos_key' => 'program_pa',   'percentage' => 20.3, 'amount' => $amount * 0.203],
                ['pos_name' => 'Program (10%)',         'pos_key' => 'program',      'percentage' => 10.0, 'amount' => $amount * 0.10],
                ['pos_name' => 'Amil (20%)',            'pos_key' => 'amil',         'percentage' => 20.0, 'amount' => $amount * 0.20],
            ];
        } elseif (in_array($fundType, ['zakat', 'infaq_umum'], true)) {
            $allocations = [
                ['pos_name' => 'Fakir Miskin (50%)',                  'pos_key' => 'fakir_miskin',            'percentage' => 50.0,   'amount' => $amount * 0.50],
                ['pos_name' => 'Amilin (12.5%)',                      'pos_key' => 'amilin',                  'percentage' => 12.5,   'amount' => $amount * 0.125],
                ['pos_name' => 'Sabilillah Jamiyyah PJ (8.75%)',      'pos_key' => 'sabilillah_pj',           'percentage' => 8.75,   'amount' => $amount * 0.0875],
                ['pos_name' => 'Sabilillah Jamiyyah PC Persis (3%)',  'pos_key' => 'sabilillah_pc_persis',    'percentage' => 3.0,    'amount' => $amount * 0.03],
                ['pos_name' => 'Sabilillah Jamiyyah PC Persistri (1.5%)', 'pos_key' => 'sabilillah_pc_persistri', 'percentage' => 1.5, 'amount' => $amount * 0.015],
                ['pos_name' => 'Sabilillah Jamiyyah PC Pemuda (1.5%)', 'pos_key' => 'sabilillah_pc_pemuda',   'percentage' => 1.5,    'amount' => $amount * 0.015],
                ['pos_name' => 'Sabilillah Jamiyyah PC Pemudi (1.5%)', 'pos_key' => 'sabilillah_pc_pemudi',   'percentage' => 1.5,    'amount' => $amount * 0.015],
                ['pos_name' => 'Sabilillah Jamiyyah PD (2.5%)',       'pos_key' => 'sabilillah_pd',           'percentage' => 2.5,    'amount' => $amount * 0.025],
                ['pos_name' => 'Sabilillah Jamiyyah PW (2.5%)',       'pos_key' => 'sabilillah_pw',           'percentage' => 2.5,    'amount' => $amount * 0.025],
                ['pos_name' => 'Sabilillah Jamiyyah PP (3.75%)',      'pos_key' => 'sabilillah_pp',           'percentage' => 3.75,   'amount' => $amount * 0.0375],
                ['pos_name' => 'Sabilillah Pengelola KLP (7.125%)',   'pos_key' => 'sabilillah_klp',          'percentage' => 7.125,  'amount' => $amount * 0.07125],
                ['pos_name' => 'Sabilillah Pengelola KL (0.375%)',    'pos_key' => 'sabilillah_kl',           'percentage' => 0.375,  'amount' => $amount * 0.00375],
                ['pos_name' => 'Sabilillah LAZ Pusat (5%)',           'pos_key' => 'sabilillah_laz_pusat',    'percentage' => 5.0,    'amount' => $amount * 0.05],
            ];
        } elseif ($fundType === 'infaq_terikat') {
            $allocations = [
                ['pos_name' => 'Program (80%)', 'pos_key' => 'program', 'percentage' => 80.0, 'amount' => $amount * 0.80],
                ['pos_name' => 'Amil (20%)',    'pos_key' => 'amil',    'percentage' => 20.0, 'amount' => $amount * 0.20],
            ];
        } else {
            $allocations = [
                ['pos_name' => 'Program (100%)', 'pos_key' => 'program', 'percentage' => 100.0, 'amount' => $amount],
            ];
        }

        foreach ($allocations as $alloc) {
            $this->allocations()->create($alloc);
        }
    }
}
