<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    // false = la sesión NO se queda abierta "para siempre". Antes se guardaba una cookie de
    // "recordarme" de 5 años, por eso nunca volvía a pedir iniciar sesión. Ahora solo dura
    // lo que diga SESSION_LIFETIME (minutos sin usar la página) en el .env.
    private const RECORDAR_SESION = false;

    public function redirectToGoogle(Request $request)
    {
        // La sesión (donde Socialite guarda el "state") es POR DIRECCIÓN: si la persona empieza en
        // 127.0.0.1 y Google la regresa a localhost (o de www.sinteczate.com a sinteczate.com),
        // el navegador no manda la misma cookie y falla con InvalidStateException; el segundo
        // intento "sí funciona" porque ya quedó en la dirección buena. Por eso, si entró por una
        // dirección distinta a la de GOOGLE_REDIRECT_URI, primero se le pasa a esa dirección.
        $destino = parse_url((string) config('services.google.redirect'));
        if (!empty($destino['host']) && strcasecmp($request->getHost(), $destino['host']) !== 0) {
            $url = ($destino['scheme'] ?? 'https') . '://' . $destino['host']
                . (isset($destino['port']) ? ':' . $destino['port'] : '')
                . '/auth/google/redirect'
                . ($request->getQueryString() ? '?' . $request->getQueryString() : '');
            return redirect()->away($url);
        }

        $driver = Socialite::driver('google');

        // Si esta persona ya entró antes con Google en este navegador, le decimos
        // a Google qué cuenta es (login_hint) para que NO muestre otra vez la
        // pantalla "Selecciona una cuenta" y entre directo.
        // Con ?otra=1 se salta esa ayuda y Google deja elegir otra cuenta.
        $correo = $request->cookie('google_hint');

        if ($request->boolean('otra')) {
            $driver = $driver->with(['prompt' => 'select_account']);
        } elseif ($correo && filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $driver = $driver->with(['login_hint' => $correo]);
        }

        return $driver->redirect();
    }

    // Recuerda 1 año el correo de Google con el que entró (cookie cifrada por Laravel).
    private function recordarCuentaGoogle(?string $correo): void
    {
        if ($correo) {
            Cookie::queue('google_hint', $correo, 60 * 24 * 365);
        }
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Fallo al iniciar sesión con Google: ' . $e->getMessage(), [
                'excepcion' => get_class($e),
                // Datos para ver de un vistazo si es un problema de dirección/sesión:
                'host_actual' => request()->getHost(),
                'host_en_GOOGLE_REDIRECT_URI' => parse_url((string) config('services.google.redirect'), PHP_URL_HOST),
                'llego_cookie_de_sesion' => request()->hasCookie(config('session.cookie')),
            ]);
            return redirect('/acceso')->with('error', 'No se pudo iniciar sesión con Google. Intenta de nuevo.');
        }

        // Busca primero por google_id (ya se registró antes con Google),
        // si no, busca por email (por si ya tenía cuenta creada de otra forma).
        $usuario = Usuario::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if ($usuario) {
            // Si ya existía por email pero sin google_id, lo vinculamos.
            if (!$usuario->google_id) {
                $usuario->google_id = $googleUser->getId();
                $usuario->save();
            }

            // Google ya confirmó que este correo es real, así que si por alguna
            // razón la cuenta existente aún no estaba verificada, la marcamos ahora.
            if (!$usuario->hasVerifiedEmail()) {
                $usuario->markEmailAsVerified();
            }

            if ($usuario->estado === 'suspendido') {
                return redirect('/acceso')->with('error', 'Tu cuenta está suspendida. Motivo: ' . ($usuario->motivo_suspension ?? 'no especificado'));
            }

            Auth::login($usuario, self::RECORDAR_SESION);
            $this->recordarCuentaGoogle($googleUser->getEmail());

            return redirect($usuario->rol === 'admin' ? '/admin' : '/usuario');
        }

        // Usuario nuevo: todavía no lo creamos. Primero le pedimos que
        // acepte los Términos y Condiciones, igual que en el registro normal.
        session([
            'google_pendiente' => [
                'nombre' => $googleUser->getName() ?? $googleUser->getNickname() ?? 'Usuario de Google',
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'foto_perfil' => $googleUser->getAvatar(),
            ],
        ]);

        return redirect('/completar-registro-google');
    }

    // Muestra la pantalla de "acepta los términos" para quien se está
    // registrando por primera vez con Google.
    public function mostrarAceptarTerminosGoogle()
    {
        if (!session()->has('google_pendiente')) {
            return redirect('/acceso');
        }

        return view('aceptar_terminos_google', [
            'nombre' => session('google_pendiente')['nombre'],
        ]);
    }

    // Ya aceptó los términos: ahora sí se crea la cuenta.
    public function confirmarTerminosGoogle(Request $request)
    {
        $request->validate([
            'terminos' => 'required|accepted',
        ], [
            'terminos.required' => 'Debes aceptar los Términos y Condiciones para crear tu cuenta.',
            'terminos.accepted' => 'Debes aceptar los Términos y Condiciones para crear tu cuenta.',
        ]);

        $datos = session('google_pendiente');

        if (!$datos) {
            return redirect('/acceso')->with('error', 'Tu sesión de registro con Google expiró. Intenta de nuevo.');
        }

        // TODO: cuando haya más de una localidad para elegir en el registro,
        // mandarlo a completar su perfil en vez de fijar localidad_id = 1.
        $usuario = Usuario::create([
            'nombre' => $datos['nombre'],
            'email' => $datos['email'],
            'google_id' => $datos['google_id'],
            'foto_perfil' => $datos['foto_perfil'],
            'localidad_id' => 1,
            'rol' => 'usuario',
            'estado' => 'activo',
            'verificacion_estado' => 'pendiente',
            'email_verified_at' => now(),
            'terminos_aceptados_en' => now(),
        ]);

        session()->forget('google_pendiente');

        Auth::login($usuario, self::RECORDAR_SESION);
        $this->recordarCuentaGoogle($datos['email']);

        return redirect('/usuario/profile')->with('status', '¡Bienvenido! Completa tu perfil para empezar a usar la plataforma.');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $usuario = Usuario::where('email', $request->input('email'))->first();

        if (!$usuario || !$usuario->password || !\Illuminate\Support\Facades\Hash::check($request->input('password'), $usuario->password)) {
            return redirect('/acceso')->with('error', 'Correo o contraseña incorrectos.')->withInput();
        }

        if ($usuario->estado === 'suspendido') {
            return redirect('/acceso')->with('error', 'Tu cuenta está suspendida. Motivo: ' . ($usuario->motivo_suspension ?? 'no especificado'));
        }

        Auth::login($usuario, self::RECORDAR_SESION);

        if (!$usuario->hasVerifiedEmail()) {
            return redirect('/email/verify');
        }

        return redirect($usuario->rol === 'admin' ? '/admin' : '/usuario');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:usuarios,email',
            'password' => 'required|string|min:8|confirmed',
            'terminos' => 'required|accepted',
        ], [
            'terminos.required' => 'Debes aceptar los Términos y Condiciones para crear tu cuenta.',
            'terminos.accepted' => 'Debes aceptar los Términos y Condiciones para crear tu cuenta.',
        ]);

        // TODO: cuando haya más de una localidad para elegir en el registro,
        // mandarlo a completar su perfil en vez de fijar localidad_id = 1.
        $usuario = Usuario::create([
            'nombre' => $request->input('nombre'),
            'email' => $request->input('email'),
            'password' => \Illuminate\Support\Facades\Hash::make($request->input('password')),
            'localidad_id' => 1,
            'rol' => 'usuario',
            'estado' => 'activo',
            'verificacion_estado' => 'pendiente',
            'terminos_aceptados_en' => now(),
        ]);

        Auth::login($usuario, self::RECORDAR_SESION);

        $usuario->sendEmailVerificationNotification();

        return redirect('/email/verify')->with('status', 'Te creamos la cuenta. Revisa tu correo para confirmarlo antes de continuar.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function verifyEmailNotice()
    {
        if (Auth::user()->hasVerifiedEmail()) {
            return redirect(Auth::user()->rol === 'admin' ? '/admin' : '/usuario');
        }

        return view('auth.verify-email');
    }

    public function verifyEmail(Request $request)
    {
        $usuario = \App\Models\Usuario::findOrFail($request->route('id'));

        if (!hash_equals((string) $request->route('hash'), sha1($usuario->getEmailForVerification()))) {
            abort(403, 'Link de verificación inválido.');
        }

        if (!$usuario->hasVerifiedEmail()) {
            $usuario->markEmailAsVerified();
        }

        Auth::login($usuario, self::RECORDAR_SESION);

        if ($usuario->rol === 'admin') {
            return redirect('/admin?verificado=1');
        }

        return redirect('/usuario/profile')->with('status', '¡Correo confirmado! Completa tu perfil para empezar a usar la plataforma.');
    }

    public function resendVerification(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect('/usuario');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'Te mandamos otro correo de verificación.');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = \Illuminate\Support\Facades\Password::sendResetLink(
            $request->only('email')
        );

        if ($status === \Illuminate\Support\Facades\Password::RESET_LINK_SENT) {
            return redirect('/acceso')->with('status', 'Te mandamos un correo con un link para restablecer tu contraseña.');
        }

        return redirect('/acceso')->with('error', 'No encontramos ninguna cuenta con ese correo.');
    }

    public function showResetForm($token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => request('email'),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = \Illuminate\Support\Facades\Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($usuario, $password) {
                $usuario->password = \Illuminate\Support\Facades\Hash::make($password);
                $usuario->save();
            }
        );

        if ($status === \Illuminate\Support\Facades\Password::PASSWORD_RESET) {
            return redirect('/acceso')->with('status', 'Tu contraseña se actualizó correctamente. Ya puedes iniciar sesión.');
        }

        return back()->withErrors(['email' => 'Ese link ya no es válido o expiró. Solicita uno nuevo.']);
    }
}
