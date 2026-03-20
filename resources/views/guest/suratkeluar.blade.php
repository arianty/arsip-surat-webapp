@extends('guest.template')
@section('title', 'Surat Keluar')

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
                    <div class="card-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>No Surat</th>
                                    <th>Asal Instansi</th>
                                    <th>Tgl Surat</th>
                                    <th>Tgl Masuk</th>
                                    <th>Perihal</th>
                                    <th>File</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($surat as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->no_surat }}</td>
                                        <td>{{ $item->instansi }}</td>
                                        <td>{{ $item->tgl_surat }}</td>
                                        <td>{{ $item->created_at->translatedFormat('l, d F Y H:i') }}</td>
                                        <td>{{ $item->perihal }}</td>
                                        <td>
                                            <a href="{{ $item->media[0]->getFullUrl() }}" target="_blank" rel="noopener noreferrer">{{ $item->media[0]->file_name }}</a>
                                        </td>
                                        <td>
                                            <a href="{{ route('guest.surat.show', $item->id) }}" class="btn btn-info">Lihat</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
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
