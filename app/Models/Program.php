<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Program extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'category', 'is_main', 'parent_id', 'purpose',
        'target_fund', 'allocated_fund', 'start_date', 'end_date',
        'notes', 'status', 'proposed_by', 'approved_by', 'approved_at', 'rejection_reason'
    ];

    protected $casts = [
        'is_main'     => 'boolean',
        'start_date'  => 'date',
        'end_date'    => 'date',
        'approved_at' => 'datetime',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Program::class, 'parent_id');
    }

    public function proposedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'proposed_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function disbursements(): HasMany
    {
        return $this->hasMany(Disbursement::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft'            => 'Draft',
            'pending_approval' => 'Menunggu Persetujuan',
            'approved'         => 'Disetujui',
            'rejected'         => 'Ditolak',
            'completed'        => 'Selesai',
            default            => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'draft'            => 'gray',
            'pending_approval' => 'yellow',
            'approved'         => 'green',
            'rejected'         => 'red',
            'completed'        => 'blue',
            default            => 'gray',
        };
    }
}
