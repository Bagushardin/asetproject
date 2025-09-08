{{-- @extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Reset Password') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Send Password Reset Link') }}
                                </button>
                            </div>
                            <a href="{{ route('login') }}" class="btn btn-link">Kembali ke Halaman Masuk</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection --}}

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

                        @if (session('alert'))
                            <script>
                                Swal.fire({
                                    icon: '{{ session('alert.icon') }}',
                                    title: '{{ session('alert.title') }}',
                                    text: '{{ session('alert.text') }}',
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

                        <form action="{{ route('password.verify') }}" method="POST" class="mb-3">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">Masukkan Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    id="email" name="email" value="{{ old('email') }}" autofocus required />
                                
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                
                                <div class="form-text">
                                    Contoh email dummy: admin@poltek-cwe.ac.id, user@poltek-cwe.ac.id, staff@poltek-cwe.ac.id
                                </div>
                            </div>

                            <div class="mb-3">
                                <button class="btn btn-primary d-grid w-100" type="submit">Reset Password</button>
                            </div>

                            <div class="mb-3">
                                <a href="{{ route('login') }}" class="btn btn-link w-100" style="text-align: center">
                                    Kembali ke Halaman Login
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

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

                        @if (session('alert'))
                            <script>
                                Swal.fire({
                                    icon: '{{ session('alert.icon') }}',
                                    title: '{{ session('alert.title') }}',
                                    text: '{{ session('alert.text') }}',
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

                        <!-- Tampilkan email yang sedang direset -->
                        @if(session('reset_email'))
                            <div class="alert alert-info">
                                <i class="fas fa-envelope me-2"></i> Reset password untuk: <strong>{{ session('reset_email') }}</strong>
                            </div>
                        @endif

                        <form action="{{ route('password.update') }}" method="POST" class="mb-3" id="passwordResetForm">
                            @csrf

                            <!-- Password Baru -->
                            <div class="mb-3">
                                <label for="password" class="form-label">Password Baru</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" placeholder="Masukkan password baru" required 
                                           minlength="8" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$">
                                    <button type="button" class="btn btn-outline-secondary toggle-password" data-target="password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="form-text">
                                    Password harus mengandung minimal 8 karakter, termasuk huruf besar, huruf kecil, angka, dan simbol
                                </div>
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <!-- Konfirmasi Password -->
                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" 
                                           id="password_confirmation" name="password_confirmation" 
                                           placeholder="Konfirmasi password baru" required>
                                    <button type="button" class="btn btn-outline-secondary toggle-password" data-target="password_confirmation">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @error('password_confirmation')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <!-- Indikator Kekuatan Password -->
                            <div class="mb-3">
                                <div class="password-strength-meter">
                                    <div class="progress" style="height: 8px;">
                                        <div id="password-strength-bar" class="progress-bar" role="progressbar" 
                                             aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <small id="password-strength-text" class="form-text"></small>
                                </div>
                            </div>

                            <!-- Persyaratan Password -->
                            <div class="mb-3">
                                <div class="form-text">Password harus memenuhi:</div>
                                <ul class="list-unstyled">
                                    <li id="length-requirement" class="text-danger">
                                        <i class="fas fa-times-circle me-1"></i> Minimal 8 karakter
                                    </li>
                                    <li id="uppercase-requirement" class="text-danger">
                                        <i class="fas fa-times-circle me-1"></i> Mengandung huruf besar (A-Z)
                                    </li>
                                    <li id="lowercase-requirement" class="text-danger">
                                        <i class="fas fa-times-circle me-1"></i> Mengandung huruf kecil (a-z)
                                    </li>
                                    <li id="number-requirement" class="text-danger">
                                        <i class="fas fa-times-circle me-1"></i> Mengandung angka (0-9)
                                    </li>
                                    <li id="special-requirement" class="text-danger">
                                        <i class="fas fa-times-circle me-1"></i> Mengandung simbol (@$!%*?&)
                                    </li>
                                    <li id="match-requirement" class="text-danger">
                                        <i class="fas fa-times-circle me-1"></i> Password dan konfirmasi harus sama
                                    </li>
                                </ul>
                            </div>

                            <div class="mb-3">
                                <button class="btn btn-primary d-grid w-100" type="submit" id="submitButton" disabled>
                                    Simpan Password Baru
                                </button>
                            </div>

                            <div class="mb-3">
                                <a href="{{ route('password.request') }}" class="btn btn-link w-100" style="text-align: center">
                                    Kembali ke Verifikasi Email
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <style>
        .password-strength-meter {
            margin-top: 10px;
        }
        
        .progress {
            background-color: #e9ecef;
            border-radius: 4px;
        }
        
        .progress-bar {
            transition: width 0.3s ease;
        }
        
        .list-unstyled li {
            font-size: 0.875rem;
            margin-bottom: 5px;
        }
        
        .text-success {
            color: #198754 !important;
        }
        
        .toggle-password {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('password_confirmation');
            const strengthBar = document.getElementById('password-strength-bar');
            const strengthText = document.getElementById('password-strength-text');
            const submitButton = document.getElementById('submitButton');
            const toggleButtons = document.querySelectorAll('.toggle-password');
            
            // Requirements elements
            const lengthRequirement = document.getElementById('length-requirement');
            const uppercaseRequirement = document.getElementById('uppercase-requirement');
            const lowercaseRequirement = document.getElementById('lowercase-requirement');
            const numberRequirement = document.getElementById('number-requirement');
            const specialRequirement = document.getElementById('special-requirement');
            const matchRequirement = document.getElementById('match-requirement');
            
            // Toggle password visibility
            toggleButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const targetInput = document.getElementById(targetId);
                    const icon = this.querySelector('i');
                    
                    if (targetInput.type === 'password') {
                        targetInput.type = 'text';
                        icon.classList.replace('fa-eye', 'fa-eye-slash');
                    } else {
                        targetInput.type = 'password';
                        icon.classList.replace('fa-eye-slash', 'fa-eye');
                    }
                });
            });
            
            // Check password strength and requirements
            function checkPasswordStrength() {
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput.value;
                
                let strength = 0;
                let requirementsMet = 0;
                const totalRequirements = 6; // 5 password requirements + 1 match requirement
                
                // Check length
                if (password.length >= 8) {
                    strength += 20;
                    requirementsMet++;
                    lengthRequirement.classList.remove('text-danger');
                    lengthRequirement.classList.add('text-success');
                    lengthRequirement.innerHTML = '<i class="fas fa-check-circle me-1"></i> Minimal 8 karakter';
                } else {
                    lengthRequirement.classList.remove('text-success');
                    lengthRequirement.classList.add('text-danger');
                    lengthRequirement.innerHTML = '<i class="fas fa-times-circle me-1"></i> Minimal 8 karakter';
                }
                
                // Check uppercase
                if (/[A-Z]/.test(password)) {
                    strength += 20;
                    requirementsMet++;
                    uppercaseRequirement.classList.remove('text-danger');
                    uppercaseRequirement.classList.add('text-success');
                    uppercaseRequirement.innerHTML = '<i class="fas fa-check-circle me-1"></i> Mengandung huruf besar (A-Z)';
                } else {
                    uppercaseRequirement.classList.remove('text-success');
                    uppercaseRequirement.classList.add('text-danger');
                    uppercaseRequirement.innerHTML = '<i class="fas fa-times-circle me-1"></i> Mengandung huruf besar (A-Z)';
                }
                
                // Check lowercase
                if (/[a-z]/.test(password)) {
                    strength += 20;
                    requirementsMet++;
                    lowercaseRequirement.classList.remove('text-danger');
                    lowercaseRequirement.classList.add('text-success');
                    lowercaseRequirement.innerHTML = '<i class="fas fa-check-circle me-1"></i> Mengandung huruf kecil (a-z)';
                } else {
                    lowercaseRequirement.classList.remove('text-success');
                    lowercaseRequirement.classList.add('text-danger');
                    lowercaseRequirement.innerHTML = '<i class="fas fa-times-circle me-1"></i> Mengandung huruf kecil (a-z)';
                }
                
                // Check number
                if (/[0-9]/.test(password)) {
                    strength += 20;
                    requirementsMet++;
                    numberRequirement.classList.remove('text-danger');
                    numberRequirement.classList.add('text-success');
                    numberRequirement.innerHTML = '<i class="fas fa-check-circle me-1"></i> Mengandung angka (0-9)';
                } else {
                    numberRequirement.classList.remove('text-success');
                    numberRequirement.classList.add('text-danger');
                    numberRequirement.innerHTML = '<i class="fas fa-times-circle me-1"></i> Mengandung angka (0-9)';
                }
                
                // Check special character
                if (/[@$!%*?&]/.test(password)) {
                    strength += 20;
                    requirementsMet++;
                    specialRequirement.classList.remove('text-danger');
                    specialRequirement.classList.add('text-success');
                    specialRequirement.innerHTML = '<i class="fas fa-check-circle me-1"></i> Mengandung simbol (@$!%*?&)';
                } else {
                    specialRequirement.classList.remove('text-success');
                    specialRequirement.classList.add('text-danger');
                    specialRequirement.innerHTML = '<i class="fas fa-times-circle me-1"></i> Mengandung simbol (@$!%*?&)';
                }
                
                // Check if passwords match
                if (password === confirmPassword && password.length > 0) {
                    requirementsMet++;
                    matchRequirement.classList.remove('text-danger');
                    matchRequirement.classList.add('text-success');
                    matchRequirement.innerHTML = '<i class="fas fa-check-circle me-1"></i> Password dan konfirmasi sama';
                } else {
                    matchRequirement.classList.remove('text-success');
                    matchRequirement.classList.add('text-danger');
                    matchRequirement.innerHTML = '<i class="fas fa-times-circle me-1"></i> Password dan konfirmasi harus sama';
                }
                
                // Update strength bar
                strengthBar.style.width = strength + '%';
                
                // Update strength text and color
                if (strength === 0) {
                    strengthBar.classList.remove('bg-warning', 'bg-success');
                    strengthBar.classList.add('bg-danger');
                    strengthText.textContent = 'Sangat Lemah';
                } else if (strength < 60) {
                    strengthBar.classList.remove('bg-danger', 'bg-success');
                    strengthBar.classList.add('bg-warning');
                    strengthText.textContent = 'Lemah';
                } else if (strength < 100) {
                    strengthBar.classList.remove('bg-danger', 'bg-warning');
                    strengthBar.classList.add('bg-success');
                    strengthText.textContent = 'Kuat';
                } else {
                    strengthBar.classList.remove('bg-danger', 'bg-warning');
                    strengthBar.classList.add('bg-success');
                    strengthText.textContent = 'Sangat Kuat';
                }
                
                // Enable submit button if all requirements are met
                submitButton.disabled = requirementsMet !== totalRequirements;
            }
            
            // Add event listeners
            passwordInput.addEventListener('input', checkPasswordStrength);
            confirmPasswordInput.addEventListener('input', checkPasswordStrength);
            
            // Initial check
            checkPasswordStrength();
        });
    </script>
@endsection
