@extends('adminlte::page')

@section('title', 'Iniciar Sesión')

@section('body_class', 'login-page')

@section('adminlte_css_pre')
<!-- Google reCAPTCHA v2 -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endsection

@section('body')
<div class="login-container">
    <!-- Panel izquierdo - Formulario -->
    <div class="login-panel">
        <div class="login-content">
            <!-- Header -->
            <div class="login-header">
                <div class="brand-logo">
                    <div class="logo-icon">
                        <i class="fas fa-flask"></i>
                    </div>
                    <h1 class="brand-name">LAAB</h1>
                </div>
                <h2 class="welcome-text">Bienvenido al Portal Web de Laboratorio de Análisis Ambiental</h2>
                <p class="subtitle">Universidad Mariana</p>
                <div class="welcome-badge">
                    <i class="fas fa-shield-alt"></i>
                    <span>Sistema Seguro de Gestión</span>
                </div>
            </div>

            <!-- Formulario -->
            <form method="POST" action="{{ route('login') }}" class="login-form">
                @csrf
                
                <!-- Campo Email -->
                <div class="form-group">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope me-2"></i>Correo Institucional
                    </label>
                    <div class="input-wrapper">
                        <input type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               name="email" 
                               id="email"
                               value="{{ old('email') }}" 
                               placeholder="usuario@umariana.edu.co"
                               required 
                               autocomplete="email" 
                               autofocus>
                        <div class="input-decoration"></div>
                        @error('email')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- Campo Contraseña -->
                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock me-2"></i>Contraseña de Acceso
                    </label>
                    <div class="input-wrapper">
                        <input type="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               name="password" 
                               id="password"
                               placeholder="Ingresa tu contraseña segura"
                               required 
                               autocomplete="current-password">
                        <button type="button" class="password-toggle" id="togglePassword">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                        <div class="input-decoration"></div>
                        @error('password')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- Opciones -->
                <div class="form-options">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">
                            <i class="fas fa-user-check me-1"></i>Mantener sesión activa
                        </label>
                    </div>
                    <a href="{{ route('password.request') }}" class="forgot-password">
                        <i class="fas fa-key me-1"></i>Recuperar contraseña
                    </a>
                </div>

                <!-- CAPTCHA (solo si está activado en config y tras 3 intentos fallidos) -->
                @if(config('services.recaptcha_login_enabled') && (session('login_attempts') >= 3 || $errors->has('captcha')))
                <div class="captcha-container">
                    <div class="captcha-warning">
                        <i class="fas fa-shield-alt"></i>
                        <span>Por seguridad, completa la verificación</span>
                    </div>
                    <div class="g-recaptcha" data-sitekey="{{ env('NOCAPTCHA_SITEKEY', '6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI') }}"></div>
                    @error('captcha')
                        <div class="captcha-error">
                            <i class="fas fa-exclamation-triangle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                </div>
                @endif

                <!-- Mensaje de intentos fallidos -->
                @if(session('login_attempts') > 0 && session('login_attempts') < 3)
                <div class="attempts-warning">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>Intentos fallidos: {{ session('login_attempts') }}/3.@if(config('services.recaptcha_login_enabled')) Después de 3 intentos se requerirá CAPTCHA.@endif</span>
                </div>
                @endif

                <!-- Botón de Login -->
                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Acceder al Sistema</span>
                    <div class="btn-loading">
                        <i class="fas fa-spinner fa-spin"></i>
                    </div>
                </button>
            </form>

            <div class="register-section" role="region" aria-label="Registro de clientes">
                <div class="register-section-divider">
                    <span>O si es cliente nuevo</span>
                </div>
                <a href="{{ route('register') }}" class="register-section-link">
                    <i class="fas fa-user-plus"></i>
                    <span>Crear cuenta de cliente</span>
                </a>
                <p class="register-section-hint">El personal del laboratorio usa la cuenta de administrador; los clientes se registran aquí.</p>
            </div>

            <!-- Footer -->
            <div class="login-footer">
                <div class="footer-content">
                    <div class="institution-info">
                        <div class="institution-logo">
                            <i class="fas fa-university"></i>
                            <span>Universidad Mariana</span>
                        </div>
                        <p class="powered-by">
                            <i class="fas fa-copyright me-1"></i>
                            Laboratorio de Análisis Ambiental LAAB
                        </p>
                    </div>
                    <div class="footer-actions">
                        <div class="security-badge">
                            <i class="fas fa-shield-alt"></i>
                            <span>SSL Seguro</span>
                        </div>
                        <button class="help-btn" title="Soporte Técnico">
                            <i class="fas fa-headset"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel derecho - Logo y patrón -->
    <div class="logo-panel">
        <!-- Contenedor principal del logo con efectos -->
        <div class="logo-container-enhanced">
            <!-- Marco decorativo -->
            <div class="logo-frame">
                <!-- Logo del Laboratorio de Análisis Ambiental -->
                <div class="logo-image-container">
                    <img src="{{ asset('images/logoo-removebg-preview.png') }}" alt="Laboratorio de Análisis Ambiental LAAB" class="laab-logo">
                </div>
            </div>
            
                 <!-- Elementos decorativos adicionales -->
                 <div class="decorative-elements">
                     <div class="corner-decoration top-left"></div>
                     <div class="corner-decoration top-right"></div>
                     <div class="corner-decoration bottom-left"></div>
                     <div class="corner-decoration bottom-right"></div>
                     
                     <!-- Patrón de líneas animadas -->
                     <div class="animated-lines">
                         <svg class="network-svg" viewBox="0 0 1200 800">
                             <!-- Nodos distribuidos por toda la pantalla -->
                             <circle class="node" cx="50" cy="100" r="3"></circle>
                             <circle class="node" cx="200" cy="80" r="2"></circle>
                             <circle class="node" cx="350" cy="150" r="4"></circle>
                             <circle class="node" cx="500" cy="120" r="3"></circle>
                             <circle class="node" cx="650" cy="180" r="2"></circle>
                             <circle class="node" cx="800" cy="140" r="3"></circle>
                             <circle class="node" cx="950" cy="200" r="2"></circle>
                             <circle class="node" cx="1100" cy="160" r="4"></circle>
                             
                             <circle class="node" cx="80" cy="250" r="2"></circle>
                             <circle class="node" cx="230" cy="300" r="3"></circle>
                             <circle class="node" cx="380" cy="280" r="2"></circle>
                             <circle class="node" cx="530" cy="350" r="4"></circle>
                             <circle class="node" cx="680" cy="320" r="3"></circle>
                             <circle class="node" cx="830" cy="380" r="2"></circle>
                             <circle class="node" cx="980" cy="340" r="3"></circle>
                             <circle class="node" cx="1130" cy="400" r="2"></circle>
                             
                             <circle class="node" cx="120" cy="450" r="3"></circle>
                             <circle class="node" cx="270" cy="500" r="2"></circle>
                             <circle class="node" cx="420" cy="480" r="4"></circle>
                             <circle class="node" cx="570" cy="550" r="3"></circle>
                             <circle class="node" cx="720" cy="520" r="2"></circle>
                             <circle class="node" cx="870" cy="580" r="3"></circle>
                             <circle class="node" cx="1020" cy="540" r="2"></circle>
                             <circle class="node" cx="1170" cy="600" r="4"></circle>
                             
                             <circle class="node" cx="150" cy="650" r="2"></circle>
                             <circle class="node" cx="300" cy="700" r="3"></circle>
                             <circle class="node" cx="450" cy="680" r="2"></circle>
                             <circle class="node" cx="600" cy="750" r="4"></circle>
                             <circle class="node" cx="750" cy="720" r="3"></circle>
                             <circle class="node" cx="900" cy="780" r="2"></circle>
                             <circle class="node" cx="1050" cy="740" r="3"></circle>
                             <circle class="node" cx="1150" cy="750" r="2"></circle>
                             
                             <!-- Líneas conectadas formando una red extensa -->
                             <!-- Líneas horizontales superiores -->
                             <line class="network-line" x1="50" y1="100" x2="200" y2="80"></line>
                             <line class="network-line" x1="200" y1="80" x2="350" y2="150"></line>
                             <line class="network-line" x1="350" y1="150" x2="500" y2="120"></line>
                             <line class="network-line" x1="500" y1="120" x2="650" y2="180"></line>
                             <line class="network-line" x1="650" y1="180" x2="800" y2="140"></line>
                             <line class="network-line" x1="800" y1="140" x2="950" y2="200"></line>
                             <line class="network-line" x1="950" y1="200" x2="1100" y2="160"></line>
                             
                             <!-- Líneas horizontales medias -->
                             <line class="network-line" x1="80" y1="250" x2="230" y2="300"></line>
                             <line class="network-line" x1="230" y1="300" x2="380" y2="280"></line>
                             <line class="network-line" x1="380" y1="280" x2="530" y2="350"></line>
                             <line class="network-line" x1="530" y1="350" x2="680" y2="320"></line>
                             <line class="network-line" x1="680" y1="320" x2="830" y2="380"></line>
                             <line class="network-line" x1="830" y1="380" x2="980" y2="340"></line>
                             <line class="network-line" x1="980" y1="340" x2="1130" y2="400"></line>
                             
                             <!-- Líneas horizontales inferiores -->
                             <line class="network-line" x1="120" y1="450" x2="270" y2="500"></line>
                             <line class="network-line" x1="270" y1="500" x2="420" y2="480"></line>
                             <line class="network-line" x1="420" y1="480" x2="570" y2="550"></line>
                             <line class="network-line" x1="570" y1="550" x2="720" y2="520"></line>
                             <line class="network-line" x1="720" y1="520" x2="870" y2="580"></line>
                             <line class="network-line" x1="870" y1="580" x2="1020" y2="540"></line>
                             <line class="network-line" x1="1020" y1="540" x2="1170" y2="600"></line>
                             
                             <!-- Líneas horizontales base -->
                             <line class="network-line" x1="150" y1="650" x2="300" y2="700"></line>
                             <line class="network-line" x1="300" y1="700" x2="450" y2="680"></line>
                             <line class="network-line" x1="450" y1="680" x2="600" y2="750"></line>
                             <line class="network-line" x1="600" y1="750" x2="750" y2="720"></line>
                             <line class="network-line" x1="750" y1="720" x2="900" y2="780"></line>
                             <line class="network-line" x1="900" y1="780" x2="1050" y2="740"></line>
                             
                             <!-- Líneas verticales conectando niveles -->
                             <line class="network-line" x1="50" y1="100" x2="80" y2="250"></line>
                             <line class="network-line" x1="350" y1="150" x2="380" y2="280"></line>
                             <line class="network-line" x1="650" y1="180" x2="680" y2="320"></line>
                             <line class="network-line" x1="950" y1="200" x2="980" y2="340"></line>
                             
                             <line class="network-line" x1="230" y1="300" x2="270" y2="500"></line>
                             <line class="network-line" x1="530" y1="350" x2="570" y2="550"></line>
                             <line class="network-line" x1="830" y1="380" x2="870" y2="580"></line>
                             
                             <line class="network-line" x1="420" y1="480" x2="450" y2="680"></line>
                             <line class="network-line" x1="720" y1="520" x2="750" y2="720"></line>
                             <line class="network-line" x1="1020" y1="540" x2="1050" y2="740"></line>
                             
                             <!-- Líneas diagonales para mayor conectividad -->
                             <line class="network-line" x1="200" y1="80" x2="230" y2="300"></line>
                             <line class="network-line" x1="500" y1="120" x2="530" y2="350"></line>
                             <line class="network-line" x1="800" y1="140" x2="830" y2="380"></line>
                             <line class="network-line" x1="380" y1="280" x2="420" y2="480"></line>
                             <line class="network-line" x1="680" y1="320" x2="720" y2="520"></line>
                             <line class="network-line" x1="570" y1="550" x2="600" y2="750"></line>
                             <line class="network-line" x1="870" y1="580" x2="900" y2="780"></line>
                         </svg>
                     </div>
                     
                     <div class="floating-particles">
                         <div class="particle"></div>
                         <div class="particle"></div>
                         <div class="particle"></div>
                         <div class="particle"></div>
                         <div class="particle"></div>
                     </div>
                 </div>
        </div>
        
        <!-- Diseño minimalista -->
        <div class="minimal-design">
            <!-- Línea vertical izquierda -->
            <div class="vertical-line"></div>
            <!-- Línea horizontal inferior -->
            <div class="horizontal-line"></div>
            <!-- Barra superior -->
            <div class="top-bar"></div>
        </div>
    </div>
