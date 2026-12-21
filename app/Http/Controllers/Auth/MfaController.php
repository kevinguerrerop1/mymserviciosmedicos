<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use PragmaRX\Google2FA\Google2FA;

class MfaController extends Controller
{
    public function showForm()
    {
        if (!session()->has('mfa:user_id')) {
            return redirect()->route('login');
        }

        $user = User::findOrFail(session('mfa:user_id'));
        $method = session('mfa:method', 'app');

        $secret = null;
        $qrUrl = null;

        if ($method === 'setup' || empty($user->google2fa_secret)) {
            $google2fa = new Google2FA();
            $secret = session('mfa:setup_secret');

            if (!$secret) {
                $secret = $google2fa->generateSecretKey();
                session(['mfa:setup_secret' => $secret]);
            }

            $qrUrl = $google2fa->getQRCodeUrl(
                'Intranet M&M',
                $user->email,
                $secret
            );
        }

        return view('auth.mfa', compact('user', 'method', 'secret', 'qrUrl'));
    }

    public function sendEmailFallback()
    {
        if (!session()->has('mfa:user_id')) {
            return redirect()->route('login');
        }

        $user = User::findOrFail(session('mfa:user_id'));
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->otp_code = $otp;
        $user->otp_expires_at = now()->addMinutes(5);
        $user->save();

        Mail::send('emails.otp', ['user' => $user, 'otp' => $otp], function ($message) use ($user) {
            $message->to($user->email)
                    ->subject('Código de Verificación - Intranet M&M');
        });

        session(['mfa:method' => 'email']);

        return back()->with('success', "Enviamos un código de 6 dígitos a {$user->email}. Expira en 5 minutos.");
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code'            => 'required|digits:6',
            'selected_method' => 'required|in:email,app',
        ]);

        if (!session()->has('mfa:user_id')) {
            return redirect()->route('login')->with('error', 'La sesión de verificación expiró.');
        }

        $user = User::findOrFail(session('mfa:user_id'));
        $code = trim($request->code);
        $method = $request->input('selected_method');

        if ($method === 'app') {
            $google2fa = new Google2FA();
            // Si está vinculando por primera vez, usamos el secreto del QR; si no, el guardado en BD
            $secret = $request->input('setup_secret') ?? session('mfa:setup_secret') ?? $user->google2fa_secret;

            if (!$secret || !$google2fa->verifyKey($secret, $code, 2)) {
                return back()->with('error', 'El código de Google Authenticator no es válido.');
            }

            // Si era primera vinculación, la guardamos en la BD
            if (empty($user->google2fa_secret)) {
                $user->google2fa_secret = $secret;
                $user->mfa_method = 'app';
                $user->save();
                session()->forget('mfa:setup_secret');
            }
        } else {
            // Validación estricta solo contra Correo Electrónico
            if (empty($user->otp_code) || !$user->otp_expires_at || now()->greaterThan($user->otp_expires_at)) {
                return back()->with('error', 'No hay un código vigente o ya expiró. Presiona "Enviar código".');
            }

            if ($user->otp_code !== $code) {
                return back()->with('error', 'El código ingresado no coincide con el enviado al correo.');
            }

            $user->otp_code = null;
            $user->otp_expires_at = null;
            $user->save();
        }

        session()->forget(['mfa:user_id', 'mfa:method']);
        Auth::login($user);

        return redirect()->route('examenes.index');
    }
}