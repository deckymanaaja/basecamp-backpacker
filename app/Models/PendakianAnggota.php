<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PendakianAnggota
 *
 * @property int $pendaftaran_pendakian_id
 * @property string $nama
 * @property int $umur
 * @property string $jenis_kelamin
 */
class PendakianAnggota extends Model
{
    protected $table = 'pendakian_anggota';

    protected $fillable = [
        'pendaftaran_pendakian_id',
        'nama',
        'umur',
        'jenis_kelamin'
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(PendaftaranPendakian::class);
    }
}
