<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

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
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    protected function authenticated(Request $request, $user)
    {
        if (!$user->otp_enabled) {
            return redirect()->intended(route('examenes.index'));
        }

        $userId = $user->id;
        Auth::logout();
        $request->session()->put('mfa:user_id', $userId);

        // 1. Ya tiene la App vinculada -> pedir código de la App
        if ($user->mfa_method === 'app' && !empty($user->google2fa_secret)) {
            $request->session()->put('mfa:method', 'app');
            return redirect()->route('mfa.form');
        }

        // 2. NO tiene App vinculada -> ir a la pantalla para elegir (Correo o App con QR)
        $request->session()->put('mfa:method', 'setup');
        return redirect()->route('mfa.form');
    }

    
}
