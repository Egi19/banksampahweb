<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Warga extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'warga';

    protected $primaryKey = 'warga_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'warga_id', // pastikan ini ada!
        'no_registrasi', 'nik', 'nama_lengkap', 'jenis_kelamin',
        'tempat_lahir', 'tanggal_lahir', 'no_hp', 'email',
        'username', 'password', 'alamat_lengkap', 'foto', 'status'
    ];

    public function saldo()
    {
        return $this->hasOne(\App\Models\Saldo::class, 'warga_id');
    }

    public function transaksi()
    {
        return $this->hasMany(\App\Models\Transaksi::class, 'warga_id');
    }
}
