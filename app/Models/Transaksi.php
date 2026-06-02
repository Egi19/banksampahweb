<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $primaryKey = 'transaksi_id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'transaksi_id',
        'kode_transaksi',
        'warga_id',
        'petugas_id',
        'tanggal_transaksi'
    ];

    public function warga()
    {
        return $this->belongsTo(Warga::class, 'warga_id');
    }

    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'petugas_id');
    }

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'transaksi_id');
    }

    public function getRouteKeyName()
    {
        return 'transaksi_id';
    }
}
