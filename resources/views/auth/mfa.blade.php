@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h5 class="mb-0">Verificación en dos pasos (2FA)</h5>
                    </div>
                    <div class="card-body p-4">

                        @if (session('error'))
                            <div class="alert alert-danger py-2">{{ session('error') }}</div>
                        @endif
                        @if (session('success'))
                            <div class="alert alert-success py-2">{{ session('success') }}</div>
                        @endif

                        @if ($method === 'setup')
                            <p class="text-muted small text-center mb-3">
                                Configura tu método de verificación preferido para continuar:
                            </p>

                            <ul class="nav nav-pills nav-fill mb-3" id="mfaTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-app"
                                        type="button">
                                        App Autenticadora
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-email"
                                        type="button">
                                        Correo Electrónico
                                    </button>
                                </li>
                            </ul>

                            <div class="tab-content">
                                {{-- OPCIÓN 1: APP CON QR --}}
                                <div class="tab-pane fade show active text-center" id="tab-app">
                                    <p class="small text-muted mb-2">
                                        Escanea el QR con Google Authenticator o Microsoft Authenticator:
                                    </p>
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode($qrUrl) }}"
                                        alt="QR 2FA" class="img-thumbnail mb-2">
                                    <div class="mb-3">
                                        <small class="text-muted">Clave manual: <code>{{ $secret }}</code></small>
                                    </div>

                                    <form method="POST" action="{{ route('mfa.verify') }}">
                                        @csrf
                                        <input type="hidden" name="mfa_choice" value="app">
                                        <input type="hidden" name="setup_secret" value="{{ $secret }}">
                                        <div class="mb-3">
                                            <input type="text" name="code" class="form-control text-center fs-4"
                                                maxlength="6" placeholder="000000" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary w-100">Confirmar e iniciar
                                            sesión</button>
                                    </form>
                                </div>

                                {{-- OPCIÓN 2: CORREO ELECTRÓNICO --}}
                                <div class="tab-pane fade text-center" id="tab-email">
                                    <p class="small text-muted mb-3">
                                        Te enviaremos un código temporal de 6 dígitos a:<br>
                                        <strong>{{ $user->email }}</strong>
                                    </p>
                                    <form method="POST" action="{{ route('mfa.fallback') }}">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-primary w-100">Enviar código a mi
                                            correo</button>
                                    </form>
                                </div>
                            </div>
                        @else
                            {{-- INGRESO NORMAL (app ya vinculada o correo ya enviado) --}}
                            <p class="text-muted small text-center mb-3">
                                @if ($method === 'app')
                                    Ingresa el código de 6 dígitos de tu <strong>App Autenticadora</strong>.
                                @else
                                    Ingresa el código de 6 dígitos que enviamos a <strong>{{ $user->email }}</strong>.
                                @endif
                            </p>

                            <form method="POST" action="{{ route('mfa.verify') }}">
                                @csrf
                                <div class="mb-3">
                                    <input type="text" name="code" class="form-control text-center fs-4"
                                        maxlength="6" placeholder="000000" autofocus required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Verificar e ingresar</button>
                            </form>

                            @if ($method === 'app')
                                <hr>
                                <form method="POST" action="{{ route('mfa.fallback') }}" class="text-center">
                                    @csrf
                                    <button type="submit" class="btn btn-link btn-sm text-decoration-none">
                                        ¿No tienes la app a mano? Enviar código al correo
                                    </button>
                                </form>
                            @endif
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
