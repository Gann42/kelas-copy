<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Walas extends Model
{
    use HasFactory;

    protected $table = 'datawalas';
    protected $primaryKey = 'idwalas';

    protected $fillable = [
        'jenjang',
        'namakelas',
        'tahunajaran',
        'idguru',
    ];

    protected $appends = [
        'display_nama',
    ];

    public function getDisplayNamaAttribute(): string
    {
        $jenjang = trim((string) $this->jenjang);
        $nama = trim((string) $this->namakelas);

        if ($jenjang === '' || preg_match('/^' . preg_quote($jenjang, '/') . '(?:[\s\-]|$)/i', $nama)) {
            return $nama;
        }

        return $jenjang . ' ' . $nama;
    }

   public function guru()
{
return $this->belongsTo(guru::class, 'idguru');
}
public function kelas()
{
return $this->hasMany(kelas::class, 'idwalas');
}

    public function kbm()
    {
        return $this->hasMany(kbm::class, 'idwalas', 'idwalas');
    }
}

