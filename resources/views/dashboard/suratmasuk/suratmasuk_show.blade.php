@extends('dashboard.v_template')
@section('title', 'Surat Masuk')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                <!-- /.card -->
                <div class="card full-height">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title">Data Surat Masuk</div>
                        </div>
                    </div>

                    <!-- /.card-header -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-condensed">
                            <tr>
                                <td>Pengirim</td>
                                <td><b>{{ $surat_masuk->user->name ?? 'Tidak ada, diinputkan oleh admin' }}</b></td>
                            </tr>
                            <tr>
                                <td>Instansi</td>
                                <td><b>{{ $surat_masuk->instansi }}</b></td>
                            </tr>
                            <tr>
                                <td>No. Surat</td>
                                <td><b>{{ $surat_masuk->no_surat }}</b></td>
                            </tr>
                            <tr>
                                <td>Perihal</td>
                                <td><b>{{ $surat_masuk->perihal }}</b></td>
                            </tr>
                            <tr>
                                <td>Tanggal Surat</td>
                                <td><b>{{ $surat_masuk->tgl_surat }}</b></td>
                            </tr>
                            <tr>
                                <td>Tanggal Masuk</td>
                                <td><b>{{ $surat_masuk->created_at->translatedFormat('l, d F Y H:i') }}</b></td>
                            </tr>
                            <tr>
                                <td>File Surat</td>
                                <td><b><a href="{{ $surat_masuk->media[0]->getFullUrl() }}" target="_blank"
                                            rel="noopener noreferrer">{{ $surat_masuk->media[0]->file_name }}</a></b></td>
                            </tr>
                        </table>
                    </div>
                    <!-- /.card-body -->

                    @if ($surat_masuk->status == false)
                        <div class="card-footer">
                            <a href="{{ route('dashboard.surat.suratmasuk.approve', $surat_masuk->id) }}"
                                class="btn btn-primary"><i class="fa fa-check"></i> Terima Surat</a>
                        </div>
                    @endif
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
