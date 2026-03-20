<?php

namespace App\Models;

use Illuminate\Support\Carbon;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class surat_keluar extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;
    protected $table = 'surat_keluars';

    protected $fillable = [
        'no_surat', 'tujuan', 'tgl_surat', 'perihal', 'file', 'aksi'
    ];

    protected $hidden = [];

    public $appends = ['tgl_surat_raw'];

    public function getTglSuratAttribute()
    {
        return Carbon::parse($this->attributes['tgl_surat'])->translatedFormat('l, d F Y');
    }
    
    public function getTglSuratRawAttribute()
    {
        return $this->attributes['tgl_surat'];
    }
}