<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    /**
     * Kolom yang boleh diisi secara massal (Mass Assignment).
     */
    protected $fillable = [
        'ticket_code',
        'title',
        'description',
        'location',
        'status',
        'image_before',
        'image_after',
        'image_start_work', // Foto bukti mulai kerja
        'image_sparepart',  // Foto nota/sparepart (jika ada)
        'technician_id',
        'user_id',
        'technician_note',
        'rejection_note',   // <--- KOLOM BARU UNTUK ALASAN TOLAK
        'started_at',
        'finished_at'
    ];

    /**
     * Relasi ke Pembuat Tiket (Pelapor)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Teknisi
     */
    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }
}