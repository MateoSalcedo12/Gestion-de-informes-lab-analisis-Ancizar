<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        // Obtener clave de intentos fallidos
        $email = $request->input('email');
        $attemptKey = 'login_attempts_' . md5($email);
        $attempts = Cache::get($attemptKey, 0);

        // Validación básica
        $rules = [
            'email' => 'required|email',
            'password' => 'required|string',
        ];

        // Si hay 3 o más intentos fallidos, requerir CAPTCHA
        if ($attempts >= 3) {
            // Validar CAPTCHA solo si está presente
            $recaptchaResponse = $request->input('g-recaptcha-response');
            
            // Si el CAPTCHA está presente, validarlo
            if (!empty($recaptchaResponse)) {
                if (!$this->validateRecaptcha($recaptchaResponse)) {
                    return back()->withErrors([
                        'captcha' => 'Por favor, completa el CAPTCHA correctamente.',
                    ])->withInput($request->only('email'))
                      ->with('login_attempts', $attempts);
                }
            } else {
                // Si no hay respuesta de CAPTCHA, requerirlo
                return back()->withErrors([
                    'captcha' => 'Por favor, completa el CAPTCHA para continuar.',
                ])->withInput($request->only('email'))
                  ->with('login_attempts', $attempts);
            }
        }

        $request->validate($rules);

        // Intentar autenticar con el sistema estándar de Laravel
        if (Auth::attempt($request->only('email', 'password'), $request->filled('remember'))) {
            // Limpiar intentos fallidos en caso de éxito
            Cache::forget($attemptKey);
            
            $request->session()->regenerate();
            
            // Redirigir según el rol del usuario
            $user = Auth::user();
            if ($user->hasRole('Administrador')) {
                return redirect()->intended('/admin/dashboard')
                    ->with('success', '¡Bienvenido al sistema LAABST!');
            } else {
                return redirect()->intended('/home')
                    ->with('success', '¡Bienvenido al sistema!');
            }
        }

        // Incrementar intentos fallidos
        $attempts++;
        Cache::put($attemptKey, $attempts, now()->addMinutes(30));

        return back()->withErrors([
            'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ])->withInput($request->only('email'))
          ->with('login_attempts', $attempts);
    }

    /**
     * Validar reCAPTCHA v2
     *
     * @param string $response
     * @return bool
     */
    protected function validateRecaptcha($response)
    {
        if (empty($response)) {
            \Log::warning('reCAPTCHA: Respuesta vacía');
            return false;
        }

        $secretKey = env('NOCAPTCHA_SECRET', '6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe'); // Clave de prueba por defecto
        
        try {
            \Log::info('reCAPTCHA: Validando con clave: ' . substr($secretKey, 0, 10) . '...');
            
            $verifyResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secretKey,
                'response' => $response,
                'remoteip' => request()->ip(),
            ]);

            $responseData = $verifyResponse->json();
            
            \Log::info('reCAPTCHA: Respuesta de Google', [
                'success' => $responseData['success'] ?? false,
                'error_codes' => $responseData['error-codes'] ?? [],
                'hostname' => $responseData['hostname'] ?? '',
            ]);
            
            // Las claves de prueba de Google siempre devuelven success = true
            if (isset($responseData['success']) && $responseData['success'] === true) {
                \Log::info('reCAPTCHA: Validación exitosa');
                return true;
            }
            
            \Log::warning('reCAPTCHA: Validación fallida', [
                'error_codes' => $responseData['error-codes'] ?? [],
            ]);
            
            return false;
        } catch (\Exception $e) {
            \Log::error('reCAPTCHA: Error de excepción - ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            
            // En caso de error de conexión, permitir el login (modo failsafe)
            // Esto evita que problemas de red bloqueen el acceso
            \Log::warning('reCAPTCHA: Permitiendo login por error de conexión (modo failsafe)');
            return true;
        }
    }

    /**
     * Mostrar formulario de login
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login')->with('success', 'Has cerrado sesión correctamente.');
    }
}
