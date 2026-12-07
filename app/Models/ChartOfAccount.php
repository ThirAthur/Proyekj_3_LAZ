<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChartOfAccount extends Model
{
    protected $fillable = ['code', 'name', 'type', 'fund_type', 'is_active'];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'coa_id');
    }

    public function disbursements(): HasMany
    {
        return $this->hasMany(Disbursement::class, 'coa_id');
    }
}
