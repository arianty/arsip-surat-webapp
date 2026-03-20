@extends('dashboard.v_template')
@section('title', 'Arsip Surat Keluar')

@section('right_title')
    <a href="{{ route('dashboard.surat_keluar.create') }}" class="btn btn-primary btn-sm float-right">Tambah
        Data Surat Keluar</a>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                <!-- /.card -->

                <div class="card">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title">Data Surat Keluar</div>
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
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>No Surat</th>
                                    <th>Tujuan</th>
                                    <th>Tgl Surat</th>
                                    <th>Perihal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($surat_keluars as $row)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $row->no_surat }}</td>
                                        <td>{{ $row->tujuan }}</td>
                                        <td>{{ $row->tgl_surat }}</td>
                                        <td>{{ $row->perihal }}</td>
                                        <td>
                                            <a href="{{ route('dashboard.surat_keluar.show', $row->id) }}"
                                                class="btn btn-sm btn-info"><i class="fa fa-eye"></i></a>
                                            <a href="{{ route('dashboard.surat_keluar.edit', $row->id) }}"
                                                class="btn btn-sm btn-warning"><i class="fa fa-edit"></i></a>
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
            window.location = `{{ route('dashboard.surat_keluar.index') }}?year=${year}`;
        });
    </script>
@endsection
