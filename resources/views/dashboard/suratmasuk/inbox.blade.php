@extends('dashboard.v_template')
@section('title', 'Surat Masuk')

@section('content')
    <div class="row">
        <!-- /.col -->
        <div class="col-md-12">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Surat Masuk</h3>

                    {{-- <div class="card-tools">
                        <div class="input-group input-group-sm">
                            <input type="text" class="form-control" placeholder="Search Mail">
                            <div class="input-group-append">
                                <div class="btn btn-primary">
                                    <i class="fas fa-search"></i>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                    <!-- /.card-tools -->
                </div>
                <!-- /.card-header -->
                <div class="card-body p-0">
                    {{-- <div class="mailbox-controls">
                        <!-- Check all button -->
                        <button type="button" class="btn btn-default btn-sm checkbox-toggle"><i class="far fa-square"></i>
                        </button>
                        <div class="btn-group">
                            <button type="button" class="btn btn-default btn-sm">
                                <i class="far fa-trash-alt"></i>
                            </button>
                            <button type="button" class="btn btn-default btn-sm">
                                <i class="fas fa-reply"></i>
                            </button>
                            <button type="button" class="btn btn-default btn-sm">
                                <i class="fas fa-share"></i>
                            </button>
                        </div>
                        <!-- /.btn-group -->
                        <button type="button" class="btn btn-default btn-sm">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                        <div class="float-right">
                            1-50/200
                            <div class="btn-group">
                                <button type="button" class="btn btn-default btn-sm">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                                <button type="button" class="btn btn-default btn-sm">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                            <!-- /.btn-group -->
                        </div>
                        <!-- /.float-right -->
                    </div> --}}
                    <div class="table-responsive mailbox-messages">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Terima</th>
                                    <th>User</th>
                                    <th>Tanggal Masuk</th>
                                    <th>Instansi</th>
                                    <th>No. Surat</th>
                                    <th>Perihal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mails as $mail)
                                    <tr>
                                        <td>
                                            <div class="icheck-primary">
                                                <input type="checkbox" class="check" value="{{ $mail->id }}"
                                                    id="check-{{ $mail->id }}">
                                                <label for="check-{{ $mail->id }}"></label>
                                            </div>
                                        </td>
                                        <td class="mailbox-name">
                                            {{ $mail->user->name }}
                                        </td>
                                        <td class="mailbox-subject">
                                            {{ $mail->created_at->translatedFormat('l, d F Y H:i') }}
                                        </td>
                                        <td class="mailbox-attachment">{{ $mail->instansi }}</td>
                                        <td class="mailbox-date">{{ $mail->no_surat }}</td>
                                        <td class="mailbox-date">{{ $mail->perihal }}</td>
                                        <td class="mailbox-date">
                                            <a href="{{ route('dashboard.surat_masuk.show', $mail->id) }}"
                                                class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                                            <a href="{{ route('dashboard.surat.suratmasuk.approve', $mail->id) }}"
                                                class="btn btn-info btn-sm"><i class="fas fa-check"></i></a>
                                            {{-- <a href="{{ route('dashboard.surat.suratmasuk.delete', $mail->id) }}"
                                                class="btn btn-info btn-sm"><i class="fas fa-trash"></i></a> --}}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <!-- /.table -->
                    </div>
                    <!-- /.mail-box-messages -->
                </div>
                <!-- /.card-body -->
                <div class="card-footer p-0">
                    <div class="mailbox-controls">
                        <!-- Check all button -->
                        <input type="checkbox" class="checkbox-toggle mx-2 ml-3" style="transform: scale(1.5)"
                            name="select_all" value="true">
                        <button type="button" class="btn btn-default btn-sm approve-all">
                            Terima yang ditandai
                        </button>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->

    <form action="{{ route('dashboard.surat.suratmasuk.bulk_approve') }}" method="post" id="approve-form">
        <input type="hidden" name="id" value="" id="ids">
        @csrf
    </form>

    <script>
        let checkAllBtn = document.querySelector('.checkbox-toggle');
        let allCheckboxs = document.querySelectorAll('.check');

        checkAllBtn.addEventListener('click', function(e) {
            let isChecked = checkAllBtn.checked;

            allCheckboxs.forEach((check) => {
                check.checked = isChecked;
            })
        });

        let approveAllBtn = document.querySelector('.approve-all');
        approveAllBtn.addEventListener('click', function(e) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Yakin ingin menerima semua item yang ditandai?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Terima',
                cancelButtonText: 'Batal',
            }).then((result) => {
                let approveForm = document.querySelector('#approve-form');
                let ids = approveForm.querySelector('#ids');
                let _ids = [];

                allCheckboxs.forEach((item) => {
                    let id = item.value;

                    if (item.checked) {
                        _ids.push(id);
                    }
                });

                ids.value = _ids;
                approveForm.submit();
            })
        });
    </script>
@endsection
