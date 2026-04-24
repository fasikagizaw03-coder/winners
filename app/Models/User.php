<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'company_id',
        'name',
        'email',
        'password',
        'role',
        'avatar_path',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function kpiValues(): HasMany
    {
        return $this->hasMany(KpiValue::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === UserRole::SuperAdmin;
    }

    public function isCompanyAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isTeamUser(): bool
    {
        return $this->role === UserRole::User;
    }

    public function canEnterKpi(): bool
    {
        return in_array($this->role, [UserRole::Admin, UserRole::User], true);
    }

    public function profilePhotoUrl(): ?string
    {
        if ($this->avatar_path === null || $this->avatar_path === '') {
            return null;
        }

        return Storage::disk('public')->url($this->avatar_path);
    }

    /**
     * Avatar shown in the top navbar (AdminLTE user menu).
     */
    public function adminlte_image(): string
    {
        return $this->profilePhotoUrl()
            ?? 'https://ui-avatars.com/api/?name='.rawurlencode($this->name).'&size=64&background=3d5a80&color=ffffff&bold=true';
    }
}
