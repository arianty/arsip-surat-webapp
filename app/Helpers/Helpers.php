<?php

use App\Models\Surat_masuk;

if (!function_exists('getInboxCount')) {
    function getInboxCount()
    {
        return Surat_masuk::where('status', false)->count();
    }
}