<?php

namespace App\Http\Controllers;

use App\Models\surat_keluar;
use Exception;
use ZipArchive;
use HTMLtoOpenXML\Parser;
use Illuminate\Http\Request;

class ComposeController extends Controller
{
    public function paragraf()
    {
        return view('dashboard.create.paragraf');
    }

    public function create_paragraf(Request $request)
    {
        $parser = new Parser();

        $custom_templateName = public_path('template_surat/paragraf.docx');

        $no_surat = $request->no_surat;
        $lampiran = $request->lampiran;
        $perihal = $request->perihal;
        $tanggal_masehi = $request->tanggal_masehi;
        $tanggal_hijriah = $request->tanggal_hijriah;
        $kepada = $request->kepada;
        $tempat = $request->tempat_tujuan;
        $isi = $parser->fromHTML($request->isi);

        $fileName = $perihal . '-' . time() . '.docx';

        $main_dir   = "mail-composer";
        $basefull_path = $main_dir . '/' . $fileName;

        try {
            if (!file_exists($main_dir)) {
                mkdir($main_dir);
            }

            copy($custom_templateName, $basefull_path);

            $myLiveZip_data = new ZipArchive;

            if ($myLiveZip_data->open($basefull_path) == true) {
                $key_file_name = 'word/document.xml';
                $dataMsg = $myLiveZip_data->getFromName($key_file_name);

                $dataMsg = str_replace("nomor_surat", $no_surat, $dataMsg);
                $dataMsg = str_replace("lampiran", $lampiran, $dataMsg);
                $dataMsg = str_replace("perihal", $perihal, $dataMsg);
                $dataMsg = str_replace("tanggal_masehi", $tanggal_masehi, $dataMsg);
                $dataMsg = str_replace("tanggal_hijriah", $tanggal_hijriah, $dataMsg);
                $dataMsg = str_replace("kepada", $kepada, $dataMsg);
                $dataMsg = str_replace("tempat", $tempat, $dataMsg);
                $dataMsg = str_replace("isi_surat", $isi, $dataMsg);

                $myLiveZip_data->addFromString($key_file_name, $dataMsg);
                $myLiveZip_data->close();

                $data = new surat_keluar();
                $data->no_surat = $no_surat;
                $data->tujuan = $kepada . ' ' . $tempat;
                $data->tgl_surat = $request->tgl_surat;
                $data->perihal = $perihal;
                $data->file = $fileName;
                $data->save();

                return response()
                    ->download($basefull_path);
            }
        } catch (Exception $exc) {
            dd($exc);
        }
    }
}