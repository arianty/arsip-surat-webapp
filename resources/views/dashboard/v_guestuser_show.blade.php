
@extends('dashboard.v_template')
@section('title', $user->name)

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                <!-- /.card -->

                <div class="card">
                    <!-- /.card-header -->
                    <div class="table-responsive">
                        <table class="table table-striped table-consendsed">
                            <tr>
                                <td>Nama</td>
                                <td><strong>{{ $user->name }}</strong></td>
                            </tr>
                            <tr>
                                <td>Email</td>
                                <td><strong>{{ $user->email }}</strong></td>
                            </tr>
                            <tr>
                                <td>Instansi</td>
                                <td><strong>{{ $user->instansi }}</strong></td>
                            </tr>
                            <tr>
                                <td>No. HP</td>
                                <td><strong>{{ $user->no_hp }}</strong></td>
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
@endsection