</div>

<style>
.login-page {
    margin: 0;
    padding: 0;
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.login-container {
    display: flex;
    height: 100vh;
    overflow: hidden;
}

/* Panel izquierdo - Formulario */
.login-panel {
    flex: 1;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
    height: 100vh;
    overflow-y: auto;
}

.login-content {
    width: 100%;
    max-width: 480px;
    padding: 2rem;
    background: linear-gradient(145deg, rgba(255, 255, 255, 0.98), rgba(248, 250, 252, 0.95));
    border-radius: 20px;
    box-shadow: 
        0 20px 60px rgba(0, 0, 0, 0.1),
        0 0 0 1px rgba(255, 255, 255, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    position: relative;
    overflow: hidden;
}

.login-content::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #184866, #2c6b8a, #184866);
    border-radius: 20px 20px 0 0;
}

.login-header {
    margin-bottom: 2.5rem;
    text-align: center;
}

.brand-logo {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.logo-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #184866, #2c6b8a);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.8rem;
    box-shadow: 0 8px 25px rgba(24, 72, 102, 0.3);
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-5px); }
}

.brand-name {
    font-size: 3rem;
    font-weight: 800;
    background: linear-gradient(135deg, #184866, #2c6b8a);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin: 0;
    letter-spacing: 3px;
    text-shadow: 0 2px 4px rgba(24, 72, 102, 0.1);
}

.welcome-text {
    font-size: 1.3rem;
    font-weight: 600;
    color: #1f2937;
    margin: 0 0 0.5rem 0;
    line-height: 1.4;
}

.subtitle {
    color: #184866;
    font-size: 1.1rem;
    font-weight: 500;
    margin: 0 0 1rem 0;
}

.welcome-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: linear-gradient(135deg, #184866, #2c6b8a);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 25px;
    font-size: 0.9rem;
    font-weight: 500;
    box-shadow: 0 4px 15px rgba(24, 72, 102, 0.2);
}

.login-form {
    margin-bottom: 2rem;
}

.form-group {
    margin-bottom: 2rem;
}

.form-label {
    display: flex;
    align-items: center;
    margin-bottom: 0.75rem;
    font-weight: 600;
    color: #374151;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.input-wrapper {
    position: relative;
}

.form-control {
    width: 100%;
    padding: 1rem 1.25rem;
    padding-right: 3.5rem;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(5px);
    position: relative;
}

.form-control:focus {
    outline: none;
    border-color: #184866;
    box-shadow: 
        0 0 0 4px rgba(24, 72, 102, 0.1),
        0 4px 15px rgba(24, 72, 102, 0.1);
    background: rgba(255, 255, 255, 1);
    transform: translateY(-2px);
}

.input-decoration {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, #184866, #2c6b8a);
    border-radius: 0 0 12px 12px;
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.form-control:focus + .input-decoration {
    transform: scaleX(1);
}

.input-icon {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
    font-size: 1rem;
}

.password-toggle {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #9ca3af;
    cursor: pointer;
    font-size: 1rem;
    padding: 0;
}

.password-toggle:hover {
    color: #6b7280;
}

.form-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}

.form-check {
    display: flex;
    align-items: center;
}

.form-check-input {
    margin-right: 0.5rem;
    width: 1rem;
    height: 1rem;
}

.form-check-label {
    color: #6b7280;
    font-size: 0.875rem;
    cursor: pointer;
}

.forgot-password {
    color: #184866;
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 500;
}

.forgot-password:hover {
    text-decoration: underline;
}

.login-btn {
    width: 100%;
    background: linear-gradient(135deg, #184866, #2c6b8a);
    color: white;
    border: none;
    padding: 1.25rem 2rem;
    border-radius: 12px;
    font-size: 1.1rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    position: relative;
    overflow: hidden;
    text-transform: uppercase;
    letter-spacing: 1px;
    box-shadow: 0 8px 25px rgba(24, 72, 102, 0.3);
}

.login-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
}

.login-btn:hover::before {
    left: 100%;
}

.login-btn:hover {
    background: linear-gradient(135deg, #0f2d3f, #184866);
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(24, 72, 102, 0.4);
}

.login-btn:active {
    transform: translateY(-1px);
}

.btn-loading {
    display: none;
    position: absolute;
    right: 1rem;
}

.login-btn.loading .btn-loading {
    display: block;
}

.login-btn.loading span {
    opacity: 0.7;
}

.register-section {
    margin-top: 1.75rem;
    text-align: center;
}

.register-section-divider {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1rem;
    color: #9ca3af;
    font-size: 0.8rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.register-section-divider::before,
.register-section-divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(24, 72, 102, 0.2), transparent);
}

.register-section-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    width: 100%;
    padding: 0.85rem 1.25rem;
    border-radius: 12px;
    border: 2px solid #184866;
    background: rgba(24, 72, 102, 0.06);
    color: #184866;
    font-weight: 600;
    font-size: 0.95rem;
    text-decoration: none;
    transition: all 0.25s ease;
}

