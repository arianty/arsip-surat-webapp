@extends('guest.template')
@section('title', 'Data Surat Keluar')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                <!-- /.card -->

                <div class="card">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title">Data Surat Keluar</div>
                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="table-responsive">
                        <table class="table table-condensed table-striped table-hover">
                            <tr>
                                <td>No. Surat</td>
                                <td><strong>{{ $surat_masuk->no_surat }}</strong></td>
                            </tr>
                            <tr>
                                <td>Asal Instansi</td>
                                <td><strong>{{ $surat_masuk->instansi }}</strong></td>
                            </tr>
                            <tr>
                                <td>Perihal</td>
                                <td><strong>{{ $surat_masuk->perihal }}</strong></td>
                            </tr>
                            <tr>
                                <td>Tanggal Surat</td>
                                <td><strong>{{ $surat_masuk->tgl_surat }}</strong></td>
                            </tr>
                            <tr>
                                <td>Tanggal Masuk</td>
                                <td><strong>{{ $surat_masuk->created_at->translatedFormat('l, d F Y H:i') }}</strong></td>
                            </tr>
                            <tr>
                                <td>File</td>
                                <td><strong><a href="{{ $surat_masuk->media[0]->getFullUrl() }}" target="_blank"
                                            rel="noopener noreferrer">{{ $surat_masuk->media[0]->file_name }}</a></strong>
                                </td>
                            </tr>
                        </table>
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
