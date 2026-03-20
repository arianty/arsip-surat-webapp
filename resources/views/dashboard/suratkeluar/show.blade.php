@extends('dashboard.v_template')
@section('title', 'Surat Keluar')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                <!-- /.card -->
                <div class="card full-height">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title">Data Surat Keluar</div>
                        </div>
                    </div>

                    <!-- /.card-header -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-condensed">
                            <tr>
                                <td>No. Surat</td>
                                <td><b>{{ $surat_keluar->no_surat }}</b></td>
                            </tr>
                            <tr>
                                <td>Perihal</td>
                                <td><b>{{ $surat_keluar->perihal }}</b></td>
                            </tr>
                            <tr>
                                <td>Tanggal Surat</td>
                                <td><b>{{ $surat_keluar->tgl_surat }}</b></td>
                            </tr>
                            <tr>
                                <td>Tujuan</td>
                                <td><b>{{ $surat_keluar->tujuan }}</b></td>
                            </tr>
                            <tr>
                                <td>Tanggal Keluar</td>
                                <td><b>{{ $surat_keluar->created_at->translatedFormat('l, d F Y H:i') }}</b></td>
                            </tr>
                            <tr>
                                <td>File Surat</td>
                                @if (isset($surat_keluar->media[0]))
                                    <td><b><a href="{{ $surat_keluar->media[0]->getFullUrl() }}" target="_blank"
                                                rel="noopener noreferrer">{{ $surat_keluar->media[0]->file_name }}</a></b>
                                    </td>
                                @else
                                    <td><b><a href="{{ asset('mail-composer/' . $surat_keluar->file) }}" target="_blank"
                                                rel="noopener noreferrer">{{ $surat_keluar->file }}</a></b>
                                    </td>
                                @endif
                            </tr>
                        </table>
                    </div>

                    <div class="card-footer text-right">
                        <a href="{{ route('dashboard.surat_keluar.edit', $surat_keluar->id) }}"
                            class="btn btn-sm btn-warning text-white"><i class="fa fa-edit"></i></a>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
    </section>
@endsection
