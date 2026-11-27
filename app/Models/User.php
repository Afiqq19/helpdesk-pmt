<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',      // admin, manager, supervisor, technician, user
        
        // --- DATA LENGKAP PEGAWAI ---
        'nipp',      // Nomor Induk Pegawai
        'unit',      // Unit Kerja (Divisi)
        'phone',     // Nomor HP / WhatsApp
        'avatar',    // Foto Profil
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ==========================================
    // RELASI (RELATIONSHIPS) - PERBAIKAN
    // ==========================================

    /**
     * 1. Relasi 'tickets' -> Dipakai oleh MANAGER Dashboard
     * (Menghitung tiket yang dikerjakan teknisi)
     */
    public function handledTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'technician_id');
    }

    // 2. Relasi 'tickets' -> Untuk kompatibilitas (jika ada controller lain yg pakai nama ini)
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'technician_id');
    }

    // 3. Relasi 'reportedTickets' -> Untuk User Pelapor
    public function reportedTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'user_id');
    }
}