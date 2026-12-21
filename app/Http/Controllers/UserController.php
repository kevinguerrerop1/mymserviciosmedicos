<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Laboratorio;
use App\Models\Examen;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use PragmaRX\Google2FA\Google2FA;

class UserController extends Controller
{
    public function index()
    {
        $usuarios = User::with(['roles', 'laboratorio'])->latest()->get();
        $roles = Role::all();
        $laboratorios = Laboratorio::orderBy('nombre', 'asc')->get();

        return view('usuarios.index', compact('usuarios', 'roles', 'laboratorios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|string|email|max:255|unique:users',
            'password'       => 'required|string|min:6',
            'role'           => 'required|exists:roles,name',
            'laboratorio_id' => 'nullable|required_if:role,laboratorio|exists:laboratorios,id',
        ]);

        $user = User::create([
            'name'           => trim($request->name),
            'email'          => trim($request->email),
            'password'       => Hash::make($request->password),
            'laboratorio_id' => $request->role === 'laboratorio' ? $request->laboratorio_id : null,
        ]);

        $user->assignRole($request->role);

        return redirect()->back()->with('success', 'Usuario registrado correctamente.');
    }

    public function edit(User $usuario)
    {
        $usuario->load(['roles', 'laboratorio']);
        $roles = Role::all();
        $laboratorios = Laboratorio::orderBy('nombre', 'asc')->get();

        return view('usuarios.edit', compact('usuario', 'roles', 'laboratorios'));
    }

    public function update(Request $request, User $usuario)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($usuario->id)],
            'password'       => 'nullable|string|min:6',
            'role'           => 'required|exists:roles,name',
            'laboratorio_id' => 'nullable|required_if:role,laboratorio|exists:laboratorios,id',
        ]);

        $datos = [
            'name'           => trim($request->name),
            'email'          => trim($request->email),
            'laboratorio_id' => $request->role === 'laboratorio' ? $request->laboratorio_id : null,
        ];

        if ($request->filled('password')) {
            $datos['password'] = Hash::make($request->password);
        }

        $usuario->update($datos);
        $usuario->syncRoles([$request->role]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $usuario)
    {
        // 1. Evitar que el administrador se autoelimine
        if (auth()->id() === $usuario->id) {
            return redirect()->back()->with('error', 'No puedes darte de baja a ti mismo.');
        }

        // 2. Proteger integridad referencial si tiene exámenes como patólogo
        if (Examen::where('patologo_id', $usuario->id)->exists()) {
            return redirect()->back()->with('error', 'No se puede dar de baja este usuario porque tiene exámenes asociados como patólogo responsable.');
        }

        $usuario->delete();

        return redirect()->route('usuarios.index')->with('success', 'Usuario dado de baja exitosamente.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.current_password' => 'La contraseña actual no coincide con nuestros registros.',
            'password.confirmed'                => 'La confirmación de la nueva contraseña no coincide.',
            'password.min'                      => 'La nueva contraseña debe tener al menos 6 caracteres.',
        ]);

        $user = auth()->user();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'Tu contraseña ha sido actualizada con éxito.');
    }

    // Admin: Habilitar o deshabilitar OTP para un usuario específico
    public function toggleOtp(User $usuario)
    {
        $usuario->otp_enabled = !$usuario->otp_enabled;

        if (!$usuario->otp_enabled) {
            $usuario->otp_code = null;
            $usuario->otp_expires_at = null;
        }

        $usuario->save();

        $estado = $usuario->otp_enabled ? 'habilitado' : 'deshabilitado';
        return back()->with('success', "OTP {$estado} correctamente para {$usuario->name}.");
    }

    // Usuario (Modal): Cambiar entre correo y app autenticadora
    public function updateMfaMethod(Request $request)
    {
        $request->validate([
            'mfa_method' => 'required|in:email,app',
            'code'       => 'nullable|digits:6',
        ]);

        /** @var \App\Models\User $user */
        $user = auth()->user();

        if ($request->mfa_method === 'email') {
            $user->mfa_method = 'email';
            $user->save();
            return back()->with('success', 'Método de verificación actualizado a Correo Electrónico.');
        }

        // Si eligió 'app' y ya tenía su secreto guardado
        if (!empty($user->google2fa_secret) && !$request->filled('code')) {
            $user->mfa_method = 'app';
            $user->save();
            return back()->with('success', 'Método de verificación actualizado a App Autenticadora.');
        }

        // Si está vinculando la app por primera vez
        $secret = session('mfa:setup_secret');
        if (!$secret || !$request->filled('code')) {
            return back()->with('error', 'Debes escanear el código QR e ingresar los 6 dígitos para confirmar.');
        }

        $google2fa = new Google2FA();

        /*dd([
            'secreto_en_sesion' => $secret,
            'codigo_ingresado'  => trim($request->code),
            'codigo_esperado'   => $google2fa->getCurrentOtp($secret),
            'hora_servidor'     => now()->format('Y-m-d H:i:s'),
        ]);*/
        
        // El "2" da una tolerancia de ±1 minuto por si el reloj del PC y el celular tienen un leve desfase
        if (!$google2fa->verifyKey($secret, trim($request->code), 2)) {
            return back()->with('error', 'El código de verificación de la app no coincide.');
        }

        $user->google2fa_secret = $secret;
        $user->mfa_method = 'app';
        $user->save();
        session()->forget('mfa:setup_secret');

        return back()->with('success', 'App Autenticadora vinculada correctamente.');
    }

    public function resetMfaApp()
    {
        $user = auth()->user();
        $user->google2fa_secret = null;
        $user->mfa_method = 'email'; // Vuelve temporalmente a correo hasta que vincule el nuevo QR
        $user->save();

        return back()->with('success', 'App desvinculada. Ahora puedes escanear un nuevo código QR o usar tu correo.');
    }

    // En UserController.php
    public function adminResetMfa($id)
    {
        $usuario = User::findOrFail($id);
        $usuario->google2fa_secret = null;
        $usuario->mfa_method = 'email';
        $usuario->otp_code = null;
        $usuario->otp_expires_at = null;
        $usuario->save();

        return back()->with('success', "Se reinició el 2FA de {$usuario->name}. En su próximo login deberá configurarlo de nuevo.");
    }
}