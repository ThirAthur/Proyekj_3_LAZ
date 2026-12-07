<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Muzaki extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'phone', 'address', 'type', 'identity_number'];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
