@extends('dashboard.v_template')
@section('title', 'Dashboard')

@section('content')
    <!-- Preloader -->
    <div class="preloader flex-column justify-content-center align-items-center">
        <img class="animation__shake" src="{{ asset('img/logo1.png') }}" alt="MAN 1 KOTA BENGKULU" height="80" width="80">
    </div>
    <div class="container-fluid">

        <!-- Small boxes (Stat box) -->
        <div class="card">
            <div class="card-box">
                <div class="row align-items-center">
                    <div class="col-md-8 col-4">
                        <h4 class="font-20 weight-100 mb-7 ml-3 text-capitalize">
                            Welcome back <div class="weight-100 font-30 text-blue">{{ auth()->user()->name }}!</div>
                        </h4>
                        <p class="font-18 max-width-100 ml-3 mb-0 ">Di Sistem Informasi Pengelolaan Surat Masuk dan
                            Surat Keluar<br>MAN 1 KOTA BENGKULU ...
                        </p>
                    </div>
                    <div class="col-md-4 col-4">
                        <img src="img/banner.png" alt="">
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- ./col -->
            <div class="col-lg-4 col-4">
                <!-- small box -->
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>{{ $count['guest'] }}</h3>

                        <p>Guest User</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-person-add"></i>
                    </div>
                    <a href="{{ route('dashboard.guest.index') }}" class="small-box-footer">Open <i
                            class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-4 col-4">
                <!-- small box -->
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>{{ $count['surat_masuk'] }}</h3>

                        <p>Arsip Surat masuk</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-email-unread"></i>
                    </div>
                    <a href="{{ route('dashboard.surat_masuk.index') }}" class="small-box-footer">Open <i
                            class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-4 col-4">
                <!-- small box -->
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>{{ $count['surat_keluar'] }}</h3>

                        <p>Arsip Surat Keluar</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-email"></i>
                    </div>
                    <a href="{{ route('dashboard.surat_keluar.index') }}" class="small-box-footer">Open <i
                            class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <!-- ./col -->
        </div>
        <!-- /.row -->
        <!-- Main row -->
        <section>
            <div class="row">
                <!-- Left col -->


                <!-- Responsive Table -->
                <div class="col-md-6">
                    <div class="card">
                        <h5 class="card-header">Surat Masuk</h5>

                        <div class="table-responsive text-nowrap">
                            <table class="table">
                                <thead>
                                    <tr class="text-nowrap">
                                        <th>#</th>
                                        <th>User</th>
                                        <th>Tanggal Masuk</th>
                                        <th>No. Surat</th>
                                        <th>Perihal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($overview['inbox'] as $inbox)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $inbox->user->name }}</td>
                                            <td>{{ $inbox->created_at->format('d M Y H:i') }}</td>
                                            <td>{{ $inbox->no_surat }}</td>
                                            <td>{{ $inbox->perihal }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if (count($overview['inbox']) > 0)
                            <div class="card-footer">
                                <div class="text-right">
                                    <a href="{{ route('dashboard.surat.suratmasuk') }}" class="btn btn-primary">Lihat
                                        Semua
                                        &raquo;</a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <!--/ Responsive Table -->

                <!-- TO DO List -->
                <div class="col-md-6">
                    <div class="card">
                        <h5 class="card-header">To Do List
                        </h5>
                        <ul class="list-group todo"></ul>
                        <div class="card-footer clearfix">
                            <a href="#" class="btn btn-primary float-right" data-toggle="modal"
                                data-target="#add-task-modal"><i class="fa fa-plus"></i> Tambah</a>
                        </div>

                        <!-- /.card-body -->

                    </div>
                </div>


            </div>
    </div>
    </section>
    <div class="modal fade" id="add-task-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Tambah Tugas</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="#" method="post" id="add-task-form">
                    @csrf

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="title">Judul:</label>
                            <input type="text" name="title" id="title" class="form-control title-field" required>

                            <div class="title-error"></div>
                        </div>

                        <div class="form-group">
                            <label for="due-date">Tanggal Batas Waktu:</label>
                            <input type="text" name="due_date" id="due-date" class="form-control due_date-field"
                                required="required">

                            <div class="due_date-error"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>
    </div>

@endsection

<!-- Modal -->
@push('custom_js')
    <script>
        $('#due-date').datepicker({
            language: 'en',
            minDate: new Date(), // Now can select only dates, which goes after today
            timepicker: true,
            dateFormat: 'yyyy-mm-dd',
            timeFormat: 'hh:ii:00'
        });

        function loadTasks() {
            let url = '{{ route('api.tasks.index', ['display' => 'unfinished']) }}';
            let container = document.querySelector('.todo');

            fetch(url)
                .then(res => res.json())
                .then(res => {
                    $('.todo').empty();
                    let data = res.data;

                    for (let i in data) {
                        let _element = document.createElement('li');
                        _element.setAttribute('data-id', data[i]['id']);
                        _element.classList.add('list-group-item');

                        if (data[i]['finish_at'] != null) {
                            _element.classList.add('done');
                        }

                        let date = new Date(data[i]['due_date']);
                        let _day = date.getDate();
                        let _month = date.getMonth();
                        let _year = date.getFullYear();

                        let _hour = date.getHours();
                        let _minutes = date.getMinutes();

                        _element.innerHTML = `<label for="${data[i]['id']}">
                                    <input type="checkbox" name="task" class="task" value="${data[i]['id']}">
                                    &nbsp; ${data[i]['title']}
                                    (${date.toLocaleDateString()} ${_hour}:${_minutes})
                                </label>`;
                        container.append(_element)
                    }

                });
        }

        loadTasks();

        $(document).on('change', '.todo-check', function(e) {
            e.preventDefault();

            let id = $(this).attr('data-id');

            fetch(`{{ route('api.tasks.update', false) }}/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'update_status',
                    id: id,
                })
            })
        })

        let addTaskForm = document.querySelector('#add-task-form');

        $('#add-task-modal').on('show.bs.modal', function(event) {
            if (addTaskForm.querySelector('.title-field').classList.contains('is-invalid')) {
                addTaskForm.querySelector('.title-field').classList.remove('is-invalid');
                addTaskForm.querySelector('.title-field').value = '';
                addTaskForm.querySelector('.title-error').classList.remove('text-danger');
                addTaskForm.querySelector('.title-error').innerHTML = '';
            }

            if (addTaskForm.querySelector('.due_date-field').classList.contains('is-invalid')) {
                addTaskForm.querySelector('.due_date-field').classList.remove('is-invalid');
                addTaskForm.querySelector('.due_date-field').value = '';
                addTaskForm.querySelector('.due_date-error').classList.remove('text-danger');
                addTaskForm.querySelector('.due_date-error').innerHTML = '';
            }
        });

        addTaskForm.addEventListener('submit', function(e) {
            e.preventDefault();

            let titleField = addTaskForm.querySelector('#title');
            let dueDateField = addTaskForm.querySelector('#due-date');

            fetch('{{ route('api.tasks.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        title: titleField.value,
                        due_date: dueDateField.value
                    })
                })
                .then(res => res.json())
                .then(res => {
                    if (res.error == true) {
                        let errors = res.errors;

                        for (let key in errors) {
                            addTaskForm.querySelector(`.${key}-field`)
                                .classList.add('is-invalid');

                            for (i in errors[key]) {
                                let msg = errors[key][i];

                                let err = addTaskForm.querySelector(`.${key}-error`);
                                err.classList.add('text-danger')
                                err.innerHTML = msg;
                            }
                        }
                    } else {
                        if (res.code == 201) {
                            addTaskForm.querySelector('.title-field').classList.remove('is-invalid');
                            addTaskForm.querySelector('.title-field').value = '';
                            addTaskForm.querySelector('.title-error').classList.remove('text-danger');
                            addTaskForm.querySelector('.title-error').innerHTML = '';

                            addTaskForm.querySelector('.due_date-field').classList.remove('is-invalid');
                            addTaskForm.querySelector('.due_date-field').value = '';
                            addTaskForm.querySelector('.due_date-error').classList.remove('text-danger');
                            addTaskForm.querySelector('.due_date-error').innerHTML = '';

                            Swal.fire(
                                'Berhasil!',
                                'Berhasil menambahkan tugas baru',
                                'success'
                            );

                            loadTasks();
                        }
                    }
                })
        });

        $(document).on('click', '.task', function(e) {
            let id = $(this).val();

            fetch(`{{ route('api.tasks.update', false) }}/${id}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        _method: 'PUT',
                        action: 'update_status',
                    })
                })
                .then(res => res.json())
                .then(res => {
                    if (res.status == true) {
                        Toastify({
                            text: "Tugas ditandai selesai",
                            duration: 3000,
                            gravity: "top", // `top` or `bottom`
                            position: "right", // `left`, `center` or `right`
                            stopOnFocus: true, // Prevents dismissing of toast on hover
                            style: {
                                background: "linear-gradient(to right, #00b09b, #96c93d)",
                            }
                        }).showToast();

                        loadTasks();
                    }
                })
                .catch(error => {
                    console.log(error);
                });
        })
    </script>
@endpush