.register-section-link:hover {
    background: rgba(24, 72, 102, 0.12);
    color: #0f2d3f;
    text-decoration: none;
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(24, 72, 102, 0.15);
}

.register-section-hint {
    margin: 0.75rem 0 0;
    font-size: 0.78rem;
    color: #6b7280;
    line-height: 1.4;
}

.login-footer {
    margin-top: 2rem;
}

.footer-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 1.5rem;
    border-top: 1px solid rgba(24, 72, 102, 0.1);
}

.institution-info {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.institution-logo {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #184866;
    font-weight: 600;
    font-size: 0.9rem;
}

.powered-by {
    color: #6b7280;
    font-size: 0.8rem;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.footer-actions {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.security-badge {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.2);
}

.help-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #184866, #2c6b8a);
    border: none;
    color: white;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(24, 72, 102, 0.2);
}

.help-btn:hover {
    background: linear-gradient(135deg, #0f2d3f, #184866);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(24, 72, 102, 0.3);
}

/* CAPTCHA Styles */
.captcha-container {
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: rgba(24, 72, 102, 0.05);
    border: 2px solid rgba(24, 72, 102, 0.2);
    border-radius: 12px;
    text-align: center;
}

.captcha-warning {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    margin-bottom: 1rem;
    color: #184866;
    font-weight: 600;
    font-size: 0.95rem;
}

.captcha-warning i {
    font-size: 1.2rem;
}

.g-recaptcha {
    display: inline-block;
    margin: 0 auto;
}

.captcha-error {
    margin-top: 0.75rem;
    color: #dc2626;
    font-size: 0.875rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.attempts-warning {
    margin-bottom: 1.5rem;
    padding: 1rem;
    background: rgba(251, 191, 36, 0.1);
    border: 2px solid rgba(251, 191, 36, 0.3);
    border-radius: 12px;
    color: #92400e;
    font-size: 0.9rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.attempts-warning i {
    font-size: 1.1rem;
    color: #f59e0b;
}

/* Panel derecho - Diseño azul */
.logo-panel {
    flex: 1;
    background: #184866;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
    height: 100vh;
}

/* Contenedor principal del logo mejorado */
.logo-container-enhanced {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 90%;
    height: 80%;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 2;
}

/* Marco decorativo del logo */
.logo-frame {
    position: relative;
    width: 100%;
    height: 100%;
    background: linear-gradient(145deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 40px;
    padding: 2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(5px);
    box-shadow: 
        0 15px 30px rgba(0, 0, 0, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.3),
        inset 0 -1px 0 rgba(255, 255, 255, 0.1);
    animation: frameGlow 4s ease-in-out infinite;
    overflow: hidden;
}

@keyframes frameGlow {
    0%, 100% { 
        box-shadow: 
            0 15px 30px rgba(0, 0, 0, 0.2),
            inset 0 1px 0 rgba(255, 255, 255, 0.3),
            inset 0 -1px 0 rgba(255, 255, 255, 0.1);
    }
    50% { 
        box-shadow: 
            0 20px 40px rgba(0, 0, 0, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.4),
            inset 0 -1px 0 rgba(255, 255, 255, 0.2),
            0 0 15px rgba(255, 255, 255, 0.2);
    }
}

/* Contenedor de la imagen del logo */
.logo-image-container {
    width: 100%;
    height: 100%;
    border-radius: 35px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Estilos para el logo LAAB */
.laab-logo {
    width: 100%;
    height: 100%;
    max-width: 600px;
    max-height: 400px;
    object-fit: contain;
    object-position: center;
    filter:
        brightness(1.3)
        contrast(1.2)
        saturate(1.1)
        opacity(0.7)
        drop-shadow(0 10px 20px rgba(0, 0, 0, 0.3));
    transition: all 0.4s ease;
    background: transparent;
    mix-blend-mode: normal;
    image-rendering: auto;
    image-rendering: smooth;
    animation: logoFloat 6s ease-in-out infinite;
}

@keyframes logoFloat {
    0%, 100% { 
        transform: translateY(0px) rotate(0deg); 
    }
    25% { 
        transform: translateY(-8px) rotate(0.5deg); 
    }
    50% { 
        transform: translateY(-15px) rotate(0deg); 
    }
    75% { 
        transform: translateY(-8px) rotate(-0.5deg); 
    }
}

.laab-logo:hover {
    transform: scale(1.08);
    filter:
        brightness(1.4)
        contrast(1.3)
        saturate(1.2)
        opacity(0.8)
        drop-shadow(0 15px 30px rgba(0, 0, 0, 0.4));
}

/* Elementos decorativos */
.decorative-elements {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 1;
}

/* Decoraciones de esquina */
.corner-decoration {
    position: absolute;
    width: 40px;
    height: 40px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    animation: cornerPulse 3s ease-in-out infinite;
}

.corner-decoration.top-left {
    top: 10px;
    left: 10px;
    border-right: none;
    border-bottom: none;
    animation-delay: 0s;
}

.corner-decoration.top-right {
    top: 10px;
    right: 10px;
    border-left: none;
    border-bottom: none;
    animation-delay: 0.5s;
}

.corner-decoration.bottom-left {
    bottom: 10px;
    left: 10px;
    border-right: none;
    border-top: none;
    animation-delay: 1s;
}

.corner-decoration.bottom-right {
    bottom: 10px;
    right: 10px;
    border-left: none;
    border-top: none;
    animation-delay: 1.5s;
}

@keyframes cornerPulse {
    0%, 100% { 
        opacity: 0.3;
        transform: scale(1);
    }
    50% { 
        opacity: 0.8;
        transform: scale(1.1);
    }
}

/* Líneas animadas de red */
.animated-lines {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0.8;
    z-index: 1;
}

.network-svg {
    width: 100%;
    height: 100%;
    position: absolute;
    top: 0;
    left: 0;
}

.node {
    fill: rgba(255, 255, 255, 0.9);
    animation: nodePulse 3s ease-in-out infinite;
}

.node:nth-child(1) { animation-delay: 0s; }
.node:nth-child(2) { animation-delay: 0.2s; }
.node:nth-child(3) { animation-delay: 0.4s; }
.node:nth-child(4) { animation-delay: 0.6s; }
.node:nth-child(5) { animation-delay: 0.8s; }
.node:nth-child(6) { animation-delay: 1.0s; }
.node:nth-child(7) { animation-delay: 1.2s; }
.node:nth-child(8) { animation-delay: 1.4s; }
.node:nth-child(9) { animation-delay: 1.6s; }
.node:nth-child(10) { animation-delay: 1.8s; }
.node:nth-child(11) { animation-delay: 2.0s; }
.node:nth-child(12) { animation-delay: 2.2s; }
.node:nth-child(13) { animation-delay: 2.4s; }
.node:nth-child(14) { animation-delay: 2.6s; }
.node:nth-child(15) { animation-delay: 2.8s; }
.node:nth-child(16) { animation-delay: 3.0s; }
.node:nth-child(17) { animation-delay: 3.2s; }
.node:nth-child(18) { animation-delay: 3.4s; }
.node:nth-child(19) { animation-delay: 3.6s; }
.node:nth-child(20) { animation-delay: 3.8s; }
.node:nth-child(21) { animation-delay: 4.0s; }
.node:nth-child(22) { animation-delay: 4.2s; }
.node:nth-child(23) { animation-delay: 4.4s; }
.node:nth-child(24) { animation-delay: 4.6s; }
.node:nth-child(25) { animation-delay: 4.8s; }
.node:nth-child(26) { animation-delay: 5.0s; }
.node:nth-child(27) { animation-delay: 5.2s; }
.node:nth-child(28) { animation-delay: 5.4s; }
.node:nth-child(29) { animation-delay: 5.6s; }
.node:nth-child(30) { animation-delay: 5.8s; }
.node:nth-child(31) { animation-delay: 6.0s; }
.node:nth-child(32) { animation-delay: 6.2s; }

@keyframes nodePulse {
    0%, 100% {
        fill: rgba(255, 255, 255, 0.7);
        transform: scale(1);
    }
    50% {
        fill: rgba(255, 255, 255, 1.0);
        transform: scale(1.2);
    }
}

.network-line {
    stroke: rgba(255, 255, 255, 0.7);
    stroke-width: 2;
    stroke-dasharray: 5, 5;
    animation: lineFlow 4s linear infinite;
}

.network-line:nth-child(33) { animation-delay: 0s; }
.network-line:nth-child(34) { animation-delay: 0.3s; }
.network-line:nth-child(35) { animation-delay: 0.6s; }
.network-line:nth-child(36) { animation-delay: 0.9s; }
.network-line:nth-child(37) { animation-delay: 1.2s; }
.network-line:nth-child(38) { animation-delay: 1.5s; }
.network-line:nth-child(39) { animation-delay: 1.8s; }
.network-line:nth-child(40) { animation-delay: 2.1s; }
.network-line:nth-child(41) { animation-delay: 2.4s; }
.network-line:nth-child(42) { animation-delay: 2.7s; }
.network-line:nth-child(43) { animation-delay: 3.0s; }
.network-line:nth-child(44) { animation-delay: 3.3s; }
.network-line:nth-child(45) { animation-delay: 3.6s; }
.network-line:nth-child(46) { animation-delay: 3.9s; }
.network-line:nth-child(47) { animation-delay: 4.2s; }
.network-line:nth-child(48) { animation-delay: 4.5s; }
.network-line:nth-child(49) { animation-delay: 4.8s; }
.network-line:nth-child(50) { animation-delay: 5.1s; }
.network-line:nth-child(51) { animation-delay: 5.4s; }
.network-line:nth-child(52) { animation-delay: 5.7s; }
.network-line:nth-child(53) { animation-delay: 6.0s; }
.network-line:nth-child(54) { animation-delay: 6.3s; }
.network-line:nth-child(55) { animation-delay: 6.6s; }
.network-line:nth-child(56) { animation-delay: 6.9s; }
.network-line:nth-child(57) { animation-delay: 7.2s; }
.network-line:nth-child(58) { animation-delay: 7.5s; }
.network-line:nth-child(59) { animation-delay: 7.8s; }
.network-line:nth-child(60) { animation-delay: 8.1s; }
.network-line:nth-child(61) { animation-delay: 8.4s; }
.network-line:nth-child(62) { animation-delay: 8.7s; }
.network-line:nth-child(63) { animation-delay: 9.0s; }
.network-line:nth-child(64) { animation-delay: 9.3s; }
.network-line:nth-child(65) { animation-delay: 9.6s; }
.network-line:nth-child(66) { animation-delay: 9.9s; }
.network-line:nth-child(67) { animation-delay: 10.2s; }
.network-line:nth-child(68) { animation-delay: 10.5s; }
.network-line:nth-child(69) { animation-delay: 10.8s; }
.network-line:nth-child(70) { animation-delay: 11.1s; }

@keyframes lineFlow {
    0% {
        stroke-dashoffset: 0;
        opacity: 0.6;
    }
    50% {
        opacity: 1.0;
    }
    100% {
        stroke-dashoffset: -20;
        opacity: 0.6;
    }
}

/* Partículas flotantes */
.floating-particles {
    position: absolute;
    width: 100%;
    height: 100%;
}

.particle {
    position: absolute;
    width: 4px;
    height: 4px;
    background: rgba(255, 255, 255, 0.6);
    border-radius: 50%;
    animation: particleFloat 8s linear infinite;
}

.particle:nth-child(1) {
    top: 20%;
    left: 15%;
    animation-delay: 0s;
}

.particle:nth-child(2) {
    top: 60%;
    left: 85%;
    animation-delay: 1.5s;
}

.particle:nth-child(3) {
    top: 80%;
    left: 25%;
    animation-delay: 3s;
}

.particle:nth-child(4) {
    top: 30%;
    left: 75%;
    animation-delay: 4.5s;
}

.particle:nth-child(5) {
    top: 70%;
    left: 50%;
    animation-delay: 6s;
}

@keyframes particleFloat {
    0% { 
        transform: translateY(0px) translateX(0px);
        opacity: 0;
    }
    10% { 
        opacity: 1;
    }
    90% { 
        opacity: 1;
    }
    100% { 
        transform: translateY(-100px) translateX(50px);
        opacity: 0;
    }
}

.minimal-design {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 2;
}

.vertical-line {
    position: absolute;
    left: 0;
    top: 0;
    width: 2px;
    height: 100%;
    background: #ffffff;
    opacity: 0.8;
}

.horizontal-line {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 2px;
    background: #ffffff;
    opacity: 0.8;
}

.top-bar {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: #6b7280;
    opacity: 0.9;
}



/* Responsive */
@media (max-width: 768px) {
    .login-container {
        flex-direction: column;
    }
    
    .logo-panel {
        order: -1;
        min-height: 200px;
    }
    
    .login-panel {
        padding: 1rem;
    }
    
    .brand-name {
        font-size: 2rem;
    }
    
    .welcome-text {
        font-size: 1.25rem;
    }
    
    .logo-container-enhanced {
        width: 95%;
        height: 75%;
    }
    
    .logo-frame {
        padding: 1.5rem;
        border-radius: 30px;
    }
    
    .laab-logo {
        max-width: 500px;
        max-height: 300px;
        border-radius: 28px;
    }
    
    .corner-decoration {
        width: 30px;
        height: 30px;
    }
}

@media (max-width: 480px) {
    .logo-container-enhanced {
        width: 95%;
        height: 75%;
    }
    
    .logo-frame {
        padding: 1.5rem;
        border-radius: 30px;
    }
    
    .laab-logo {
        max-width: 500px;
        max-height: 300px;
        border-radius: 28px;
    }
    
    .corner-decoration {
        width: 30px;
        height: 30px;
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
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Iniciando sesión...';
        submitBtn.disabled = true;
    });
});
</script>
@endsection

@section('adminlte_js')
<script>
// Función para mostrar/ocultar contraseña
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
    }
}

// Función para mostrar loading en el botón
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.querySelector('.login-form');
    const loginBtn = document.querySelector('.login-btn');
    
    if (loginForm && loginBtn) {
        loginForm.addEventListener('submit', function() {
            loginBtn.classList.add('loading');
            loginBtn.disabled = true;
        });
    }
});

