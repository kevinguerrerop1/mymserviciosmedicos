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

        Mail::raw(
            "Tu código de verificación para M&M Servicios Médicos es: {$otp}. Expira en 5 minutos.",
            function ($message) use ($user) {
                $message->to($user->email)->subject('Código de Verificación - Intranet M&M');
            }
        );

        session(['mfa:method' => 'email']);

        return back()->with('success', "Enviamos un código de 6 dígitos a {$user->email}. Expira en 5 minutos.");
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
        ]);

        if (!session()->has('mfa:user_id')) {
            return redirect()->route('login')->with('error', 'La sesión de verificación expiró.');
        }

        $user = User::findOrFail(session('mfa:user_id'));
        $method = session('mfa:method', 'app');
        $code = trim($request->code);
        $google2fa = new Google2FA();

        // Caso 1: Configurando App Autenticadora (QR) por primera vez
        if ($method === 'setup' || $request->input('mfa_choice') === 'app') {
            $secret = $request->input('setup_secret') ?? session('mfa:setup_secret');

            if (!$secret || !$google2fa->verifyKey($secret, $code, 2)) {
                return back()->with('error', 'El código de la App Autenticadora no coincide.');
            }

            $user->google2fa_secret = $secret;
            $user->mfa_method = 'app';
            $user->save();
            session()->forget('mfa:setup_secret');
        }
        // Caso 2: Ya tenía App vinculada
        elseif ($method === 'app') {
            if (!$google2fa->verifyKey($user->google2fa_secret, $code, 2)) {
                return back()->with('error', 'El código de la App Autenticadora no es válido.');
            }
        }
        // Caso 3: Verificación por Correo
        else {
            if ($user->otp_code !== $code || now()->greaterThan($user->otp_expires_at)) {
                return back()->with('error', 'El código de correo no es válido o expiró.');
            }

            $user->mfa_method = 'email';
            $user->otp_code = null;
            $user->otp_expires_at = null;
            $user->save();
        }

        session()->forget(['mfa:user_id', 'mfa:method']);
        Auth::login($user);

        return redirect()->route('examenes.index');
    }
}