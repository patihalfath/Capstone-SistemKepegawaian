@extends('layout.app')
@section('konten-title', 'Lupa Password')

@section('auth')
    {{-- Background --}}
    <img src="{{ asset('assets/img/bg.jpeg') }}" class="position-fixed w-100 h-100"
        style="object-fit: cover; z-index: -1; top: 0; left: 0;" alt="Background">

    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div style="width: 100%; max-width: 420px; padding: 15px; margin: auto;">
            <div style="background: rgba(255, 255, 255, 0.25); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.3); border-radius: 20px; padding: 30px; color: #1a252f; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2); text-align: center;">

                {{-- Logo & Judul (Disamakan dengan Login) --}}
                <div style="margin-bottom: 25px;">
                    <img src="{{ asset('assets/img/logo') }}"
                        style="width: 110px; height: auto; display: block; margin: 0 auto 10px; filter: drop-shadow(0 4px 8px rgba(0,0,0,0.3));"
                        alt="Logo Kemhan"
                        onerror="this.src='https://awsimages.detik.net.id/community/media/visual/2022/01/21/logo-baru-kemhan-dok-istimewa_11.png?w=700'">
                    <h1 style="font-weight: 800; font-size: 1.5rem; margin: 0; letter-spacing: -0.5px;">Lupa Password?</h1>
                    <p style="font-size: 0.85rem; opacity: 0.8; margin-top: 5px;">Masukkan email Anda untuk menerima link reset password.</p>
                </div>

                <form action="{{ route('password.email') }}" method="post">
                    @csrf

                    {{-- Input Email dengan Gaya Minimalis --}}
                    <div class="input-minimalist">
                        <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Email Address" required autocomplete="off">
                        <i class="fas fa-envelope"></i>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit"
                        style="background-color: #1a252f; color: white; font-weight: 800; border-radius: 10px; padding: 14px; border: none; width: 100%; font-size: 1rem; text-transform: uppercase; cursor: pointer; display: flex; justify-content: center; align-items: center; gap: 10px; transition: 0.3s; box-shadow: 0 4px 15px rgba(26, 37, 47, 0.3);">
                        <i class="fas fa-paper-plane"></i> Kirim Link Reset
                    </button>

                    {{-- Link Kembali --}}
                    <div style="margin-top: 25px; font-size: 0.85rem;">
                        <a href="{{ route('login') }}" style="color: #1a252f; font-weight: 800; text-decoration: none; border-bottom: 2px solid #1a252f;">
                            Kembali ke Login
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .input-minimalist {
            position: relative;
            margin-bottom: 25px;
            border-bottom: 2px solid #1a252f;
            text-align: left;
        }

        .input-minimalist input {
            width: 100%;
            padding: 12px 35px 8px 0;
            background: transparent;
            border: none;
            outline: none;
            font-size: 1rem;
            color: #1a252f;
        }

        .input-minimalist input::placeholder {
            color: #1a252f;
            opacity: 0.6;
        }

        .input-minimalist i {
            position: absolute;
            right: 5px;
            bottom: 12px;
            color: #1a252f;
            pointer-events: none;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });

            @if (session('success'))
                Toast.fire({ icon: 'success', title: "{{ session('success') }}" });
            @endif

            @if ($errors->has('email'))
                Toast.fire({ icon: 'error', title: "{{ $errors->first('email') }}" });
            @endif
        });
    </script>
@endsection