@extends('dashboard.v_template')
@section('title', 'Edit Surat Keluar')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                <!-- /.card -->
                <div class="card full-height">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title">Data Surat Keluar</div>
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('dashboard.surat_keluar.show', $surat_keluar->id) }}" class="btn btn-primary btn-sm ml-auto">Back</a>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('dashboard.surat_keluar.update', $surat_keluar->id) }}" method="post"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label>No Surat</label>
                                        <input class="form-control @error('no_surat') is-invalid @enderror" name="no_surat"
                                            type="text" placeholder="" value="{{ old('no_surat', $surat_keluar->no_surat) }}">

                                        @error('no_surat')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Tujuan Surat</label>
                                        <input class="form-control @error('tujuan') is-invalid @enderror" name="tujuan"
                                            type="text" placeholder="" value="{{ old('tujuan', $surat_keluar->tujuan) }}">

                                        @error('tujuan')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Tanggal Surat</label>
                                        <input class="form-control @error('tgl_surat') is-invalid @enderror"
                                            name="tgl_surat" type="date" placeholder="" value="{{ old('tgl_surat', $surat_keluar->tgl_surat_raw) }}">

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
                                        <input class="form-control @error('perihal') is-invalid @enderror" name="perihal"
                                            type="text" placeholder="" value="{{ old('perihal', $surat_keluar->perihal) }}">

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
                                                <input type="file" name="file"
                                                    class="custom-file-input @error('file') is-invalid @enderror"
                                                    id="exampleInputFile">
                                                <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                                            </div>
                                            <div class="input-group-append">
                                                <span class="input-group-text">Upload</span>
                                            </div>
                                        </div>

                                        <small class="text-muted">Pilih file baru untuk mengganti yang lama.</small>

                                        @error('file')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                </div>
                                <!-- /.col -->
                            </div>
                            <!-- /.row -->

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
