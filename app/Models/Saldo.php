<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Saldo extends Model
{
    use HasFactory;

    protected $table = 'saldo';

    protected $primaryKey = 'saldo_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'saldo_id', 'warga_id', 'saldo', 'tanggal_update'
    ];

    public function warga()
    {
        return $this->belongsTo(Warga::class, 'warga_id');
    }

}
