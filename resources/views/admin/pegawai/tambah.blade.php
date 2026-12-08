@extends('layout.app')
@section('konten-title', 'Tambah Pegawai')

<style>
    .card-header-dark {
        background: linear-gradient(135deg, #800000 0%, #a50000 100%);
        padding: 20px 25px !important;
    }

    .card-form {
        border-radius: 20px !important;
        overflow: hidden;
        border: none;
    }

    .card-body {
        padding: 40px 45px !important;
    }

    .form-group {
        margin-bottom: 20px !important;
    }

    .label-custom {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: #6c757d;
        margin-bottom: 6px;
    }

    .custom-input {
        border-radius: 10px !important;
        background: #f8f9fb !important;
        border: 1px solid #e3e6ea !important;
        padding: 11px 14px !important;
        font-weight: 600;
        font-size: 14px;
    }

    .custom-input:focus {
        border-color: #800000 !important;
        background: white !important;
        box-shadow: 0 0 0 0.15rem rgba(128, 0, 0, 0.15) !important;
    }
</style>

@section('konten-main')
    <div class="container-fluid px-0">
        <form action="{{ route('pegawai.post') }}" method="post" id="formPegawai">
            @csrf

            <div class="row mx-0">
                <div class="col-12 px-0">

                    <div class="card card-form shadow-lg">

                        {{-- HEADER --}}
                        <div class="card-header card-header-dark d-flex justify-content-between align-items-center"
                            style="padding: 15px 25px !important; min-height: 70px;"> {{-- Tambah padding dan min-height --}}
                            <div class="d-flex align-items-center">
                                <i class="fas fa-plus mr-2" style="font-size: 20px; color:white;"></i>
                                <h4 style="color:white; font-weight:800; margin:0;">
                                    Tambah Pegawai
                                </h4>
                            </div>

                            <a href="{{ route('pegawai') }}"
                                style="color: white !important; text-decoration: none !important; font-weight: 700; font-size: 10px; 
          background: rgba(255,255,255,0.12);
          padding: 4px 10px; 
          border-radius: 5px; 
          border: 0.5px solid rgba(255,255,255,0.15); 
          display: inline-flex; 
          align-items: center;
          transition: all 0.3s ease;
          backdrop-filter: blur(4px);
          letter-spacing: 0.3px;">

                                <i class="fas fa-arrow-left mr-2" style="font-size: 9px;"></i>

                                KEMBALI
                            </a>

                        </div>

                        {{-- BODY --}}
                        <div class="card-body">

                            @if ($errors->any())
                                <div class="alert alert-danger shadow-sm mb-4"
                                    style="border-radius:12px; border-left:5px solid #dc3545;">
                                    <ul class="mb-0 small font-weight-bold">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="row">

                                <div class="form-group col-lg-6">
                                    <label class="label-custom">Nama Lengkap & Gelar</label>
                                    <input type="text" name="name" class="form-control custom-input"
                                        value="{{ old('name') }}" required>
                                </div>

                                <div class="form-group col-lg-3">
                                    <label class="label-custom">NIP</label>
                                    <input type="text" name="nip" class="form-control custom-input"
                                        value="{{ old('nip') }}">
                                </div>

                                <div class="form-group col-lg-3">
                                    <label class="label-custom">NRP</label>
                                    <input type="text" name="nrp" class="form-control custom-input"
                                        value="{{ old('nrp') }}">
                                </div>

                                <div class="form-group col-lg-3">
                                    <label class="label-custom">Pangkat</label>
                                    <input type="text" name="pangkat" class="form-control custom-input"
                                        value="{{ old('pangkat') }}">
                                </div>

                                <div class="form-group col-lg-3">
                                    <label class="label-custom">Golongan</label>
                                    <input type="text" name="gol" class="form-control custom-input"
                                        value="{{ old('gol') }}">
                                </div>

                                <div class="form-group col-lg-3">
                                    <label class="label-custom">Jabatan</label>
                                    <select name="jabatan" class="form-control custom-input" required>
                                        <option disabled selected>Pilih</option>
                                        @foreach ($jabatan as $data_jabatan)
                                            <option value="{{ $data_jabatan->id }}">{{ $data_jabatan->jabatan }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-lg-3">
                                    <label class="label-custom">Nomor Telepon</label>
                                    <input type="text" name="telepon" class="form-control custom-input"
                                        value="{{ old('telepon') }}" required>
                                </div>

                                <div class="form-group col-lg-4">
                                    <label class="label-custom">Email</label>
                                    <input type="email" name="email" class="form-control custom-input"
                                        value="{{ old('email') }}" required>
                                </div>

                                <div class="form-group col-lg-4">
                                    <label class="label-custom">Password</label>
                                    <input type="password" name="password" class="form-control custom-input" required>
                                </div>

                                <div class="form-group col-lg-2">
                                    <label class="label-custom">Gender</label>
                                    <select name="gender" class="form-control custom-input">
                                        <option value="1">Laki-laki</option>
                                        <option value="2">Perempuan</option>
                                    </select>
                                </div>

                                <div class="form-group col-lg-2">
                                    <label class="label-custom">Tgl Lahir</label>
                                    <input type="date" name="tgl_lahir" class="form-control custom-input"
                                        value="{{ old('tgl_lahir') }}">
                                </div>

                                <div class="form-group col-12">
                                    <label class="label-custom">Alamat</label>
                                    <textarea name="alamat" class="form-control custom-input" rows="3">{{ old('alamat') }}</textarea>
                                </div>

                                {{-- SIGNATURE --}}
                                <div class="col-12 mt-4">
                                    <div style="border-top:1px solid #eee; padding-top:25px;">

                                        <h6 style="font-weight:800; color:#2c3e50;">
                                            <i class="fas fa-file-signature mr-2 text-danger"></i>
                                            Tanda Tangan Digital
                                        </h6>

                                        <div
                                            style="margin-top:15px; background:#fff; border:2px dashed #dcdfe3; border-radius:15px;">
                                            <canvas id="signature-pad" style="width:100%; height:260px;"></canvas>
                                        </div>

                                        <div class="d-flex justify-content-between mt-2">
                                            <small class="text-muted">Tanda tangan di area di atas</small>

                                            <button type="button" id="clear-signature"
                                                class="btn btn-sm btn-outline-danger">
                                                Reset
                                            </button>
                                        </div>

                                        <input type="hidden" name="tanda_tangan" id="tanda_tangan_input">

                                    </div>
                                </div>

                            </div>
                        </div>

                        {{-- FOOTER --}}
                        <div style="background:#fcfcfc; padding:25px 45px; border-top:1px solid #eee;">
                            <div class="d-flex justify-content-end">

                                

                                <button type="submit" class="btn px-8"
                                    style="background:#800000; color:white; border-radius:10px; font-weight:700;">
                                    <i class="fas fa-save mr-2"></i>Simpan
                                </button>

                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </form>
    </div>

    {{-- SCRIPT --}}
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const canvas = document.getElementById('signature-pad');

            const signaturePad = new SignaturePad(canvas, {
                penColor: 'rgb(0,0,0)',
                backgroundColor: 'rgba(255, 255, 255, 0)'
            });

            function resizeCanvas() {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = canvas.offsetHeight * ratio;
                canvas.getContext("2d").scale(ratio, ratio);
                signaturePad.clear();
            }

            resizeCanvas();
            window.addEventListener("resize", resizeCanvas);

            // 🔥 AUTO CROP
            function trimCanvas(canvas) {
                const ctx = canvas.getContext('2d');
                const pixels = ctx.getImageData(0, 0, canvas.width, canvas.height);
                const l = pixels.data.length;

                let bound = {
                    top: null,
                    left: null,
                    right: null,
                    bottom: null
                };

                for (let i = 0; i < l; i += 4) {
                    if (pixels.data[i + 3] !== 0) {
                        const x = (i / 4) % canvas.width;
                        const y = Math.floor((i / 4) / canvas.width);

                        if (bound.top === null) bound.top = y;
                        if (bound.left === null || x < bound.left) bound.left = x;
                        if (bound.right === null || x > bound.right) bound.right = x;
                        if (bound.bottom === null || y > bound.bottom) bound.bottom = y;
                    }
                }

                if (bound.top === null) return null;

                const trimWidth = bound.right - bound.left + 1;
                const trimHeight = bound.bottom - bound.top + 1;

                const trimmed = ctx.getImageData(bound.left, bound.top, trimWidth, trimHeight);

                const copyCanvas = document.createElement('canvas');
                const copyCtx = copyCanvas.getContext('2d');

                copyCanvas.width = trimWidth;
                copyCanvas.height = trimHeight;

                copyCtx.putImageData(trimmed, 0, 0);

                return copyCanvas.toDataURL("image/png");
            }

            // ✅ FIX DI SINI
            const form = document.getElementById('formPegawai');

            form.addEventListener('submit', function(e) {

                if (signaturePad.isEmpty()) {
                    alert("Harap isi tanda tangan digital Anda.");
                    e.preventDefault();
                    return;
                }

                let croppedDataUrl = trimCanvas(canvas);

                // fallback kalau gagal crop
                if (!croppedDataUrl) {
                    croppedDataUrl = signaturePad.toDataURL();
                }

                document.getElementById('tanda_tangan_input').value = croppedDataUrl;
            });

            document.getElementById('clear-signature').addEventListener('click', function() {
                signaturePad.clear();
            });

        });
    </script>
@endsection
