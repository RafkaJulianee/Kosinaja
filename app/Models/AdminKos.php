<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class AdminKos extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'tb_admin_kos';

    protected $primaryKey = 'id_admin_kos';

    protected $fillable = [
        'nama',
        'email',
        'google_id',
        'password',
        'no_hp',
        'avatar',
        'status_akun',
        'trial_ends_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'trial_ends_at' => 'datetime',
        ];
    }

    public function effectiveTrialEndsAt(): Carbon
    {
        if ($this->trial_ends_at) {
            return $this->trial_ends_at->copy();
        }

        return ($this->created_at ?? now())->copy()->addMonth();
    }

    public function hasActiveSubscription(): bool
    {
        if ($this->relationLoaded('langganan')) {
            return $this->langganan->contains(function (Langganan $item) {
                return $item->status === 'aktif'
                    && (! $item->tanggal_berakhir || $item->tanggal_berakhir->endOfDay()->isFuture());
            });
        }

        return $this->langganan()
            ->where('status', 'aktif')
            ->where(function ($q) {
                $q->whereNull('tanggal_berakhir')
                    ->orWhereDate('tanggal_berakhir', '>=', today());
            })
            ->exists();
    }

    public function isOnTrial(): bool
    {
        return ! $this->hasActiveSubscription() && $this->effectiveTrialEndsAt()->isFuture();
    }

    public function trialDaysRemaining(): int
    {
        $end = $this->effectiveTrialEndsAt();
        if ($end->isPast()) {
            return 0;
        }

        return max(1, (int) ceil(now()->floatDiffInDays($end)));
    }

    public function isTrialExpiredWithoutSubscription(): bool
    {
        return ! $this->hasActiveSubscription() && $this->effectiveTrialEndsAt()->isPast();
    }

    public function canBeDeactivatedBySuperAdmin(): bool
    {
        return $this->isTrialExpiredWithoutSubscription();
    }

    public function kos(): HasMany
    {
        return $this->hasMany(Kos::class, 'id_admin_kos', 'id_admin_kos');
    }

    public function langganan(): HasMany
    {
        return $this->hasMany(Langganan::class, 'id_admin_kos', 'id_admin_kos');
    }

    public function pembayaranSewa(): HasMany
    {
        return $this->hasMany(PembayaranSewa::class, 'id_admin_kos', 'id_admin_kos');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'id_admin_kos', 'id_admin_kos');
    }
}
