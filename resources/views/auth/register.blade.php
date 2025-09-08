@extends('layouts.app')

@section('content')
<div class="container">
    <div class="authentication-wrapper authentication-basic container-p-y">
      <div class="authentication-inner">
      
        
        <div class="card">
          <div class="card-body">
            <div class="mb-4 d-flex flex-column align-items-center">
                            <img src="{{ asset('asset/img/icons/icon-poltek.jpg') }}" alt="Logo Poltek" class="img-fluid"
                                style="width: 150px;">
            </div>

            <h4 class="my-4" style="text-align: center">SISTEM INFORMASI MANAJEMEN ASET</h4>
            <h6 class="text-center">POLITEKNIK KELAPA SAWIT CITRA WIDYA EDUKASI</h6>
            <div class="">
              <form method="POST" action="{{ route('register') }}" class="mb-3">
              @csrf

              <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                      id="name" name="name" value="{{ old('name') }}" autofocus/>
                @error('name')
                  <span class="invalid-feedback" role="alert">
                    <p>{{ $message }}</p>
                  </span>
                @enderror
              </div>

              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                      id="email" name="email" value="{{ old('email') }}"/>
                @error('email')
                  <span class="invalid-feedback" role="alert">
                    <p>{{ $message }}</p>
                  </span>
                @enderror
              </div>

              <div class="mb-3 form-password-toggle">
                <label class="form-label" for="password">Password</label>
                <div class="input-group input-group-merge">
                  <input type="password" id="password" class="form-control @error('password') is-invalid @enderror" 
                        name="password" aria-describedby="password"/>
                  <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                  @error('password')
                    <span class="invalid-feedback" role="alert">
                      <p>{{ $message }}</p>
                    </span>
                  @enderror
                </div>
              </div>

              <div class="mb-3 form-password-toggle">
                <label class="form-label" for="password-confirm">Konfirmasi Password</label>
                <div class="input-group input-group-merge">
                  <input type="password" id="password-confirm" class="form-control" 
                        name="password_confirmation"/>
                  <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                </div>
              </div>

              <div class="mb-3">
                <button class="btn btn-primary d-grid w-100" type="submit">Daftar</button>
              </div>
            </form>

            </div>
            
            <p class="text-center">
              <span>Sudah punya akun?</span>
              <a href="{{ route('login') }}">Masuk disini</a>
            </p>
          </div>
        </div>

      </div>
    </div>
  </div>
@endsection