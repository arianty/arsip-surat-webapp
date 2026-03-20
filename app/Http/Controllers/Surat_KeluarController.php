<?php

namespace App\Http\Controllers;

use App\Models\surat_keluar;
use Illuminate\Http\Request;


class Surat_KeluarController extends Controller
{
    public function index(Request $request)
    {
        $years = [2016, 2017, 2018, 2019, 2020, 2021, 2022, 2023, 2024, 2025];
        $getYear = $request->get('year');
        $surat_keluars = surat_keluar::with('media')
            ->when($getYear, function ($query) use ($getYear) {
                return ($getYear != 0) ? $query->whereYear('tgl_surat', $getYear) : $query;
            })
            ->latest()->get();


        return view('dashboard.suratkeluar.suratkeluar', compact('surat_keluars', 'years', 'getYear'));
    }

    public function create()
    {
        return view('dashboard.suratkeluar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_surat' => 'required',
            'tujuan' => 'required',
            'tgl_surat' => 'required',
            'perihal' => 'required',
            'file' => 'required',
        ]);

        $surat_keluar = new surat_keluar();
        $surat_keluar->no_surat = $request->no_surat;
        $surat_keluar->tujuan = $request->tujuan;
        $surat_keluar->tgl_surat = $request->tgl_surat;
        $surat_keluar->perihal = $request->perihal;
        $surat_keluar->save();

        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            $surat_keluar->addMediaFromRequest('file')
                ->toMediaCollection('file_surat_keluar');
        }

        return redirect()
            ->to(route('dashboard.surat_keluar.index'))
            ->withSuccess('Berhasil menambah data surat keluar');
    }

    public function show(surat_keluar $surat_keluar)
    {
        return view('dashboard.suratkeluar.show', compact('surat_keluar'));
    }

    public function edit(surat_keluar $surat_keluar)
    {
        return view('dashboard.suratkeluar.edit', compact('surat_keluar'));
    }

    public function update(Request $request, surat_keluar $surat_keluar)
    {
        $request->validate([
            'no_surat' => 'required',
            'tujuan' => 'required',
            'tgl_surat' => 'required',
            'perihal' => 'required',
            'file' => 'nullable',
        ]);

        $surat_keluar->no_surat = $request->no_surat;
        $surat_keluar->tujuan = $request->tujuan;
        $surat_keluar->tgl_surat = $request->tgl_surat;
        $surat_keluar->perihal = $request->perihal;
        $surat_keluar->save();

        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            if (isset($surat_keluar->media[0])) {
                $surat_keluar->media[0]->delete();
            }

            $surat_keluar->addMediaFromRequest('file')
                ->toMediaCollection('file_surat_keluar');
        }

        return redirect()
            ->to(route('dashboard.surat_keluar.show', $surat_keluar->id))
            ->withSuccess('Berhasil memperbarui data surat keluar');
    }
}