<?php

namespace App\Http\Controllers;

use App\Models\Surat_masuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuestController extends Controller
{
    public function index()
    {
        return view('guest.dashboard');
    }

    public function create()
    {
        return view('guest.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_surat'=> 'required',
            'instansi'=> 'required',
            'tgl_surat' => 'nullable|date',
            'perihal' => 'required',
            'file' => 'required',
        ]);

        $surat = new Surat_masuk();
        $surat->user_id = Auth::user()->id;
        $surat->no_surat = $request->no_surat;
        $surat->perihal = $request->perihal;
        $surat->instansi = $request->instansi;
        $surat->tgl_surat = $request->tgl_surat;
        $surat->save();

        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            $surat->addMediaFromRequest('file')
                ->toMediaCollection('file_surat_masuk');
        }

        return redirect()
            ->to(route('guest.surat.keluar.index'))
            ->withSuccess('Berhasil mengirimkan surat');
        
    }

    public function show(Surat_masuk $surat_masuk)
    {
        return view('guest.suratkeluar_show', compact('surat_masuk'));
    }

    public function surat()
    {
        $surat = Surat_masuk::where('user_id', Auth::user()->id)->with('media')->latest()->get();
        
        return view('guest.suratkeluar', compact('surat'));
    }
}