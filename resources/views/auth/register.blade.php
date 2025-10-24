@extends('adminlte::page')

@section('title', 'Registrarse')

@section('body_class', 'register-page')

@section('body')
<div class="register-box">
    <!-- Logo de marca de agua -->
    <div class="watermark-logo">
        <div class="logo-container">
            <div class="logo-la">
                <div class="letter-l"></div>
                <div class="letter-a">
                    <div class="bubbles">
                        <div class="bubble bubble-1"></div>
                        <div class="bubble bubble-2"></div>
                        <div class="bubble bubble-3"></div>
                    </div>
                </div>
            </div>
            <div class="logo-text">LABORATORIO DE ANÁLISIS AMBIENTAL</div>
        </div>
    </div>

    <div class="register-logo">
        <div class="text-center mb-4">
            <div class="d-inline-block">
                <div class="bg-primary bg-gradient rounded-circle p-3 mb-3" style="width: 80px; height: 80px;">
                    <i class="fas fa-user-plus text-white fs-1"></i>
                </div>
            </div>
            <h2 class="text-primary mb-1"><b>LAAB</b></h2>
            <p class="text-muted mb-0">Sistema de Gestión de Muestras</p>
            <small class="text-muted">Laboratorio de Análisis Ambiental</small>
        </div>
    </div>

    <div class="card border-0 shadow-lg">
        <div class="card-body register-card-body">
            <div class="text-center mb-4">
                <h4 class="text-dark mb-2">Crear nueva cuenta</h4>
                <p class="text-muted">Complete el formulario para registrarse</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <!-- Campo Nombre -->
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fas fa-user text-primary"></i>
                        </span>
                    </div>
                    <input type="text" 
                           class="form-control @error('name') is-invalid @enderror border-start-0" 
                           name="name" 
                           value="{{ old('name') }}" 
                           placeholder="Nombre completo"
                           required 
                           autocomplete="name" 
                           autofocus>
                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Campo Email -->
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fas fa-envelope text-primary"></i>
                        </span>
                    </div>
                    <input type="email" 
                           class="form-control @error('email') is-invalid @enderror border-start-0" 
                           name="email" 
                           value="{{ old('email') }}" 
                           placeholder="Correo electrónico"
                           required 
                           autocomplete="email">
                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Campo Contraseña -->
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fas fa-lock text-primary"></i>
                        </span>
                    </div>
                    <input type="password" 
                           class="form-control @error('password') is-invalid @enderror border-start-0" 
                           name="password" 
                           placeholder="Contraseña"
                           required 
                           autocomplete="new-password">
                    <div class="input-group-append">
                        <button class="btn btn-outline-secondary border-start-0" type="button" id="togglePassword">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Campo Confirmar Contraseña -->
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fas fa-lock text-primary"></i>
                        </span>
                    </div>
                    <input type="password" 
                           class="form-control border-start-0" 
                           name="password_confirmation" 
                           placeholder="Confirmar contraseña"
                           required 
                           autocomplete="new-password">
                </div>

                <!-- Términos y condiciones -->
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="terms" required>
                    <label class="form-check-label text-muted small" for="terms">
                        Acepto los <a href="#" class="text-primary">términos y condiciones</a> y la <a href="#" class="text-primary">política de privacidad</a>
                    </label>
                </div>

                <!-- Botón de Registro -->
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-user-plus me-2"></i>
                        Crear Cuenta
                    </button>
                </div>
            </form>

            <!-- Enlaces adicionales -->
            <div class="text-center mt-4">
                <p class="text-muted mb-0">
                    ¿Ya tienes cuenta? 
                    <a href="{{ route('login') }}" class="text-primary text-decoration-none fw-semibold">
                        Inicia sesión aquí
                    </a>
                </p>
            </div>

            <!-- Información del sistema -->
            <div class="mt-4 pt-3 border-top">
                <div class="row text-center">
                    <div class="col-4">
                        <div class="text-muted small">
                            <i class="fas fa-shield-alt text-success mb-1"></i><br>
                            <span>Seguro</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="text-muted small">
                            <i class="fas fa-clock text-info mb-1"></i><br>
                            <span>24/7</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="text-muted small">
                            <i class="fas fa-headset text-warning mb-1"></i><br>
                            <span>Soporte</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="text-center mt-4">
        <p class="text-muted small">
            © {{ date('Y') }} LAAB. Todos los derechos reservados.
        </p>
        <p class="text-muted small">
            Sistema de Gestión de Muestras v1.0
        </p>
    </div>
