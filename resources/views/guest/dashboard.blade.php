@extends('guest.template')
@section('title', 'Dashboard')

@section('content')
    <!-- Preloader -->
    <div class="preloader flex-column justify-content-center align-items-center">
        <img class="animation__shake" src="{{ asset('img/logo1.png') }}" alt="MAN 1 KOTA BENGKULU" height="80" width="80">
    </div>

    <div class="row mb-3 text-center justify-content-center">
        <div class="col-8">
            <div class="card">
                <div class="card-body">
                    <img class="brand" src="{{ asset('img/logo1.png') }}" alt="MAN 1 KOTA BENGKULU" height="150"
                        width="150" mb-2>
                    <h2>Selamat Datang</h2>
                    <h2><b>{{ auth()->user()->name }}</b></h2>
                    <h5>Di Sistem Informasi Pengelolaan Surat Masuk dan Surat Keluar</h5>
                    <h5><b>MAN 1 KOTA BENGKULU</b></h5>
                </div>

            </div>
            <div class="justify-content-between mb-3">
                <a href="{{ route('guest.surat.create') }}" class="btn btn-primary btn ml-auto">Kirim Surat</a>
            </div>
        </div>

    </div>


    </div><!-- /.container-fluid -->
@endsection
