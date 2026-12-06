<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return in_array($this->role, [
            UserRole::Salesperson,
            UserRole::Admin,
            UserRole::Superadmin,
        ], true);
    }

    public function isSalesperson(): bool
    {
        return $this->role === UserRole::Salesperson;
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isSuperadmin(): bool
    {
        return $this->role === UserRole::Superadmin;
    }

    public function isStaffAdmin(): bool
    {
        return $this->role?->isAtLeast(UserRole::Admin) ?? false;
    }

    public function canManageUsers(): bool
    {
        return $this->isSuperadmin();
    }

    public function canManageCatalogue(): bool
    {
        return $this->isStaffAdmin();
    }

    public function canManageFinanceBooks(): bool
    {
        return $this->isStaffAdmin();
    }

    public function canViewFinancialStatements(): bool
    {
        return $this->isStaffAdmin();
    }

    public function canDeleteSales(): bool
    {
        return $this->isStaffAdmin();
    }

    /** @return HasMany<Sale, $this> */
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    /** @return HasMany<Payment, $this> */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
