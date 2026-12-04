<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Biodata extends Model
{
    use HasFactory;

    /**
     * Field yang boleh diisi secara massal (anti mass assignment).
     */
    protected $fillable = [
        'user_id',
        'nim',
        'nama_lengkap',
        'program_studi',
        'jenis_kelamin',
        'tanggal_lahir',
        'no_hp',
        'alamat',
        'foto',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getProgramStudiLengkapAttribute(): string
    {
        return [
            'TI' => 'Teknik Informatika',
            'SI' => 'Sistem Informasi',
            'MI' => 'Manajemen Informatika',
        ][$this->program_studi] ?? $this->program_studi;
    }

    public function getJenisKelaminLengkapAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }
}