</div>

<style>
.register-page {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem 0;
    position: relative;
    overflow: hidden;
}

/* Logo de marca de agua */
.watermark-logo {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 1;
    opacity: 0.15;
    pointer-events: none;
}

.logo-container {
    text-align: center;
}

.logo-la {
    position: relative;
    display: inline-block;
    margin-bottom: 20px;
}

.letter-l {
    width: 120px;
    height: 160px;
    background: linear-gradient(135deg, #4a90e2, #357abd);
    position: relative;
    border-radius: 8px 0 0 8px;
    box-shadow: 0 4px 15px rgba(74, 144, 226, 0.3);
}

.letter-l::after {
    content: '';
    position: absolute;
    bottom: 0;
    right: 0;
    width: 80px;
    height: 30px;
    background: linear-gradient(135deg, #4a90e2, #357abd);
    border-radius: 0 0 8px 0;
}

.letter-a {
    position: absolute;
    top: 20px;
    left: 20px;
    width: 80px;
    height: 120px;
    background: linear-gradient(135deg, #5ba3f5, #4a90e2);
    clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
    border-radius: 4px;
    box-shadow: 0 2px 10px rgba(91, 163, 245, 0.4);
}

.letter-a::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 40px;
    height: 8px;
    background: linear-gradient(135deg, #4a90e2, #357abd);
    border-radius: 4px;
}

.bubbles {
    position: absolute;
    top: -15px;
    right: -10px;
}

.bubble {
    position: absolute;
    border-radius: 50%;
    background: linear-gradient(135deg, #5ba3f5, #4a90e2);
    box-shadow: 0 2px 8px rgba(91, 163, 245, 0.3);
}

.bubble-1 {
    width: 12px;
    height: 12px;
    top: 0;
    right: 0;
}

.bubble-2 {
    width: 8px;
    height: 8px;
    top: 8px;
    right: 15px;
}

.bubble-3 {
    width: 6px;
    height: 6px;
    top: 15px;
    right: 8px;
}

.logo-text {
    color: #4a90e2;
    font-size: 18px;
    font-weight: 600;
    letter-spacing: 1px;
    text-shadow: 0 2px 4px rgba(74, 144, 226, 0.2);
    margin-top: 10px;
}

.register-box {
    width: 100%;
    max-width: 450px;
    margin: 0 auto;
    position: relative;
    z-index: 10;
}

.register-card-body {
    padding: 2rem;
    border-radius: 0.5rem;
}

.input-group-text {
    border-color: #e9ecef;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

.card {
    border-radius: 1rem;
    overflow: hidden;
}

.register-logo h2 {
    font-weight: 700;
    letter-spacing: 1px;
}

.input-group .form-control {
    border-left: 0;
}

.input-group .input-group-text {
    border-right: 0;
}

#togglePassword {
    border-left: 0;
    background: transparent;
}

#togglePassword:hover {
    background-color: #f8f9fa;
}

@media (max-width: 576px) {
    .register-box {
        margin: 1rem;
    }
    
    .register-card-body {
        padding: 1.5rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle password visibility
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.querySelector('input[name="password"]');
    const toggleIcon = document.getElementById('toggleIcon');
    
    togglePassword.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        
        if (type === 'password') {
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        } else {
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        }
    });
    
    // Add loading state to form submission
    const form = document.querySelector('form');
    const submitBtn = document.querySelector('button[type="submit"]');
    
    form.addEventListener('submit', function() {
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Creando cuenta...';
        submitBtn.disabled = true;
    });
    
    // Password strength indicator
    const passwordField = document.querySelector('input[name="password"]');
    const confirmPasswordField = document.querySelector('input[name="password_confirmation"]');
    
    function checkPasswordMatch() {
        if (confirmPasswordField.value && passwordField.value !== confirmPasswordField.value) {
            confirmPasswordField.setCustomValidity('Las contraseñas no coinciden');
        } else {
            confirmPasswordField.setCustomValidity('');
        }
    }
    
    passwordField.addEventListener('input', checkPasswordMatch);
    confirmPasswordField.addEventListener('input', checkPasswordMatch);
});
</script>
@endsection