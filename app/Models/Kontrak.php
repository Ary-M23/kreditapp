<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kontrak extends Model
{
    protected $table = 'kontrak';
    protected $primaryKey = 'kontrak_no';
    public $incrementing = false;
    protected $keyType = 'string';

    public function jadwalAngsurans()
    {
        return $this->hasMany(JadwalAngsuran::class, 'kontrak_no', 'kontrak_no');
    }
}
