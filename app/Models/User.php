<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    public const ROLE_LABELS = [
        'ketua'      => 'Kepala Lembaga',
        'penghimpun' => 'Bagian Penghimpunan',
        'penyalur'   => 'Bagian Pendayagunaan',
        'keuangan'   => 'Bagian Keuangan',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function getRoleLabelAttribute(): string
    {
        $roleName = $this->getRoleNames()->first();

        return self::ROLE_LABELS[$roleName] ?? ($roleName ? ucfirst($roleName) : 'Admin');
    }
}
