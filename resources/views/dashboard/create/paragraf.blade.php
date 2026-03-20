@extends('dashboard.v_template')
@section('title', 'Buat Surat')

@section('custom_head')
    <script src="https://cdn.tiny.cloud/1/fz3s8yzvjo5mz3ctafuljo38xcxitrpwefngywmnkps8u9sd/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '#mytextarea',
            plugins: 'table',

        });
    </script>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-8">
                <div class="card">
                    <div class="card-body p-0 printpage">
                        <div class="print_head">
                            <table class="table th m-0 borderless" style="border-bottom: 3px;">
                                <tr class="bb2">
                                    <td class="border-none" width="20">
                                        <img alt="Logo 1" src="{{ asset('img/logo1.png') }}"
                                            class="img-fluid img img_logo img-responsive" style="width: 10%;">
                                    </td>
                                    <td class="text-center border-none">
                                        <h5>
                                            <span class="s1">MAN 1 KOTA BENGKULU</span>
                                            <br>
                                        </h5>

                                        <span class="address">
                                            <i><span class="s5">Jl. Cimanuk Km 6,5 Bengkulu RT/RW 01/01, Jalan Gedang, Kec. Gading Cempaka, Kota Bengkulu Prov. Bengkulu
                                                    <br>
                                                    Website: www.man1modelbengkulu.sch.id
                                                    </span></i>
                                        </span>
                                    </td>
                                    <td style="border-left: none;" width="20">
                                        <img alt="Logo 2" src="{{ asset('img/logo2.jpg') }}"
                                            class="img-fluid img_logo img-responsive">
                                    </td>
                                </tr>
                            </table>

                            <div style="border: 1px solid #333;" class="line-1"></div>
                            <div style="border: 2px solid #333; margin-bottom: 3px;"></div>

                            <table class="table borderless m-0 cc nn">
                                <tr>
                                    <td>
                                        Nomor
                                        <br>
                                        Lampiran
                                        <br>
                                        Perihal
                                    </td>
                                    <td>:<br>:<br>:</td>
                                    <td>
                                        <span class="s6 nosurat">{no_surat}</span>
                                        <br>
                                        <span class="lampiran">{lampiran}</span>
                                        <br>
                                        <span class="s7 perihal">{perihal}</span </td>
                                    <td style="float:right">
                                        <span class="s8 tanggal_masehi">{tanggal_masehi}</span>
                                        <br>
                                        <span class="s8 tanggal_hijriah">{tanggal_hijriah}</span>
                                    </td>
                                </tr>
                            </table>

                            <table class="table borderless cc">
                                <tr>
                                    <td>
                                        Kepada Yth
                                        <br>
                                        <b><u><span class="s9 kepada">{kepada}</span></u></b>
                                        <br>
                                        Di -
                                        <br>
                                        <div style="text-indent: 25px;">
                                            <span class="s10 tempat">{tempat}</span>
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <table class="table borderless cc cn">
                                <tr>
                                    <td>
                                        <div class="txt1">
                                            <i><span class="s12">Asalamu’alaikum Warahmatullahi
                                                    Wabarakatuh</span></i>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <textarea name="" id="mytextarea" cols="30" rows="10"></textarea>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="txt1">
                                            <i><span class="s12">Wassalalmu'alaikum Warahmatullahi
                                                    Wabarakatuh</span></i>
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <table class="table borderless cc ccc">
                                <tr>
                                    <td style="padding-left: 120px;"></td>
                                    <td></td>
                                    <td>
                                        <span class="s24">Kepala MAN 1</span>

                                        <input type="text" class="form-control d-none p24" data-p="24" value="0">
                                        <br>
                                        <br>
                                        <br>
                                        <br>
                                        <span style="border-bottom: 2px solid #333">
                                            <span class="s25">Faisal Abdul Aziz, M.Ag. </span>
                                        </span>
                                        <br>
                                        <div style="text-indent: 15px;">
                                            <span class="s26">NIP. 150292112</span>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card">
                    <form action="{{ route('dashboard.compose.paragraf.create') }}" method="post" id="create-form"
                        target="_blank">
                        @csrf

                        <div class="card-body">
                            <div class="form-group">
                                <label for="nomor-surat">No. Surat</label>
                                <input type="text" name="no_surat" id="nomor-surat" class="form-control"
                                    value="{{ old('no_surat') }}" oninput="setText('.nosurat', this.value)">
                            </div>

                            <div class="form-group">
                                <label for="lampiran">Lampiran:</label>
                                <input type="text" class="form-control" id="lampiran" name="lampiran"
                                    oninput="setText('.lampiran', this.value)" value="{{ old('lampiran') }}">
                            </div>

                            <div class="form-group">
                                <label for="perihal">Perihal:</label>
                                <input type="text" class="form-control" id="perihal" name="perihal"
                                    oninput="setText('.perihal', this.value)" value="{{ old('perihal') }}" required>
                            </div>

                            <div class="form-group">
                                <label for="tgl_surat">Tanggal Surat:</label>
                                <input type="date" name="tgl_surat" id="tgl_surat" class="form-control">
                            </div>

                            <div class="form-group">
                                <label for="tanggal_masehi">Tanggal Masehi:</label>
                                <input type="text" class="form-control" id="tanggal_masehi" name="tanggal_masehi"
                                    oninput="setText('.tanggal_masehi', this.value)" value="{{ old('tanggal_masehi') }}">
                            </div>

                            <div class="form-group">
                                <label for="tanggal_hijriah">Tanggal Hijriah:</label>
                                <input type="text" class="form-control" id="tanggal_hijriah" name="tanggal_hijriah"
                                    oninput="setText('.tanggal_hijriah', this.value)"
                                    value="{{ old('tanggal_hijriah') }}">
                            </div>

                            <div class="form-group">
                                <label for="kepada">Tujuan:</label>
                                <input type="text" class="form-control" id="kepada" name="kepada"
                                    oninput="setText('.kepada', this.value)" value="{{ old('kepada') }}">
                            </div>

                            <div class="form-group">
                                <label for="tempat_tujuan">Tempat Tujuan:</label>
                                <input type="text" class="form-control" id="tempat_tujuan" name="tempat_tujuan"
                                    oninput="setText('.tempat', this.value)" value="{{ old('tempat_tujuan') }}">
                            </div>

                            <div class="form-group">
                                <label for="isi">Isi:</label>
                                <textarea name="isi" id="isi" class="form-control">{{ old('isi') }}</textarea>
                            </div>
                        </div>
                        <div class="card-footer">
                            <input type="submit" value="Buat Surat" class="btn btn-primary">
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
    <!-- /.container-fluid -->

    <script>
        let createForm = document.querySelector('#create-form');
        createForm.addEventListener('submit', function(e) {
            var myContent = tinymce.get("mytextarea").getContent();
            document.querySelector('#isi').value = myContent;

            console.log(myContent)
        });

        function setText(target, text) {
            document.querySelector(target).innerHTML = text;
        }
    </script>
@endsection
