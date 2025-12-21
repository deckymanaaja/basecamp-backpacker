<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class PendakianAnggota
 *
 * @property int $pendaftaran_pendakian_id
 * @property string $nama
 */
class PendakianAnggota extends Model
{
    use HasFactory;

    protected $table = 'pendakian_anggota';

    protected $fillable = [
        'pendaftaran_pendakian_id',
        'nama',
        'umur',
        'jenis_kelamin'
    ];
}
