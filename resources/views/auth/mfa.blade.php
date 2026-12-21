@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow border-0 rounded-3">
                    <div class="card-body p-4 p-md-5 text-center">

                        <h4 class="fw-bold text-primary mb-2">Verificación de Seguridad</h4>
                        <p class="text-muted small mb-4">
                            Para continuar con el acceso debe ingresar un código de seguridad de 6 dígitos.<br>
                            Seleccione el método de recepción del código:
                        </p>

                        @if (session('error'))
                            <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
                        @endif
                        @if (session('success'))
                            <div class="alert alert-success py-2 small">{{ session('success') }}</div>
                        @endif

                        {{-- SELECTOR DE MÉTODO --}}
                        <div class="text-start mx-auto mb-4" style="max-width: 320px;">
                            {{-- Opción 1: Correo Electrónico --}}
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="mfa_selector" id="optEmail"
                                        value="email" {{ $method === 'email' ? 'checked' : '' }}
                                        onchange="cambiarMetodo('email')">
                                    <label class="form-check-label text-primary fw-medium" for="optEmail">
                                        Correo Electrónico
                                    </label>
                                </div>

                                <form method="POST" action="{{ route('mfa.fallback') }}" id="formEnviarCorreo"
                                    class="{{ $method === 'email' ? '' : 'd-none' }}">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm px-3">
                                        Enviar código
                                    </button>
                                </form>
                            </div>

                            {{-- Opción 2: Google Authenticator --}}
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="mfa_selector" id="optApp"
                                    value="app" {{ $method !== 'email' ? 'checked' : '' }}
                                    onchange="cambiarMetodo('app')">
                                <label class="form-check-label text-primary fw-medium" for="optApp">
                                    Google Authenticator
                                </label>
                            </div>
                        </div>

                        {{-- BLOQUE DINÁMICO: CORREO --}}
                        <div id="panelEmail" class="{{ $method === 'email' ? '' : 'd-none' }}">
                            <p class="small text-muted mb-2">
                                Ingrese el código enviado a <strong>{{ $user->email }}</strong>
                            </p>
                            <form method="POST" action="{{ route('mfa.verify') }}">
                                @csrf
                                <input type="hidden" name="selected_method" value="email">
                                <div class="mb-3">
                                    <input type="text" name="code" class="form-control text-center fs-4"
                                        maxlength="6" placeholder="000000" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Verificar e ingresar</button>
                            </form>
                        </div>

                        {{-- BLOQUE DINÁMICO: GOOGLE AUTHENTICATOR --}}
                        <div id="panelApp" class="{{ $method !== 'email' ? '' : 'd-none' }}">
                            @if (empty($user->google2fa_secret) && !empty($secret))
                                {{-- Si aún no ha vinculado la App, mostramos el QR --}}
                                <p class="small text-muted mb-2">
                                    Escanee este código QR en su App Autenticadora:
                                </p>
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data={{ urlencode($qrUrl) }}"
                                    alt="QR 2FA" class="img-thumbnail mb-2">
                                <div class="mb-3">
                                    <small class="text-muted">Clave manual: <code>{{ $secret }}</code></small>
                                </div>
                            @else
                                <p class="small text-muted mb-2">
                                    Ingrese el código de 6 dígitos de su App Autenticadora:
                                </p>
                            @endif

                            <form method="POST" action="{{ route('mfa.verify') }}">
                                @csrf
                                <input type="hidden" name="selected_method" value="app">
                                @if (empty($user->google2fa_secret) && !empty($secret))
                                    <input type="hidden" name="mfa_choice" value="app">
                                    <input type="hidden" name="setup_secret" value="{{ $secret }}">
                                @endif
                                <div class="mb-3">
                                    <input type="text" name="code" class="form-control text-center fs-4"
                                        maxlength="6" placeholder="000000" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Verificar e ingresar</button>
                            </form>
                        </div>

                        <hr class="my-4 text-muted opacity-25">

                        <a href="{{ route('login') }}" class="btn btn-light text-danger btn-sm px-4 border">
                            Volver al Login
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function cambiarMetodo(metodo) {
            const formCorreo = document.getElementById('formEnviarCorreo');
            const panelEmail = document.getElementById('panelEmail');
            const panelApp = document.getElementById('panelApp');

            if (metodo === 'email') {
                formCorreo.classList.remove('d-none');
                panelEmail.classList.remove('d-none');
                panelApp.classList.add('d-none');
            } else {
                formCorreo.classList.add('d-none');
                panelEmail.classList.add('d-none');
                panelApp.classList.remove('d-none');
            }
        }
    </script>
@endsection
