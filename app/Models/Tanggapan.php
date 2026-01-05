<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tanggapan extends Model
{
    use HasFactory;

    protected $table = 'tanggapan';

    protected $fillable = [
        'laporan_id',
        'user_id',
        'isi_tanggapan',
    ];

    /**
     * Relasi: Tanggapan untuk satu Laporan
     */
    public function laporan()
    {
        return $this->belongsTo(Laporan::class);
    }

    /**
     * Relasi: Tanggapan dibuat oleh satu User (Admin)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
