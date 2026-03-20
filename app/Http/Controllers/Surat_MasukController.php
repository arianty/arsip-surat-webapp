<?php

namespace App\Http\Controllers;

use App\Models\Surat_masuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class Surat_MasukController extends Controller
{
    public function index(Request $request)
    {
        $years = [2011, 2012, 2013, 2014, 2015, 2016, 2017, 2018, 2019, 2020, 2021, 2022, 2023, 2024, 2025];
        $getYear = $request->get('year');
        $surat_masuks = Surat_masuk::with('media')->where('status', 1)
            ->when($getYear, function ($query) use ($getYear) {
                return ($getYear != 0) ? $query->whereYear('tgl_surat', $getYear) : $query;
            })
            ->latest()->get();

        return view('dashboard.suratmasuk.suratmasuk', compact('surat_masuks', 'years', 'getYear'));
    }

    public function create()
    {
        return view('dashboard.suratmasuk.create');
    }

    public function store(Request $request)
    {
        // $validator = Validator::make($request->all(), [
        //     'no_surat' => 'required',
        //     'instansi' => 'required',
        //     'tgl_surat' => 'nullable|date',
        //     'perihal' => 'required',
        //     'file' => 'required',
        //     'status' => true,
        // ]);

        // if ($validator->fails()) {
        //     return redirect()
        //         ->back()
        //         ->withInput()
        //         ->withErrors();
        // }

        $surat = new Surat_masuk();
        $surat->no_surat = $request->no_surat;
        $surat->perihal = $request->perihal;
        $surat->instansi = $request->instansi;
        $surat->tgl_surat = $request->tgl_surat;
        $surat->status = true;
        $surat->save();

        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            $surat->addMediaFromRequest('file')->toMediaCollection('file_surat_masuk');
        }

        return redirect()
            ->to(route('dashboard.surat_masuk.index'))
            ->withSuccess('Berhasil menambahkan data surat masuk');
    }

    public function inbox()
    {
        $mails = Surat_masuk::whereNotNull('user_id')->where('status', false)->get();

        return view('dashboard.suratmasuk.inbox', compact('mails'));
    }

    public function show(Surat_masuk $surat_masuk)
    {
        $surat_masuk->load(['media', 'user']);

        return view('dashboard.suratmasuk.suratmasuk_show', compact('surat_masuk'));
    }

    public function approve(Request $request, Surat_masuk $surat_masuk)
    {
        $surat_masuk->status = true;
        $surat_masuk->save();

        return redirect()
            ->back()
            ->withSuccess('Berhasil menerima pesan');
    }

    public function bulk_approve(Request $request)
    {
        $id = $request->id;
        if (!empty($id)) {
            $ids = explode(',', $id);

            if (is_array($ids) && count($ids) > 0) {
                foreach ($ids as $id) {
                    Surat_masuk::where('id', $id)->update(['status' => true]);
                }
            }
        }

        return redirect()
            ->back()
            ->withSuccess('Berhasil menerima pesan yang ditandai');
    }

    // public function delete(Request $request, Surat_masuk $surat_masuk)
    // {
    //     $surat_masuk->status = true;
    //     $surat_masuk->delete();

    //     return redirect()
    //         ->back()
    //         ->withSuccess('Berhasil menerima pesan');
    // }
}
