@extends('layout.app')
@section('konten-title', 'Tambah Jabatan')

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

    .btn-submit {
        background: #800000;
        color: white;
        border-radius: 10px;
        font-weight: 700;
        padding: 8px 24px;
    }
</style>

@section('konten-main')
    <div class="container-fluid px-0">
        <form action="{{ route('jabatan.post') }}" method="post">
            @csrf
            <div class="row mx-0">
                <div class="col-12 px-0">
                    <div class="card card-form shadow-lg">

                        {{-- HEADER --}}
                        <div class="card-header card-header-dark d-flex justify-content-between align-items-center"
                            style="padding: 15px 25px !important; min-height: 70px;">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-plus mr-2" style="font-size: 20px; color:white;"></i>
                                <h4 style="color:white; font-weight:800; margin:0;">Tambah Jabatan</h4>
                            </div>

                            <a href="{{ route('jabatan') }}"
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

                                <div class="form-group col-12">
                                    <label class="label-custom">Nama Jabatan</label>
                                    <input type="text" name="jabatan" class="form-control custom-input"
                                        placeholder="Masukkan nama jabatan..." required>
                                </div>

                                <div class="form-group col-12">
                                    <label class="label-custom">Deskripsi</label>
                                    <textarea name="deskripsi" class="form-control custom-input" placeholder="Keterangan jabatan..."></textarea>
                                </div>

                                <div class="form-group col-12">
                                    <label class="label-costum">keterangan</label>
                                    <textarea name="keterangan" class="form-control costum-input" placeholder="keterangan jabatan.."></textarea>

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
@endsection
