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
        'nama_bank',
        'no_rekening',
        'atas_nama_rekening',
        'qris_image',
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

    /**
     * Hitung kuota kamar Admin Kos berdasarkan paket langganan aktif atau paket gratis (uji coba).
     */
    public function currentRoomQuota(): array
    {
        $langgananAktif = $this->langganan()
            ->with('paket')
            ->where('status', 'aktif')
            ->where(function ($q) {
                $q->whereNull('tanggal_berakhir')
                    ->orWhereDate('tanggal_berakhir', '>=', today());
            })
            ->latest()
            ->first();

        if ($langgananAktif && $langgananAktif->paket) {
            $namaPaket = $langgananAktif->paket->nama_paket;
            $batasKamar = max(1, (int) $langgananAktif->paket->batas_kamar);
        } else {
            $paketFree = PaketLangganan::where('harga', 0)->orderBy('id_paket')->first();
            $namaPaket = $paketFree?->nama_paket ?? 'Paket Free (Uji Coba)';
            $batasKamar = max(1, (int) ($paketFree?->batas_kamar ?? 10));
        }

        $terpakai = Kamar::whereHas('kos', fn ($q) => $q->where('id_admin_kos', $this->id_admin_kos))->count();
        $sisa = max(0, $batasKamar - $terpakai);

        return [
            'nama_paket' => $namaPaket,
            'batas_kamar' => $batasKamar,
            'terpakai' => $terpakai,
            'sisa' => $sisa,
            'penuh' => $terpakai >= $batasKamar,
        ];
    }

    /**
     * Nonaktifkan akun secara otomatis jika masa uji coba/langganan telah berakhir.
     */
    public function deactivateIfExpired(): bool
    {
        if ($this->status_akun !== 'aktif' || ! $this->isTrialExpiredWithoutSubscription()) {
            return false;
        }

        $this->update(['status_akun' => 'nonaktif']);

        Notifikasi::create([
            'id_admin_kos' => $this->id_admin_kos,
            'judul' => 'Masa Uji Coba / Langganan Berakhir',
            'pesan' => 'Akun Anda dinonaktifkan otomatis karena masa uji coba atau langganan telah berakhir.',
            'tanggal' => now(),
            'status' => 'belum_dibaca',
        ]);

        $adminSuper = AdminSuper::first();
        if ($adminSuper) {
            Notifikasi::create([
                'id_admin_super' => $adminSuper->id_admin_super,
                'id_admin_kos' => $this->id_admin_kos,
                'judul' => 'Mitra Dinonaktifkan Otomatis',
                'pesan' => "Akun {$this->nama} dinonaktifkan otomatis karena masa uji coba atau langganan telah berakhir.",
                'tanggal' => now(),
                'status' => 'belum_dibaca',
            ]);
        }

        return true;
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
