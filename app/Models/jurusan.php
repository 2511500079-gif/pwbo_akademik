<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class jurusan extends Model
{
    use HasFactory;

    protected $table = 'jurusan';

    //kolom yang boleh diisi massal via create() atau update()
    protected $fillable = ['nama_jurusan'];

    public function mahasiswa()
    {
        return $this->hasMany(mahasiswa::class, 'jurusan_id');
    }
}
