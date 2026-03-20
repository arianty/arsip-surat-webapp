<?php

namespace App\Models;

use Carbon\Carbon;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Surat_masuk extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $table = 'surat_masuks';

    protected $fillable = [
        'tgl_masuk', 'no_berkas', 'instansi', 'tgl_surat', 'no_surat', 'perihal', 'aksi',
    ];

    protected $hidden = [];

    public function getTglSuratAttribute()
    {
        return Carbon::parse($this->attributes['tgl_surat'])->translatedFormat('l, d F Y');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}