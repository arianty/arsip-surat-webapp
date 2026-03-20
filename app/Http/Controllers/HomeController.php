<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home()
    {
        return view('home');
    }
    // public function home()
    // {
    //     $data = [
    //         'nama_sekolah' => 'SDIT IQRA 1',
    //         'alamat'       => 'Jl. Semeru No.22, Kel. Sawah lebar, Kota Bengkulu, Provinsi Bengkulu',
    //         'kode_pos'     => '38338',
    //         'telpon'       => '0736-343258',
    //         'email'        => 'sditiqra1@gmail.com',
    //         'website'      => 'sditiqra1bengkulu.sch.id'
    //     ];
    //     return view('home', $data);
    // }
}