<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class PendaftaranPendakian
 *
 * @property int $id
 * @property int $user_id
 * @property string $nama_ketua
 * @property string $status
 */
class PendaftaranPendakian extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran_pendakian';

    protected $fillable = [
        'user_id',
        'nama_ketua',
        'umur_ketua',
        'jenis_kelamin',
        'kontak',
        'kontak_darurat',
        'jenis_identitas',
        'tanggal_mulai',
        'tanggal_selesai',
        'file_identitas',
        'surat_sehat',
        'status'
    ];

    public function anggota()
    {
        return $this->hasMany(PendakianAnggota::class);
    }
}
