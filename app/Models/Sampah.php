<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sampah extends Model
{
    use HasFactory;

    protected $table = 'sampah';

    protected $primaryKey = 'sampah_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'sampah_id',
        'nama_sampah',
        'harga_per_kg',
        'gambar'
    ];

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'sampah_id');
    }
}
