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
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('dashboard.surat_masuk.index') }}"
                                    class="btn btn-primary btn-sm ml-auto">Back</a>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('dashboard.surat_masuk.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label>No Surat</label>
                                        <input type="text" class="form-control @error('no_surat') is-invalid @enderror"
                                            name="no_surat" id="" value="{{ old('no_surat') }}" required>

                                        @error('no_surat')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Asal Instansi</label>
                                        <input type="text" class="form-control @error('instansi') is-invalid @enderror"
                                            name="instansi" id="" value="{{ old('instansi') }}" required>

                                        @error('instansi')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Tanggal Surat</label>
                                        <input type="date" class="form-control @error('tgl_surat') is-invalid @enderror"
                                            name="tgl_surat" id="" value="{{ old('tgl_surat') }}" required>

                                        @error('tgl_surat')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                </div>

                                <!-- /.col -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Perihal</label>
                                        <input type="text" class="form-control @error('perihal') is-invalid @enderror"
                                            name="perihal" id="" value="{{ old('perihal') }}" required>

                                        @error('perihal')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="exampleInputFile">File input</label>
                                        <div class="input-group">
                                            <div class="custom-file">
                                                <input type="file" name="file" class="custom-file-input"
                                                    id="exampleInputFile">
                                                <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <!-- /.col -->
                            </div>

                        </div>
                        <!-- /.card-body -->

                        <div class="card-footer">
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary ml-auto">Submit</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
    <!-- /.container-fluid -->
    </section>
@endsection
