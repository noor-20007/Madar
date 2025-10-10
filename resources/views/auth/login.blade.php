@extends('layouts.auth')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <!-- Header with gradient background -->
                <div class="card-header text-center text-white rounded-0 border-0 py-4"
                     style="background: linear-gradient(135deg,rgb(255, 0, 149) 0%,rgb(190, 0, 73) 100%);">
                    <div class="mb-3">
                        <i class="fas fa-user-circle fa-3x text-white-50"></i>
                    </div>
                    <h4 class="mb-0 fw-bold text-white">{{ __('تسجيل الدخول إلى حسابك') }}</h4>
                    <p class="mb-0 mt-2 text-white-50">{{ __('أدخل بياناتك للوصول إلى النظام') }}</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate>
                        @csrf

                        <!-- Email Field -->
                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold text-dark">
                                <i class="fas fa-envelope me-2 text-primary"></i>{{ __('البريد الإلكتروني') }}
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-envelope text-muted"></i>
                                </span>
                                <input id="email" type="email"
                                       class="form-control border-start-0 @error('email') is-invalid @enderror"
                                       name="email" value="{{ old('email') }}" required
                                       autocomplete="email" autofocus
                                       placeholder="أدخل بريدك الإلكتروني">
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password Field -->
                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold text-dark">
                                <i class="fas fa-lock me-2 text-primary"></i>{{ __('كلمة المرور') }}
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-lock text-muted"></i>
                                </span>
                                <input id="password" type="password"
                                       class="form-control border-start-0 @error('password') is-invalid @enderror"
                                       name="password" required autocomplete="current-password"
                                       placeholder="أدخل كلمة المرور">
                                <button class="btn btn-outline-secondary border-start-0" type="button"
                                        id="togglePassword" style="border-left: 0;">
                                    <i class="fas fa-eye" id="toggleIcon"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                       {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label text-muted" for="remember">
                                    <i class="fas fa-check-circle me-1"></i>{{ __('تذكرني') }}
                                </label>
                            </div>
                            @if (Route::has('password.request'))
                                <a class="text-decoration-none text-primary fw-semibold" href="{{ route('password.request') }}">
                                    <i class="fas fa-key me-1"></i>{{ __('نسيت كلمة المرور؟') }}
                                </a>
                            @endif
                        </div>

                        <!-- Login Button -->
                        <div class="d-grid mb-4">
                            <button type="submit" class="btn btn-lg text-white fw-bold py-3"
                                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; transition: all 0.3s ease;">
                                <i class="fas fa-sign-in-alt me-2"></i>{{ __('تسجيل الدخول') }}
                            </button>
                        </div>

                        {{-- <!-- Divider -->
                        <div class="text-center mb-4">
                            <div class="position-relative">
                                <hr class="text-muted">
                                <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted">
                                    {{ __('أو') }}
                                </span>
                            </div>
                        </div>

                        <!-- Register Link -->
                        <div class="text-center">
                            <span class="text-muted">{{ __("ليس لديك حساب؟") }}</span>
                            <a href="{{ route('register') }}" class="text-decoration-none fw-bold ms-1"
                               style="color: #667eea;">
                                <i class="fas fa-user-plus me-1"></i>{{ __('إنشاء حساب جديد') }}
                            </a>
                        </div> --}}
                    </form>
                </div>
            </div>

            <!-- Footer Info -->
            <div class="text-center mt-4">
                <p class="text-muted small mb-0">
                    <i class="fas fa-shield-alt me-1"></i>
                    {{ __('جميع البيانات محمية ومشفرة') }}
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Custom CSS for enhanced styling -->
<style>
.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.input-group-text {
    border-color: #e9ecef;
}

.input-group .form-control:focus + .input-group-text {
    border-color: #667eea;
}

@media (max-width: 768px) {
    .card-body {
        padding: 1.5rem !important;
    }

    .input-group-lg > .form-control,
    .input-group-lg > .input-group-text {
        font-size: 1rem;
        padding: 0.75rem 1rem;
    }
}
</style>

<!-- JavaScript for password toggle -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');

    togglePassword.addEventListener('click', function() {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);

        if (type === 'text') {
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    });

    // Form validation
    const form = document.querySelector('.needs-validation');
    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add('was-validated');
    });
});
</script>
@endsection
