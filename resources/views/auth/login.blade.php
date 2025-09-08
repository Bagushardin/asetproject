@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner">

                <div class="card">
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <img src="{{ asset('asset/img/icons/icon-poltek.jpg') }}" alt="Logo Poltek" class="img-fluid"
                                style="width: 150px;">
                        </div>
                        <h4 class="my-4" style="text-align: center">SISTEM INFORMASI MANAJEMEN ASET</h4>
                        <h6 class="text-center">POLITEKNIK KELAPA SAWIT CITRA WIDYA EDUKASI</h6>
                        @if (Session::has('alert.config'))
                            @unless (config('sweetalert.neverLoadJS'))
                                <script src="{{ asset('vendor/sweetalert/sweetalert.all.js') }}"></script>
                            @endunless
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    Swal.fire({!! json_encode(Session::pull('alert.config')) !!});
                                });
                            </script>
                        @endif
                        @if (Session::has('alert.logout'))
                            @unless (config('sweetalert.neverLoadJS'))
                                <script src="{{ asset('vendor/sweetalert/sweetalert.all.js') }}"></script>
                            @endunless
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    Swal.fire({!! json_encode(Session::pull('alert.logout')) !!});
                                });
                            </script>
                        @endif

                        @if (session('alert'))
                            <script>
                                Swal.fire({
                                    icon: alert.icon,
                                    title: alert.title,
                                    text: alert.text,
                                    showConfirmButton: true,
                                    timer: 5000
                                });
                            </script>
                        @endif

                        @if (config('sweetalert.alwaysLoadJS') === true && config('sweetalert.neverLoadJS') === false)
                            <script src="{{ $cdn ?? asset('vendor/sweetalert/sweetalert.all.js') }}"></script>
                        @endif
                        @if (Session::has('alert.config'))
                            @if (config('sweetalert.animation.enable'))
                                <link rel="stylesheet" href="{{ config('sweetalert.animatecss') }}">
                            @endif
                            @if (config('sweetalert.alwaysLoadJS') === false && config('sweetalert.neverLoadJS') === false)
                                <script src="{{ $cdn ?? asset('vendor/sweetalert/sweetalert.all.js') }}"></script>
                            @endif
                            <script>
                                Swal.fire({!! Session::pull('alert.config') !!});
                            </script>
                        @endif


                        <form action="{{ route('login') }}" method="POST" class="mb-3">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">Masukkan Email</label>
                                <input type="text" class="form-control @error('email') is-invalid @enderror"
                                    id="email" name="email" autofocus />

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <p>{{ $message }}</p>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-3 form-password-toggle">
                                <div class="d-flex justify-content-between">
                                    <label class="form-label" for="password">Masukkan Password</label>
                                </div>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="password"
                                        class="form-control @error('password') is-invalid @enderror" name="password"
                                        aria-describedby="password" />
                                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <p>{{ $message }}</p>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                {{-- lupa password --}}
                                <a href="{{ route('password.request') }}" class="btn btn-link w-100" style="text-align: right">Lupa Password?</a>
                            </div>
                            <div class="mb-3">
                                <button class="btn btn-primary d-grid w-100" type="submit">Masuk</button>
                            </div>
                        </form>

                        <p class="text-center">
                            <span>Lupa Kata Sandi ?</span>
                            <span>Segera Hubungi Admin</span>
                        </p>
                        <a href="/register" class="btn btn-outline-secondary w-100">Register</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
