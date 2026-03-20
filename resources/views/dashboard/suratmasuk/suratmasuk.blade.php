@extends('dashboard.v_template')
@section('title', 'Arsip Surat Masuk')

@section('right_title')
    <a href="{{ route('dashboard.surat_masuk.create') }}" class="btn btn-primary btn-sm float-right">Tambah
        Data Surat Masuk</a>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                <!-- /.card -->
                <div class="card full-height">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title">Data Surat Masuk</div>
                            <div class="d-flex justify-content-between">
                                <span></span>
                                <select class="form-control select-year" style="width: 20%;">
                                    <option value="0">Semua Tahun</option>
                                    @foreach ($years as $year)
                                        <option value="{{ $year }}"
                                            @if ($getYear == $year) selected @endif>{{ $year }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- /.card-header -->
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Tgl Masuk</th>
                                        <th>Instansi</th>
                                        <th>Tgl Surat</th>
                                        <th>No Surat</th>
                                        <th>Perihal</th>
                                        {{-- <th>File</th> --}}
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($surat_masuks as $row)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $row->created_at->translatedFormat('l, d F Y H:i') }}</td>
                                            <td>{{ $row->instansi }}</td>
                                            <td>{{ $row->tgl_surat }}</td>
                                            <td>{{ $row->no_surat }}</td>
                                            <td>{{ $row->perihal }}</td>
                                            {{-- <td>
                                                <a href="{{ $row->media[0]->getFullUrl() }}" target="_blank" rel="noopener noreferrer">
                                                    {{ $row->media[0]->file_name }}
                                                </a>
                                            </td> --}}
                                            <td>
                                                <a href="{{ route('dashboard.surat_masuk.show', $row->id) }}"
                                                    class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td>Data Masih Kosong</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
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

    <script>
        let selectYear = document.querySelector('.select-year');
        selectYear.addEventListener('change', function(e) {
            e.preventDefault();

            let year = selectYear.value;
            window.location = `{{ route('dashboard.surat_masuk.index') }}?year=${year}`;
        });
    </script>
@endsection