// Efectos de entrada para los elementos
document.addEventListener('DOMContentLoaded', function() {
    const elements = document.querySelectorAll('.form-group, .login-header, .login-footer');
    
    elements.forEach((element, index) => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            element.style.transition = 'all 0.6s ease';
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }, index * 100);
    });
});

// Efecto de partículas en el panel derecho
document.addEventListener('DOMContentLoaded', function() {
    const logoPanel = document.querySelector('.logo-panel');
    
    if (logoPanel) {
        // Crear partículas flotantes
        for (let i = 0; i < 20; i++) {
            const particle = document.createElement('div');
            particle.style.position = 'absolute';
            particle.style.width = Math.random() * 4 + 2 + 'px';
            particle.style.height = particle.style.width;
            particle.style.background = 'rgba(255, 255, 255, 0.1)';
            particle.style.borderRadius = '50%';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.top = Math.random() * 100 + '%';
            particle.style.animation = `float ${Math.random() * 3 + 2}s ease-in-out infinite`;
            particle.style.animationDelay = Math.random() * 2 + 's';
            
            logoPanel.appendChild(particle);
        }
    }
});

// CSS para las partículas
const style = document.createElement('style');
style.textContent = `
    @keyframes float {
        0%, 100% { 
            transform: translateY(0px) translateX(0px); 
            opacity: 0.1; 
        }
        50% { 
            transform: translateY(-20px) translateX(10px); 
            opacity: 0.3; 
        }
    }
`;
document.head.appendChild(style);
</script>
@endsection