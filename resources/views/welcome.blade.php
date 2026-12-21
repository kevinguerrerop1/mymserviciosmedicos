<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>M&M Servicios Médicos | Laboratorio de Anatomía Patológica &amp; Citodiagnóstico</title>
    <meta name="description"
        content="Laboratorio de referencia en anatomía patológica, biopsias de alta complejidad, citología, PAP en base líquida, VPH e inmunohistoquímica en Curicó, Talca y Rengo.">

    <link rel="icon" type="image/svg+xml" href="{{ asset('img/logo-mmblanco.svg') }}">
    <link rel="shortcut icon" href="{{ asset('img/logo-mym.png') }}" type="image/x-icon">
    <link rel="apple-touch-icon" href="{{ asset('img/logo-mym.png') }}">

    <!-- Fuentes y Bootstrap 5.3 -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --brand-navy: #0a2540;
            --brand-blue: #3d7a99;
            --brand-blue-dark: #2b576d;
            --brand-teal: #0d9488;
            --brand-footer-bg: #4a7d91;
            --border-soft: #e2e8f0;
            --surface-bg: #f8fafc;
            --shadow-subtle: 0 4px 20px -2px rgba(10, 37, 64, 0.06);
            --shadow-card: 0 10px 25px -4px rgba(10, 37, 64, 0.08);
            --shadow-hover: 0 18px 32px -4px rgba(61, 122, 153, 0.18);
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            color: #1e293b;
            background-color: #ffffff;
            scroll-behavior: smooth;
            line-height: 1.6;
        }

        /* ═══ BARRA DE PROGRESO DE SCROLL ═══ */
        #scroll-progress-bar {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 3.5px;
            background: linear-gradient(90deg, var(--brand-blue), var(--brand-teal));
            z-index: 99999;
            transition: width 0.1s ease-out;
        }

        /* ═══ EFECTO DE DESPLAZAMIENTO SUAVE (SCROLL REVEAL) ═══ */
        .reveal-on-scroll {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.7s cubic-bezier(0.16, 1, 0.3, 1), transform 0.7s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }

        .reveal-on-scroll.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .delay-1 {
            transition-delay: 0.1s;
        }

        .delay-2 {
            transition-delay: 0.2s;
        }

        .delay-3 {
            transition-delay: 0.3s;
        }

        .delay-4 {
            transition-delay: 0.4s;
        }

        /* ═══ NAVBAR V2 ═══ */
        .navbar-main-v2 {
            background-color: #ffffff;
            border-bottom: 1px solid #edf2f7;
            padding: 0;
            position: sticky;
            top: 0;
            z-index: 1050;
            box-shadow: 0 4px 20px -4px rgba(10, 37, 64, 0.04);
        }

        .navbar-brand-v2 {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            padding: 10px 0;
        }

        .navbar-brand-v2 img {
            height: 44px;
            width: auto;
            transition: transform 0.2s ease;
        }

        .navbar-brand-v2:hover img {
            transform: scale(1.02);
        }

        .brand-subtitle {
            display: inline-block;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #475569;
            letter-spacing: 0.8px;
            border-left: 2px solid #cbd5e1;
            padding-left: 12px;
            line-height: 1.25;
        }

        .navbar-nav-v2 .nav-link {
            font-weight: 600;
            font-size: 0.78rem;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            color: #475569;
            padding: 22px 13px !important;
            position: relative;
            transition: color 0.2s ease;
        }

        .navbar-nav-v2 .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 13px;
            right: 13px;
            height: 2.5px;
            background-color: var(--brand-blue);
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 0.25s ease;
            border-radius: 2px 2px 0 0;
        }

        .navbar-nav-v2 .nav-link:hover {
            color: var(--brand-blue);
        }

        .navbar-nav-v2 .nav-link:hover::after,
        .navbar-nav-v2 .nav-link.active::after {
            transform: scaleX(1);
        }

        .navbar-nav-v2 .nav-link.active {
            color: var(--brand-blue) !important;
            font-weight: 700;
        }

        .btn-cliente-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 20px;
            border-radius: 50rem;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #ffffff !important;
            background-color: var(--brand-blue);
            border: 1.5px solid var(--brand-blue);
            box-shadow: 0 4px 10px rgba(61, 122, 153, 0.2);
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
        }

        .btn-cliente-pill:hover {
            background-color: var(--brand-blue-dark);
            border-color: var(--brand-blue-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(61, 122, 153, 0.35);
        }

        .navbar-toggler-v2 {
            border: none;
            background: transparent;
            padding: 6px;
            color: var(--brand-blue);
            font-size: 1.5rem;
        }

        .navbar-toggler-v2:focus {
            box-shadow: none;
            outline: none;
        }

        @media (max-width: 1199.98px) {
            .navbar-nav-v2 {
                padding: 16px 0 10px 0;
                border-top: 1px solid #f1f5f9;
                margin-top: 6px;
            }

            .navbar-nav-v2 .nav-link {
                padding: 11px 4px !important;
                border-bottom: 1px solid #f8fafc;
            }

            .navbar-nav-v2 .nav-link::after {
                display: none;
            }

            .btn-cliente-pill {
                display: flex;
                justify-content: center;
                width: 100%;
                margin-top: 12px;
                padding: 11px 0;
            }
        }

        /* ═══ HERO CAROUSEL ═══ */
        .hero-carousel {
            position: relative;
            background-color: #f1f5f9;
        }

        .hero-slide {
            min-height: 520px;
            background-size: cover;
            background-position: center right;
            display: flex;
            align-items: center;
            position: relative;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.96) 0%, rgba(255, 255, 255, 0.90) 45%, rgba(255, 255, 255, 0.3) 100%);
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-subtitle {
            font-size: 1.55rem;
            font-weight: 600;
            color: #1e293b;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 0;
        }

        .hero-big-title {
            font-size: 4.8rem;
            font-weight: 900;
            color: var(--brand-blue);
            letter-spacing: -1.5px;
            line-height: 0.95;
            text-transform: uppercase;
            margin-bottom: 24px;
        }

        .btn-pill-mym {
            background-color: var(--brand-blue);
            color: #ffffff !important;
            font-weight: 700;
            font-size: 0.825rem;
            padding: 10px 28px;
            border-radius: 50rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 2px solid var(--brand-blue);
            transition: all 0.25s ease;
            box-shadow: 0 4px 12px rgba(61, 122, 153, 0.25);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .btn-pill-mym:hover {
            background-color: var(--brand-blue-dark);
            border-color: var(--brand-blue-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(61, 122, 153, 0.35);
        }

        .btn-pill-outline {
            background-color: #ffffff;
            color: var(--brand-blue) !important;
            border: 2px solid var(--brand-blue);
        }

        .btn-pill-outline:hover {
            background-color: var(--brand-blue);
            color: #ffffff !important;
        }

        /* ═══ CARRUSEL DE CLIENTES ═══ */
        .clientes-bar-header {
            background-color: #000000;
            color: #ffffff;
            text-align: center;
            padding: 18px 12px 16px 12px;
        }

        .clientes-bar-header .pre-title {
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-weight: 700;
            color: #94a3b8;
            display: block;
            margin-bottom: 4px;
        }

        .clientes-bar-header h4 {
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin: 0;
        }

        .clientes-carousel-wrapper {
            background: #ffffff;
            padding: 40px 0 48px 0;
            border-bottom: 1px solid var(--border-soft);
            overflow: hidden;
            position: relative;
        }

        .marquee-container {
            display: flex;
            width: max-content;
            animation: marqueeScroll 32s linear infinite;
        }

        .marquee-container:hover {
            animation-play-state: paused;
        }

        @keyframes marqueeScroll {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        .client-logo-item {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 205px;
            height: 96px;
            padding: 12px 22px;
            margin: 0 12px;
            border-radius: 12px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 14px rgba(10, 37, 64, 0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .client-logo-item img {
            max-width: 100%;
            max-height: 64px;
            object-fit: contain;
            filter: grayscale(20%) opacity(0.9);
            transition: all 0.3s ease;
        }

        .client-logo-item:hover {
            background: #ffffff;
            border-color: #94a3b8;
            box-shadow: 0 8px 24px rgba(10, 37, 64, 0.12);
            transform: translateY(-3px);
        }

        .client-logo-item:hover img {
            filter: grayscale(0%) opacity(1);
            transform: scale(1.05);
        }

        /* ═══ TARJETAS DE ESPECIALISTAS (SIMÉTRICAS) ═══ */
        .doctor-card {
            border: 1px solid var(--border-soft);
            border-radius: 16px;
            background: #ffffff;
            padding: 30px 20px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .doctor-card:hover {
            border-color: #93c5fd;
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(61, 122, 153, 0.15);
        }

        .doctor-avatar-wrapper {
            width: 140px;
            height: 140px;
            min-width: 140px;
            min-height: 140px;
            max-width: 140px;
            max-height: 140px;
            border-radius: 50%;
            overflow: hidden;
            margin-bottom: 20px;
            border: 4px solid #f0f7fa;
            box-shadow: 0 6px 16px rgba(10, 37, 64, 0.12);
            position: relative;
            background-color: #f8fafc;
        }

        .doctor-avatar-wrapper img {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            object-position: center top !important;
            display: block;
        }

        /* ═══ CARDS ═══ */
        .card-custom {
            border: 1px solid var(--border-soft);
            border-radius: 12px;
            background: #ffffff;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-subtle);
        }

        .card-custom:hover {
            border-color: #7ca2b8;
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
        }

        .icon-box-primary {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: #f0f7fa;
            color: var(--brand-blue);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            border: 1px solid #dbeafe;
            transition: all 0.25s ease;
        }

        .card-custom:hover .icon-box-primary {
            background: var(--brand-blue);
            color: #ffffff;
            border-color: var(--brand-blue);
        }

        .step-number {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: var(--brand-blue);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            flex-shrink: 0;
        }

        /* ═══ SUCURSALES (FORMATO M+M ESTILIZADO) ═══ */
        .branch-btn {
            border: 1.5px solid var(--border-soft);
            background: #ffffff;
            padding: 16px 18px;
            border-radius: 14px;
            text-align: left;
            width: 100%;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 8px rgba(10, 37, 64, 0.04);
            cursor: pointer;
            position: relative;
        }

        .branch-btn:hover {
            border-color: var(--brand-blue);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(61, 122, 153, 0.15);
        }

        .branch-btn.active {
            border-color: var(--brand-blue);
            background: linear-gradient(135deg, #f0f7fa 0%, #e8f3f8 100%);
            box-shadow: 0 6px 18px rgba(61, 122, 153, 0.18);
        }

        .branch-btn.active strong {
            color: var(--brand-blue);
        }

        .branch-btn.active::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 50%;
            transform: translateX(-50%);
            width: 28px;
            height: 3px;
            background-color: var(--brand-blue);
            border-radius: 3px;
        }

        .branch-info-row {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 11px 15px;
            background-color: var(--surface-bg);
            border: 1px solid #edf2f7;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .branch-info-row:hover {
            border-color: #cbd5e1;
            background-color: #ffffff;
        }

        .branch-icon-box {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(61, 122, 153, 0.12);
            color: var(--brand-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.1rem;
        }

        /* ═══ FOOTER ESTILO MYM CON ESPACIO ═══ */
        .site-footer-v2 {
            background-color: var(--brand-footer-bg);
            padding: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .footer-main {
            padding: 50px 0 40px 0;
        }

        .footer-logo img {
            height: 52px;
            width: auto;
            opacity: 0.95;
            transition: opacity 0.3s ease;
        }

        .footer-col-title {
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #ffffff;
            margin-bottom: 10px;
        }

        .footer-col-text {
            font-size: 0.78rem;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.85);
            margin: 0;
        }

        .footer-col-text a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .footer-col-text a:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        .footer-divider {
            border: none;
            border-top: 1px solid rgba(255, 255, 255, 0.18);
            margin: 0;
        }

        .footer-bottom {
            padding: 18px 0;
            font-size: 0.76rem;
            color: rgba(255, 255, 255, 0.65);
        }

        .btn-intranet-footer {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 16px;
            border-radius: 6px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.45);
            background: transparent;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-intranet-footer:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.8);
            color: #ffffff;
        }

        /* ═══ WHATSAPP FLOTANTE ═══ */
        .btn-whatsapp-float {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 1060;
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: #25d366;
            color: #ffffff !important;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.45);
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-whatsapp-float:hover {
            transform: scale(1.1) rotate(6deg);
            color: #ffffff;
        }
    </style>
</head>

<body data-bs-spy="scroll" data-bs-target="#navPrincipal" data-bs-offset="90" tabindex="0">

    <!-- ═══ BARRA DE PROGRESO DE LECTURA ═══ -->
    <div id="scroll-progress-bar"></div>

    <!-- ═══ NAVBAR PRINCIPAL (INICIO DIRECTO LIMPIO) ═══ -->
    <nav class="navbar navbar-expand-xl navbar-main-v2" id="navPrincipal">
        <div class="container-fluid px-lg-5">
            <a class="navbar-brand-v2" href="#inicio">
                <img src="{{ asset('img/logo-mym.png') }}" alt="M+M Servicios Médicos">
                <span class="brand-subtitle">Laboratorio de Anatomía Patológica</span>
            </a>

            <button class="navbar-toggler-v2 d-xl-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarContenido" aria-controls="navbarContenido" aria-expanded="false"
                aria-label="Abrir navegación">
                <i class="bi bi-list"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarContenido">
                <ul class="navbar-nav navbar-nav-v2 ms-auto align-items-xl-center">
                    <li class="nav-item"><a class="nav-link active" href="#inicio">INICIO</a></li>
                    <li class="nav-item"><a class="nav-link" href="#nosotros">NOSOTROS</a></li>
                    <li class="nav-item"><a class="nav-link" href="#equipo">NUESTRO EQUIPO</a></li>
                    <li class="nav-item"><a class="nav-link" href="#sucursales">SUCURSALES</a></li>
                    <li class="nav-item"><a class="nav-link" href="#servicios">SERVICIOS</a></li>
                    <li class="nav-item"><a class="nav-link" href="#convenios">CONVENIOS</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contacto">CONTACTO</a></li>
                    <li class="nav-item ms-xl-3 mt-2 mt-xl-0">
                        @auth
                            <a href="https://intranet.mymserviciosmedicos.cl/examenes" class="btn-cliente-pill">
                                <i class="bi bi-speedometer2"></i>
                                <span>IR AL SISTEMA</span>
                            </a>
                        @else
                            <a href="https://intranet.mymserviciosmedicos.cl/login" class="btn-cliente-pill">
                                <i class="bi bi-lock-fill"></i>
                                <span>ACCESO A CLIENTES</span>
                            </a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ═══ HERO CAROUSEL ═══ -->
    <div id="inicio" class="hero-carousel">
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6000">
            <div class="carousel-indicators mb-3">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"
                    aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"
                    aria-label="Slide 2"></button>
            </div>

            <div class="carousel-inner">
                <!-- Slide 1 -->
                <div class="carousel-item active">
                    <div class="hero-slide"
                        style="background-image: url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1700&q=80');">
                        <div class="hero-overlay"></div>
                        <div class="container hero-content py-5">
                            <div class="row align-items-center">
                                <div class="col-lg-8 col-xl-7">
                                    <div class="badge bg-white text-secondary border px-3 py-2 fw-bold mb-3">
                                        <i class="bi bi-shield-check text-primary me-1"></i> Laboratorio de Referencia
                                        • Curicó, Talca y Rengo
                                    </div>
                                    <p class="hero-subtitle">HAZ TUS EXÁMENES CON</p>
                                    <h1 class="hero-big-title">NOSOTROS</h1>
                                    <p class="text-secondary fs-6 mb-4 pe-lg-4" style="max-width: 580px;">
                                        Especialistas en anatomía patológica, biopsias de alta complejidad, citología
                                        ginecológica y PAP en base líquida con estricta trazabilidad y rigor
                                        diagnóstico.
                                    </p>
                                    <div class="d-flex flex-wrap gap-3 align-items-center mb-3">
                                        <a href="#servicios" class="btn-pill-mym">VER SERVICIOS</a>
                                        <a href="#contacto" class="btn-pill-mym">CONTACTO</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="carousel-item">
                    <div class="hero-slide"
                        style="background-image: url('https://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&fit=crop&w=1700&q=80');">
                        <div class="hero-overlay"></div>
                        <div class="container hero-content py-5">
                            <div class="row align-items-center">
                                <div class="col-lg-8 col-xl-7">
                                    <div class="badge bg-white text-secondary border px-3 py-2 fw-bold mb-3">
                                        <i class="bi bi-cpu text-info me-1"></i> Tecnología &amp; Automatización LIS
                                    </div>
                                    <p class="hero-subtitle">TRAZABILIDAD Y RIGOR</p>
                                    <h1 class="hero-big-title" style="color: #0a2540;">CIENTÍFICO</h1>
                                    <p class="text-secondary fs-6 mb-4 pe-lg-4" style="max-width: 580px;">
                                        Custodia formal normada Minsal, inmunohistoquímica de precisión y consulta en
                                        línea las 24 horas para médicos cirujanos, clínicas y pacientes.
                                    </p>
                                    <div class="d-flex flex-wrap gap-3 align-items-center mb-3">
                                        <a href="#guia-muestras" class="btn-pill-mym">GUÍA DE MUESTRAS</a>
                                        <a href="https://wa.me/56934488994?text=Hola,%20necesito%20coordinar%20una%20urgencia%20de%20pabellon"
                                            target="_blank" class="btn-pill-mym btn-pill-outline">
                                            <i class="bi bi-whatsapp me-1 text-success"></i> URGENCIAS PABELLÓN
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ CARRUSEL DE CLIENTES (DESTACADO Y NÍTIDO) ═══ -->
    <div class="clientes-bar-header reveal-on-scroll">
        <div class="container">
            <span class="pre-title">LABORATORIO EN CURICÓ</span>
            <h4>ALGUNOS DE NUESTROS CLIENTES</h4>
        </div>
    </div>

    <div class="clientes-carousel-wrapper reveal-on-scroll">
        <div class="marquee-container">
            <div class="client-logo-item"><img src="{{ asset('img/marca1.webp') }}" alt="Cliente" loading="lazy">
            </div>
            <div class="client-logo-item"><img src="{{ asset('img/marca2.webp') }}" alt="Cliente" loading="lazy">
            </div>
            <div class="client-logo-item"><img src="{{ asset('img/marca3.webp') }}" alt="Cliente" loading="lazy">
            </div>
            <div class="client-logo-item"><img src="{{ asset('img/marca4.webp') }}" alt="Cliente" loading="lazy">
            </div>
            <div class="client-logo-item"><img src="{{ asset('img/marca5.webp') }}" alt="Cliente" loading="lazy">
            </div>
            <div class="client-logo-item"><img src="{{ asset('img/marca6.webp') }}" alt="Cliente" loading="lazy">
            </div>
            <div class="client-logo-item"><img src="{{ asset('img/marca8.webp') }}" alt="Cliente" loading="lazy">
            </div>
            <div class="client-logo-item"><img src="{{ asset('img/marca9.webp') }}" alt="Cliente" loading="lazy">
            </div>
            <div class="client-logo-item"><img src="{{ asset('img/marca11.webp') }}" alt="Cliente" loading="lazy">
            </div>
            <div class="client-logo-item"><img src="{{ asset('img/marca12.webp') }}" alt="Cliente" loading="lazy">
            </div>
            <div class="client-logo-item"><img src="{{ asset('img/marca13.webp') }}" alt="Cliente" loading="lazy">
            </div>
            <div class="client-logo-item"><img src="{{ asset('img/marca14.webp') }}" alt="Cliente" loading="lazy">
            </div>

            <!-- Duplicado para loop infinito continuo -->
            <div class="client-logo-item"><img src="{{ asset('img/marca1.webp') }}" alt="Cliente" loading="lazy">
            </div>
            <div class="client-logo-item"><img src="{{ asset('img/marca2.webp') }}" alt="Cliente" loading="lazy">
            </div>
            <div class="client-logo-item"><img src="{{ asset('img/marca3.webp') }}" alt="Cliente" loading="lazy">
            </div>
            <div class="client-logo-item"><img src="{{ asset('img/marca4.webp') }}" alt="Cliente" loading="lazy">
            </div>
            <div class="client-logo-item"><img src="{{ asset('img/marca5.webp') }}" alt="Cliente" loading="lazy">
            </div>
            <div class="client-logo-item"><img src="{{ asset('img/marca6.webp') }}" alt="Cliente" loading="lazy">
            </div>
            <div class="client-logo-item"><img src="{{ asset('img/marca8.webp') }}" alt="Cliente" loading="lazy">
            </div>
            <div class="client-logo-item"><img src="{{ asset('img/marca9.webp') }}" alt="Cliente" loading="lazy">
            </div>
            <div class="client-logo-item"><img src="{{ asset('img/marca11.webp') }}" alt="Cliente" loading="lazy">
            </div>
            <div class="client-logo-item"><img src="{{ asset('img/marca12.webp') }}" alt="Cliente" loading="lazy">
            </div>
            <div class="client-logo-item"><img src="{{ asset('img/marca13.webp') }}" alt="Cliente" loading="lazy">
            </div>
            <div class="client-logo-item"><img src="{{ asset('img/marca14.webp') }}" alt="Cliente" loading="lazy">
            </div>
        </div>
    </div>

    <!-- ═══ NOSOTROS ═══ -->
    <section id="nosotros" class="py-5 bg-white border-bottom">
        <div class="container py-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 reveal-on-scroll">
                    <span class="section-tag">Trayectoria &amp; Ciencia Regional</span>
                    <h2 class="section-heading mt-1 mb-3">Diagnóstico Histopatológico de Alta Precisión</h2>
                    <p class="text-secondary small">
                        <strong>MyM Servicios Médicos (M&amp;M Curicó Ltda.)</strong> nació para responder a la alta
                        demanda de exámenes histológicos y citológicos de pacientes y centros quirúrgicos de Curicó,
                        Talca, Rengo y la zona central.
                    </p>
                    <p class="text-secondary small">
                        Sabemos que detrás de cada biopsia y muestra celular existe una persona esperando orientación
                        para su tratamiento. Por ello, combinamos tecnología automatizada de laboratorio con la
                        exhaustiva lectura de médicos especialistas acreditados.
                    </p>
                    <div class="p-3 bg-light rounded-3 border-start border-4 border-primary mt-3">
                        <span class="fw-bold small text-dark d-block mb-1">
                            <i class="bi bi-quote fs-5 text-primary me-1"></i>Nuestra Misión:
                        </span>
                        <p class="small fst-italic mb-0" style="color: #64748b;">
                            "Garantizar que el paciente que nos confía sus estudios de biopsias, citologías y
                            papanicolaous reciba el mejor servicio profesional que permita determinar el tratamiento
                            médico adecuado en cada caso particular."
                        </p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-sm-6 reveal-on-scroll delay-1">
                            <div class="card card-custom p-3 h-100">
                                <i class="bi bi-person-vcard fs-3 text-primary mb-2"></i>
                                <h6 class="fw-bold text-dark">Patólogos Certificados SIS</h6>
                                <p class="text-secondary small mb-0">Médicos cirujanos con especialidad certificada e
                                    inscritos en el Registro de Prestadores Individuales de la Superintendencia de
                                    Salud.</p>
                            </div>
                        </div>
                        <div class="col-sm-6 reveal-on-scroll delay-2">
                            <div class="card card-custom p-3 h-100">
                                <i class="bi bi-cpu fs-3 text-primary mb-2"></i>
                                <h6 class="fw-bold text-dark">Procesamiento Automatizado</h6>
                                <p class="text-secondary small mb-0">Microtomía de alta precisión, citología en base
                                    líquida e inclusión en parafina con estrictos controles diarios.</p>
                            </div>
                        </div>
                        <div class="col-sm-6 reveal-on-scroll delay-3">
                            <div class="card card-custom p-3 h-100">
                                <i class="bi bi-archive fs-3 text-primary mb-2"></i>
                                <h6 class="fw-bold text-dark">Custodia Formal Minsal</h6>
                                <p class="text-secondary small mb-0">Bodega climatizada de archivo permanente para
                                    tacos de parafina y placas histológicas bajo norma sanitaria.</p>
                            </div>
                        </div>
                        <div class="col-sm-6 reveal-on-scroll delay-4">
                            <div class="card card-custom p-3 h-100">
                                <i class="bi bi-bell fs-3 text-primary mb-2"></i>
                                <h6 class="fw-bold text-dark">Alerta Hallazgos Críticos</h6>
                                <p class="text-secondary small mb-0">Comunicación proactiva y directa con el médico
                                    tratante ante sospecha de malignidad o márgenes comprometidos.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ SECCIÓN NUESTRO EQUIPO (SIMÉTRICO Y EQUILIBRADO) ═══ -->
    <section id="equipo" class="py-5 bg-light border-top border-bottom">
        <div class="container py-4">
            <div class="text-center max-w-700 mx-auto mb-5 reveal-on-scroll">
                <span class="badge bg-primary-subtle text-primary fw-bold text-uppercase px-3 py-2 rounded-pill mb-2">
                    Cuerpo Clínico y Técnico
                </span>
                <h2 class="display-6 fw-bold text-dark mb-3">Especialistas en Anatomía Patológica</h2>
                <p class="text-secondary mb-0">Supervisión médica y técnica dedicada a la exactitud diagnóstica
                    morfológica.</p>
            </div>

            <div class="row g-4 justify-content-center">
                <!-- 1. Dr. Christian Olaf Holmstrom -->
                <div class="col-lg-4 col-md-6 reveal-on-scroll delay-1">
                    <div class="doctor-card h-100 text-center">
                        <div class="doctor-avatar-wrapper mx-auto mb-4">
                            <img src="{{ asset('img/m3-600x600.webp') }}" alt="Dr. Christian Olaf Holmstrom"
                                loading="lazy">
                        </div>
                        <h3 class="h5 fw-bold text-dark mb-1">Dr. Christian Olaf Holmstrom</h3>
                        <span class="badge bg-info-subtle text-primary border border-info-subtle mb-3">
                            Médico Cirujano • Anatomía Patológica
                        </span>
                        <p class="text-secondary small mb-0">
                            <strong>Especialidad Certificada en Anatomía Patológica.</strong> Diagnóstico
                            histopatológico, patología quirúrgica y citodiagnóstico de alta complejidad.
                        </p>
                    </div>
                </div>

                <!-- 2. Dr. Arturo Hernán Escalona -->
                <div class="col-lg-4 col-md-6 reveal-on-scroll delay-2">
                    <div class="doctor-card h-100 text-center">
                        <div class="doctor-avatar-wrapper mx-auto mb-4">
                            <img src="{{ asset('img/m1-600x600.webp') }}" alt="Dr. Arturo Hernán Escalona"
                                loading="lazy">
                        </div>
                        <h3 class="h5 fw-bold text-dark mb-1">Dr. Arturo Hernán Escalona</h3>
                        <span class="badge bg-info-subtle text-primary border border-info-subtle mb-3">
                            Médico Cirujano • Anatomía Patológica
                        </span>
                        <p class="text-secondary small mb-0">
                            <strong>Especialidad Certificada en Anatomía Patológica.</strong> Miembro de la
                            <em>ISUP</em> y Fellow del <em>College of American Pathologists</em> (IFCAP).
                        </p>
                    </div>
                </div>

                <!-- 3. Eduardo Esteban Moyano -->
                <div class="col-lg-4 col-md-6 reveal-on-scroll delay-3">
                    <div class="doctor-card h-100 text-center">
                        <div class="doctor-avatar-wrapper mx-auto mb-4">
                            <img src="{{ asset('img/m2-600x600.webp') }}" alt="Eduardo Esteban Moyano"
                                loading="lazy">
                        </div>
                        <h3 class="h5 fw-bold text-dark mb-1">Eduardo Esteban Moyano</h3>
                        <span class="badge bg-info-subtle text-primary border border-info-subtle mb-3">
                            Tecnólogo Médico • Morfofisiopatología
                        </span>
                        <p class="text-secondary small mb-0">
                            <strong>Mención en Morfofisiopatología y Citodiagnóstico.</strong> Supervisión técnica
                            integral del procesamiento de tejidos y aseguramiento de calidad.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ SUCURSALES (PALETA Y FORMATO M+M ESTILIZADO) ═══ -->
    <section id="sucursales" class="py-5 bg-white border-bottom">
        <div class="container py-4">
            <div class="text-center mb-5 reveal-on-scroll">
                <span class="badge bg-primary-subtle text-primary fw-bold text-uppercase px-3 py-2 rounded-pill mb-2">
                    Cobertura Regional
                </span>
                <h2 class="display-6 fw-bold text-dark mt-1">Nuestras 4 Sedes de Atención</h2>
                <p class="text-secondary small mb-0">Recepción directa de piezas quirúrgicas, citologías, entrega de
                    insumos e informes.</p>
            </div>

            <!-- Botones de Pestañas con estilo Píldora Médica -->
            <div class="row g-3 justify-content-center mb-4 reveal-on-scroll">
                <div class="col-6 col-md-3">
                    <button class="branch-btn active" onclick="mostrarSucursal('matriz', this)">
                        <span class="d-block small text-muted text-uppercase fw-bold"
                            style="font-size: 0.68rem; letter-spacing: 0.8px;">01. CASA MATRIZ</span>
                        <strong class="fs-6 text-dark d-block">Curicó Centro</strong>
                    </button>
                </div>
                <div class="col-6 col-md-3">
                    <button class="branch-btn" onclick="mostrarSucursal('sanmartin', this)">
                        <span class="d-block small text-muted text-uppercase fw-bold"
                            style="font-size: 0.68rem; letter-spacing: 0.8px;">02. SECTOR SALUD</span>
                        <strong class="fs-6 text-dark d-block">Curicó Villota</strong>
                    </button>
                </div>
                <div class="col-6 col-md-3">
                    <button class="branch-btn" onclick="mostrarSucursal('talca', this)">
                        <span class="d-block small text-muted text-uppercase fw-bold"
                            style="font-size: 0.68rem; letter-spacing: 0.8px;">03. CAPITAL REGIONAL</span>
                        <strong class="fs-6 text-dark d-block">Talca Centro</strong>
                    </button>
                </div>
                <div class="col-6 col-md-3">
                    <button class="branch-btn" onclick="mostrarSucursal('rengo', this)">
                        <span class="d-block small text-muted text-uppercase fw-bold"
                            style="font-size: 0.68rem; letter-spacing: 0.8px;">04. REGIÓN O'HIGGINS</span>
                        <strong class="fs-6 text-dark d-block">Sede Rengo</strong>
                    </button>
                </div>
            </div>

            <!-- Tarjeta Contenedora Principal -->
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white border reveal-on-scroll"
                style="border: 1px solid var(--border-soft) !important;">

                <!-- 01. Casa Matriz Curicó -->
                <div id="suc-matriz" class="branch-content">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-7">
                            <span class="badge px-3 py-2 rounded-pill fw-bold mb-3"
                                style="background-color: rgba(61, 122, 153, 0.12); color: var(--brand-blue); font-size: 0.72rem; letter-spacing: 0.6px; text-transform: uppercase;">
                                Laboratorio Principal de Procesamiento
                            </span>
                            <h3 class="fw-bold mb-2" style="color: var(--brand-navy);">Casa Matriz Curicó</h3>
                            <p class="text-secondary small mb-4">
                                Instalaciones equipadas con microtomía de alta precisión, área de inclusión en parafina
                                y custodia central de archivos histológicos.
                            </p>

                            <div class="d-flex flex-column gap-2">
                                <div class="branch-info-row">
                                    <div class="branch-icon-box"><i class="bi bi-geo-alt-fill"></i></div>
                                    <div>
                                        <span class="d-block text-muted small fw-bold"
                                            style="font-size: 0.68rem; text-transform: uppercase;">Dirección</span>
                                        <span class="small fw-semibold text-dark">Manuel Rodríguez #565, Box 8, Curicó,
                                            Región del Maule</span>
                                    </div>
                                </div>
                                <div class="branch-info-row">
                                    <div class="branch-icon-box"><i class="bi bi-clock-fill"></i></div>
                                    <div>
                                        <span class="d-block text-muted small fw-bold"
                                            style="font-size: 0.68rem; text-transform: uppercase;">Horario de
                                            Atención</span>
                                        <span class="small fw-semibold text-dark">Lunes a Viernes de 08:30 a 18:30 hrs
                                            continuado</span>
                                    </div>
                                </div>
                                <div class="branch-info-row">
                                    <div class="branch-icon-box"><i class="bi bi-envelope-fill"></i></div>
                                    <div>
                                        <span class="d-block text-muted small fw-bold"
                                            style="font-size: 0.68rem; text-transform: uppercase;">Correo
                                            Electrónico</span>
                                        <a href="mailto:casamatriz@mymserviciosmedicos.cl"
                                            class="small fw-semibold text-decoration-none"
                                            style="color: var(--brand-blue);">casamatriz@mymserviciosmedicos.cl</a>
                                    </div>
                                </div>
                                <div class="branch-info-row">
                                    <div class="branch-icon-box"
                                        style="background: rgba(37, 211, 102, 0.15); color: #16a34a;"><i
                                            class="bi bi-whatsapp"></i></div>
                                    <div>
                                        <span class="d-block text-muted small fw-bold"
                                            style="font-size: 0.68rem; text-transform: uppercase;">Teléfono /
                                            WhatsApp</span>
                                        <span class="small fw-semibold text-dark">+56 9 3448 8994</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción al estilo M+M -->
                        <div class="col-lg-5 text-center ps-lg-4">
                            <div class="p-4 rounded-4"
                                style="background: var(--surface-bg); border: 1px dashed var(--border-soft);">
                                <i class="bi bi-hospital fs-1 mb-2 d-block" style="color: var(--brand-blue);"></i>
                                <h6 class="fw-bold text-dark mb-1">Recepción Directa</h6>
                                <p class="text-secondary small mb-3">Atención presencial a pacientes y retiro para
                                    clínicas.</p>
                                <a href="https://maps.google.com/?q=Manuel+Rodriguez+565+Curico" target="_blank"
                                    class="btn-pill-mym w-100 mb-2 py-2">
                                    <i class="bi bi-map-fill me-2"></i> Abrir en Google Maps
                                </a>
                                <a href="https://wa.me/56934488994?text=Hola,%20consulta%20para%20Casa%20Matriz%20Curicó"
                                    target="_blank" class="btn-pill-mym btn-pill-outline w-100 py-2">
                                    <i class="bi bi-whatsapp text-success me-2"></i> Contactar por WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 02. Curicó Villota (San Martín) -->
                <div id="suc-sanmartin" class="branch-content d-none">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-7">
                            <span class="badge px-3 py-2 rounded-pill fw-bold mb-3"
                                style="background-color: rgba(61, 122, 153, 0.12); color: var(--brand-blue); font-size: 0.72rem; letter-spacing: 0.6px; text-transform: uppercase;">
                                Edificio Médico Villota
                            </span>
                            <h3 class="fw-bold mb-2" style="color: var(--brand-navy);">Sucursal Curicó San Martín</h3>
                            <p class="text-secondary small mb-4">
                                En el corazón del sector salud de Curicó, brindando conectividad directa con consultas
                                de especialistas y pabellones ambulatorios.
                            </p>

                            <div class="d-flex flex-column gap-2">
                                <div class="branch-info-row">
                                    <div class="branch-icon-box"><i class="bi bi-geo-alt-fill"></i></div>
                                    <div>
                                        <span class="d-block text-muted small fw-bold"
                                            style="font-size: 0.68rem; text-transform: uppercase;">Dirección</span>
                                        <span class="small fw-semibold text-dark">Villota #160, Oficina 301,
                                            Curicó</span>
                                    </div>
                                </div>
                                <div class="branch-info-row">
                                    <div class="branch-icon-box"><i class="bi bi-clock-fill"></i></div>
                                    <div>
                                        <span class="d-block text-muted small fw-bold"
                                            style="font-size: 0.68rem; text-transform: uppercase;">Horario de
                                            Atención</span>
                                        <span class="small fw-semibold text-dark">Lunes a Viernes de 09:00 a 13:00 y
                                            15:00 a 18:30 hrs</span>
                                    </div>
                                </div>
                                <div class="branch-info-row">
                                    <div class="branch-icon-box"><i class="bi bi-envelope-fill"></i></div>
                                    <div>
                                        <span class="d-block text-muted small fw-bold"
                                            style="font-size: 0.68rem; text-transform: uppercase;">Correo
                                            Electrónico</span>
                                        <a href="mailto:sanmartin@mymserviciosmedicos.cl"
                                            class="small fw-semibold text-decoration-none"
                                            style="color: var(--brand-blue);">sanmartin@mymserviciosmedicos.cl</a>
                                    </div>
                                </div>
                                <div class="branch-info-row">
                                    <div class="branch-icon-box"
                                        style="background: rgba(37, 211, 102, 0.15); color: #16a34a;"><i
                                            class="bi bi-whatsapp"></i></div>
                                    <div>
                                        <span class="d-block text-muted small fw-bold"
                                            style="font-size: 0.68rem; text-transform: uppercase;">Teléfono /
                                            WhatsApp</span>
                                        <span class="small fw-semibold text-dark">+56 9 3448 8994</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5 text-center ps-lg-4">
                            <div class="p-4 rounded-4"
                                style="background: var(--surface-bg); border: 1px dashed var(--border-soft);">
                                <i class="bi bi-geo-alt fs-1 mb-2 d-block" style="color: var(--brand-blue);"></i>
                                <h6 class="fw-bold text-dark mb-1">Sector Salud Curicó</h6>
                                <p class="text-secondary small mb-3">Conexión directa con consultas y especialistas.
                                </p>
                                <a href="https://maps.google.com/?q=Villota+160+Curico" target="_blank"
                                    class="btn-pill-mym w-100 mb-2 py-2">
                                    <i class="bi bi-map-fill me-2"></i> Abrir en Google Maps
                                </a>
                                <a href="https://wa.me/56934488994?text=Hola,%20consulta%20para%20Sucursal%20Villota%20Curicó"
                                    target="_blank" class="btn-pill-mym btn-pill-outline w-100 py-2">
                                    <i class="bi bi-whatsapp text-success me-2"></i> Contactar por WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 03. Talca Centro -->
                <div id="suc-talca" class="branch-content d-none">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-7">
                            <span class="badge px-3 py-2 rounded-pill fw-bold mb-3"
                                style="background-color: rgba(61, 122, 153, 0.12); color: var(--brand-blue); font-size: 0.72rem; letter-spacing: 0.6px; text-transform: uppercase;">
                                Provincia de Talca
                            </span>
                            <h3 class="fw-bold mb-2" style="color: var(--brand-navy);">Sucursal Talca Centro</h3>
                            <p class="text-secondary small mb-4">
                                Recepción diaria de muestras quirúrgicas procedentes de clínicas, pabellones y consultas
                                médicas de Talca, Linares y la provincia.
                            </p>

                            <div class="d-flex flex-column gap-2">
                                <div class="branch-info-row">
                                    <div class="branch-icon-box"><i class="bi bi-geo-alt-fill"></i></div>
                                    <div>
                                        <span class="d-block text-muted small fw-bold"
                                            style="font-size: 0.68rem; text-transform: uppercase;">Dirección</span>
                                        <span class="small fw-semibold text-dark">Calle 1 Norte #1209 (esq. 1
                                            Poniente), Talca</span>
                                    </div>
                                </div>
                                <div class="branch-info-row">
                                    <div class="branch-icon-box"><i class="bi bi-clock-fill"></i></div>
                                    <div>
                                        <span class="d-block text-muted small fw-bold"
                                            style="font-size: 0.68rem; text-transform: uppercase;">Horario de
                                            Atención</span>
                                        <span class="small fw-semibold text-dark">Lunes a Viernes de 08:30 a 13:00 y
                                            14:00 a 18:00 hrs</span>
                                    </div>
                                </div>
                                <div class="branch-info-row">
                                    <div class="branch-icon-box"><i class="bi bi-envelope-fill"></i></div>
                                    <div>
                                        <span class="d-block text-muted small fw-bold"
                                            style="font-size: 0.68rem; text-transform: uppercase;">Correo
                                            Electrónico</span>
                                        <a href="mailto:talca@mymserviciosmedicos.cl"
                                            class="small fw-semibold text-decoration-none"
                                            style="color: var(--brand-blue);">talca@mymserviciosmedicos.cl</a>
                                    </div>
                                </div>
                                <div class="branch-info-row">
                                    <div class="branch-icon-box"
                                        style="background: rgba(37, 211, 102, 0.15); color: #16a34a;"><i
                                            class="bi bi-whatsapp"></i></div>
                                    <div>
                                        <span class="d-block text-muted small fw-bold"
                                            style="font-size: 0.68rem; text-transform: uppercase;">Teléfono /
                                            WhatsApp</span>
                                        <span class="small fw-semibold text-dark">+56 9 3448 8994</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5 text-center ps-lg-4">
                            <div class="p-4 rounded-4"
                                style="background: var(--surface-bg); border: 1px dashed var(--border-soft);">
                                <i class="bi bi-building fs-1 mb-2 d-block" style="color: var(--brand-blue);"></i>
                                <h6 class="fw-bold text-dark mb-1">Capital Regional</h6>
                                <p class="text-secondary small mb-3">Punto de recepción para Talca y Linares.</p>
                                <a href="https://maps.google.com/?q=1+Norte+1209+Talca" target="_blank"
                                    class="btn-pill-mym w-100 mb-2 py-2">
                                    <i class="bi bi-map-fill me-2"></i> Abrir en Google Maps
                                </a>
                                <a href="https://wa.me/56934488994?text=Hola,%20consulta%20para%20Sucursal%20Talca"
                                    target="_blank" class="btn-pill-mym btn-pill-outline w-100 py-2">
                                    <i class="bi bi-whatsapp text-success me-2"></i> Contactar por WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 04. Sede Rengo -->
                <div id="suc-rengo" class="branch-content d-none">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-7">
                            <span class="badge px-3 py-2 rounded-pill fw-bold mb-3"
                                style="background-color: rgba(61, 122, 153, 0.12); color: var(--brand-blue); font-size: 0.72rem; letter-spacing: 0.6px; text-transform: uppercase;">
                                Región de O'Higgins
                            </span>
                            <h3 class="fw-bold mb-2" style="color: var(--brand-navy);">Sucursal Rengo</h3>
                            <p class="text-secondary small mb-4">
                                Cobertura directa para pacientes, centros médicos y pabellones de Rengo, San Fernando,
                                Requínoa y comunas vecinas.
                            </p>

                            <div class="d-flex flex-column gap-2">
                                <div class="branch-info-row">
                                    <div class="branch-icon-box"><i class="bi bi-geo-alt-fill"></i></div>
                                    <div>
                                        <span class="d-block text-muted small fw-bold"
                                            style="font-size: 0.68rem; text-transform: uppercase;">Dirección</span>
                                        <span class="small fw-semibold text-dark">Calle Alonso de Ercilla #305,
                                            Rengo</span>
                                    </div>
                                </div>
                                <div class="branch-info-row">
                                    <div class="branch-icon-box"><i class="bi bi-clock-fill"></i></div>
                                    <div>
                                        <span class="d-block text-muted small fw-bold"
                                            style="font-size: 0.68rem; text-transform: uppercase;">Horario de
                                            Atención</span>
                                        <span class="small fw-semibold text-dark">Lunes a Viernes de 09:00 a 13:30 y
                                            15:00 a 18:30 hrs</span>
                                    </div>
                                </div>
                                <div class="branch-info-row">
                                    <div class="branch-icon-box"><i class="bi bi-envelope-fill"></i></div>
                                    <div>
                                        <span class="d-block text-muted small fw-bold"
                                            style="font-size: 0.68rem; text-transform: uppercase;">Correo
                                            Electrónico</span>
                                        <a href="mailto:rengo@mymserviciosmedicos.cl"
                                            class="small fw-semibold text-decoration-none"
                                            style="color: var(--brand-blue);">rengo@mymserviciosmedicos.cl</a>
                                    </div>
                                </div>
                                <div class="branch-info-row">
                                    <div class="branch-icon-box"
                                        style="background: rgba(37, 211, 102, 0.15); color: #16a34a;"><i
                                            class="bi bi-whatsapp"></i></div>
                                    <div>
                                        <span class="d-block text-muted small fw-bold"
                                            style="font-size: 0.68rem; text-transform: uppercase;">Teléfono /
                                            WhatsApp</span>
                                        <span class="small fw-semibold text-dark">+56 9 3448 8994</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5 text-center ps-lg-4">
                            <div class="p-4 rounded-4"
                                style="background: var(--surface-bg); border: 1px dashed var(--border-soft);">
                                <i class="bi bi-pin-map fs-1 mb-2 d-block" style="color: var(--brand-blue);"></i>
                                <h6 class="fw-bold text-dark mb-1">Región de O'Higgins</h6>
                                <p class="text-secondary small mb-3">Atención para Rengo, San Fernando y comunas
                                    vecinas.</p>
                                <a href="https://maps.google.com/?q=Alonso+de+Ercilla+305+Rengo" target="_blank"
                                    class="btn-pill-mym w-100 mb-2 py-2">
                                    <i class="bi bi-map-fill me-2"></i> Abrir en Google Maps
                                </a>
                                <a href="https://wa.me/56934488994?text=Hola,%20consulta%20para%20Sucursal%20Rengo"
                                    target="_blank" class="btn-pill-mym btn-pill-outline w-100 py-2">
                                    <i class="bi bi-whatsapp text-success me-2"></i> Contactar por WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ═══ SERVICIOS ═══ -->
    <section id="servicios" class="py-5 bg-light border-bottom">
        <div class="container py-4">
            <div class="text-center mb-5 reveal-on-scroll">
                <span class="section-tag">Cartera Diagnóstica</span>
                <h2 class="section-heading mt-1">Líneas de Análisis Anatomo-Patológico</h2>
                <p class="text-secondary small">Diagnóstico de baja, mediana y alta complejidad según estándares del
                    Instituto de Salud Pública (ISP).</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4 reveal-on-scroll delay-1">
                    <div class="card card-custom p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="icon-box-primary"><i class="bi bi-file-earmark-medical"></i></div>
                            <span class="badge bg-light text-primary border">Baja, Media y Alta</span>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Biopsias Quirúrgicas &amp; Diferidas</h5>
                        <p class="text-secondary small mb-3">Piezas de resección quirúrgica, biopsias endoscópicas
                            (digestivas, urológicas) y punciones con aguja gruesa (tru-cut).</p>
                        <ul class="text-secondary small ps-3 mb-0">
                            <li>Descripción macroscópica estandarizada.</li>
                            <li>Evaluación exhaustiva de márgenes de resección.</li>
                            <li>Gradación histopatológica tumoral.</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 reveal-on-scroll delay-2">
                    <div class="card card-custom p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="icon-box-primary"><i class="bi bi-eyedropper"></i></div>
                            <span class="badge bg-light text-primary border">Bethesda 2014</span>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Citologías Ginecológicas &amp; PAP</h5>
                        <p class="text-secondary small mb-3">Pesquisa celular de cuello uterino mediante frotis
                            convencional (Papanicolaou) y Citología en Base Líquida (ThinPrep).</p>
                        <ul class="text-secondary small ps-3 mb-0">
                            <li>Informe estandarizado Bethesda internacional.</li>
                            <li>Disminución significativa de muestras insatisfactorias.</li>
                            <li>Doble lectura médica ante atipias celulares.</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 reveal-on-scroll delay-3">
                    <div class="card card-custom p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="icon-box-primary"><i class="bi bi-virus"></i></div>
                            <span class="badge bg-light text-primary border">Biología Molecular</span>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Tipificación de Virus Papiloma (VPH)</h5>
                        <p class="text-secondary small mb-3">Detección y genotipificación por PCR de virus papiloma
                            humano de alto y bajo riesgo oncogénico (VPH 16, 18 y otros).</p>
                        <ul class="text-secondary small ps-3 mb-0">
                            <li>Detección molecular precoz de alta especificidad.</li>
                            <li>Co-test citología + tipificación viral.</li>
                            <li>Compatible con vial de citología líquida.</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 reveal-on-scroll delay-1">
                    <div class="card card-custom p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="icon-box-primary"><i class="bi bi-droplet-half"></i></div>
                            <span class="badge bg-light text-primary border">No Ginecológica</span>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Citología General &amp; PAAF</h5>
                        <p class="text-secondary small mb-3">Líquidos biológicos (ascítico, pleural, orina, quistes) y
                            punción aspirativa con aguja fina de tiroides, mama y partes blandas.</p>
                        <ul class="text-secondary small ps-3 mb-0">
                            <li>PAAF tiroidea bajo sistema Bethesda.</li>
                            <li>Bloque celular (Cell Block) para estudios complementarios.</li>
                            <li>Citocentrifugación de derrames corporales.</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 reveal-on-scroll delay-2">
                    <div class="card card-custom p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="icon-box-primary"><i class="bi bi-virus2"></i></div>
                            <span class="badge bg-light text-primary border">Inmunomarcación</span>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Inmunohistoquímica &amp; Fluorescencia</h5>
                        <p class="text-secondary small mb-3">Panel de anticuerpos para la clasificación fenotípica de
                            tumores y marcadores pronósticos de neoplasias mamarias y digestivas.</p>
                        <ul class="text-secondary small ps-3 mb-0">
                            <li>Panel mamario: RE/RP, HER2, Ki-67.</li>
                            <li>Marcadores linfoides, melanocíticos y epiteliales.</li>
                            <li>Histoquímica especial (PAS, Grocott, Ziehl).</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 reveal-on-scroll delay-3">
                    <div class="card card-custom p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="icon-box-primary"><i class="bi bi-truck"></i></div>
                            <span class="badge bg-light text-primary border">Logística &amp; Valijas</span>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Retiro de Valijas &amp; Suministro de Insumos</h5>
                        <p class="text-secondary small mb-3">Abastecimiento de frascos con formalina al 10% y láminas
                            portaobjetos con retiro periódico de valijas en pabellón.</p>
                        <ul class="text-secondary small ps-3 mb-0">
                            <li>Cadena de custodia formal de piezas quirúrgicas.</li>
                            <li>Reposición inmediata de insumos de recolección.</li>
                            <li>Valijas rígidas con sellado hermético.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ GUÍA DE MUESTRAS ═══ -->
    <section id="guia-muestras" class="py-5 bg-white border-bottom">
        <div class="container py-4">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5 reveal-on-scroll">
                    <span class="section-tag">Fase Preanalítica</span>
                    <h2 class="section-heading mt-1 mb-3">Guía de Toma &amp; Fijación de Muestras</h2>
                    <p class="text-secondary small mb-3">
                        La preservación celular depende directamente de la fijación inmediata tras la intervención.
                        Respete las pautas técnicas normadas por el Ministerio de Salud:
                    </p>
                    <div class="alert alert-warning border small text-dark p-3 rounded-3 mb-4">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bi bi-exclamation-triangle-fill text-warning fs-5"></i>
                            <strong>Regla de Oro Preanalítica:</strong>
                        </div>
                        Nunca utilice suero fisiológico, agua ni alcohol para biopsias diferidas. La autólisis tisular
                        invalida el diagnóstico anatomopatológico.
                    </div>
                    <div class="card card-custom p-4 bg-light border">
                        <h6 class="fw-bold text-dark small mb-2 d-flex align-items-center gap-2">
                            <i class="bi bi-calculator text-primary"></i> Calculadora de Formalina Tamponada (10:1)
                        </h6>
                        <label class="form-label small" style="font-size: 0.775rem; color: #64748b;">Dimensión
                            aproximada de la muestra:</label>
                        <select id="sampleSizeSelect" class="form-select form-select-sm mb-3"
                            onchange="calcularFormol()">
                            <option value="2">Biopsia pequeña / Punch / Endoscopía (aprox. 2 cm³)</option>
                            <option value="10" selected>Biopsia mediana / Fragmento tisular (aprox. 10 cm³)
                            </option>
                            <option value="40">Pieza quirúrgica / Vesícula / Apéndice (aprox. 40 cm³)</option>
                            <option value="120">Pieza mayor / Resección oncológica (aprox. 120 cm³)</option>
                            <option value="300">Pieza de resección amplia / Mastectomía (aprox. 300 cm³)</option>
                        </select>
                        <div class="p-3 bg-white rounded-3 border text-center">
                            <span class="small d-block" style="color: #64748b;">Volumen mínimo de fijador
                                recomendado:</span>
                            <span id="formolResult" class="fw-bold text-primary fs-5">100 mL de Formalina al
                                10%</span>
                            <small class="d-block mt-1" style="font-size: 0.725rem; color: #94a3b8;">
                                Proporción exacta: 10 partes de formalina por 1 parte de tejido.
                            </small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-start gap-3 p-3 card-custom reveal-on-scroll delay-1">
                            <span class="step-number">1</span>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Formalina Neutra Tamponada al 10%</h6>
                                <p class="text-secondary small mb-0">La proporción obligatoria es de al menos 10
                                    volúmenes de fijador por 1 de muestra para garantizar una correcta difusión tisular.
                                </p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3 p-3 card-custom reveal-on-scroll delay-2">
                            <span class="step-number">2</span>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Rotulación Invariable en el Frasco</h6>
                                <p class="text-secondary small mb-0">Escriba con marcador indeleble sobre el cuerpo del
                                    frasco (nunca solo en la tapa): Nombre completo, RUT del paciente y localización
                                    anatómica exacta.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3 p-3 card-custom reveal-on-scroll delay-3">
                            <span class="step-number">3</span>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Orden Médica con Antecedentes Clínicos</h6>
                                <p class="text-secondary small mb-0">Adjunte la orden con diagnóstico presuntivo, fecha
                                    y hora de extracción, sospechas clínicas e historia de cirugías o radioterapia
                                    previa.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3 p-3 card-custom reveal-on-scroll delay-4">
                            <span class="step-number">4</span>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Cierre Antifugas &amp; Valija Segura</h6>
                                <p class="text-secondary small mb-0">Compruebe el sellado hermético. Para convenios,
                                    transporte exclusivamente en las valijas rígidas provistas por MyM.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ CONVENIOS ═══ -->
    <section id="convenios" class="py-5 bg-light border-bottom">
        <div class="container py-4">
            <div class="card card-custom border-0 p-4 p-md-5 text-white mb-4 reveal-on-scroll"
                style="background: linear-gradient(135deg, var(--brand-navy) 0%, var(--brand-blue) 100%);">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="badge bg-white text-dark fw-bold mb-2">Para Centros Quirúrgicos, Clínicas &amp;
                            Médicos</span>
                        <h3 class="fw-bold mb-2">Red de Convenios para Centros Derivadores</h3>
                        <p style="color: rgba(255,255,255,0.75);" class="small mb-0">
                            Proveemos tarifas institucionales preferenciales, retiro periódico de valijas en pabellón,
                            suministro continuo de insumos y acceso multi-usuario a nuestra Intranet LIS para la
                            descarga de informes oficiales.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="#contacto" class="btn btn-light fw-bold text-dark px-4 py-2 rounded-3">
                            Solicitar Apertura de Convenio
                        </a>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4 reveal-on-scroll delay-1">
                    <div class="card card-custom p-4 h-100 bg-white">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-patch-check-fill text-success fs-3"></i>
                            <h5 class="fw-bold text-dark mb-0">FONASA Nivel 3</h5>
                        </div>
                        <p class="text-secondary small mb-0">Atención bajo Modalidad Libre Elección (MLE) con bono
                            electrónico con huella I-Med directo en nuestras sucursales.</p>
                    </div>
                </div>
                <div class="col-md-4 reveal-on-scroll delay-2">
                    <div class="card card-custom p-4 h-100 bg-white">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-file-earmark-check-fill text-primary fs-3"></i>
                            <h5 class="fw-bold text-dark mb-0">Todas las Isapres</h5>
                        </div>
                        <p class="text-secondary small mb-0">Emisión de boletas electrónicas y formularios timbrados
                            para reembolso en Banmédica, Colmena, Consalud, CruzBlanca, Masvida y Esencial.</p>
                    </div>
                </div>
                <div class="col-md-4 reveal-on-scroll delay-3">
                    <div class="card card-custom p-4 h-100 bg-white">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-truck text-info fs-3"></i>
                            <h5 class="fw-bold text-dark mb-0">Logística de Valijas</h5>
                        </div>
                        <p class="text-secondary small mb-0">Servicio de retiro y reposición de frascos con formalina
                            tamponada en clínicas de Curicó, Talca, Molina, San Fernando y Rengo.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ CONTACTO ═══ -->
    <section id="contacto" class="py-5 bg-white">
        <div class="container py-4">
            <div class="row g-5">
                <div class="col-lg-5 reveal-on-scroll">
                    <span class="section-tag">Canales Institucionales</span>
                    <h2 class="section-heading mt-1 mb-3">Contacto Directo</h2>
                    <p class="text-secondary small mb-4">
                        Comuníquese con nosotros para cotizaciones de biopsias, aperturas de convenio institucional o
                        coordinación de retiro de valijas en pabellón.
                    </p>
                    <div class="d-flex flex-column gap-3 small text-secondary">
                        <div class="d-flex align-items-start gap-3">
                            <i class="bi bi-geo-alt-fill text-primary fs-5"></i>
                            <div>
                                <strong class="text-dark d-block">Casa Matriz Curicó:</strong>
                                <span>Manuel Rodríguez #565, Box 8, Curicó, Región del Maule</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <i class="bi bi-whatsapp text-success fs-5"></i>
                            <div>
                                <strong class="text-dark d-block">Teléfono / WhatsApp de Atención:</strong>
                                <a href="https://wa.me/56934488994" target="_blank"
                                    class="text-decoration-none fw-semibold text-primary">+56 9 3448 8994</a>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <i class="bi bi-envelope-fill text-primary fs-5"></i>
                            <div>
                                <strong class="text-dark d-block">Correo General:</strong>
                                <a href="mailto:contacto@mymserviciosmedicos.cl"
                                    class="text-decoration-none text-secondary">contacto@mymserviciosmedicos.cl</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 reveal-on-scroll delay-2">
                    <div class="card card-custom p-4 p-md-4 bg-white border">
                        <h6 class="fw-bold text-dark mb-3">Formulario de Requerimientos Clínicos</h6>
                        <form action="#" method="POST"
                            onsubmit="event.preventDefault(); alert('Solicitud recibida. Nuestro equipo se comunicará a la brevedad.');">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold" style="color: #64748b;">Nombre o Centro
                                        Médico</label>
                                    <input type="text" class="form-control form-control-sm" required
                                        placeholder="Ej: Clínica / Dr. Juan Pérez">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold" style="color: #64748b;">Teléfono o
                                        WhatsApp</label>
                                    <input type="tel" class="form-control form-control-sm" required
                                        placeholder="+56 9 ...">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold" style="color: #64748b;">Correo
                                        Electrónico</label>
                                    <input type="email" class="form-control form-control-sm" required
                                        placeholder="contacto@institucion.cl">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold" style="color: #64748b;">Motivo del
                                        Contacto</label>
                                    <select class="form-select form-select-sm">
                                        <option value="convenio">Apertura de Convenio Institucional / Tarifario
                                        </option>
                                        <option value="retiro">Solicitud de Retiro de Valija / Muestras</option>
                                        <option value="consulta">Consulta de Estado de Muestra en Trámite</option>
                                        <option value="insumos">Solicitud de Frascos con Formalina Tamponada</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold" style="color: #64748b;">Mensaje o
                                        Detalle</label>
                                    <textarea class="form-control form-control-sm" rows="3"
                                        placeholder="Indique la cantidad de muestras estimadas, comuna o detalle de su requerimiento..."></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-sm fw-bold px-4 py-2 w-100"
                                        style="background-color: var(--brand-blue); border-color: var(--brand-blue);">
                                        Enviar Requerimiento
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ FOOTER ESTILO MYM ESPACIOSO Y SIN COLISIONES ═══ -->
    <footer class="site-footer-v2">
        <div class="footer-main">
            <div class="container">
                <!-- Fila 1: Identidad Institucional + Acceso -->
                <div
                    class="row align-items-center justify-content-between pb-4 mb-4 border-bottom border-white border-opacity-10 g-3">
                    <div class="col-md-6 d-flex align-items-center gap-3">
                        <div class="footer-logo">
                            <img src="{{ asset('img/logo-mmblanco.svg') }}" alt="M&M Servicios Médicos">
                        </div>
                        <div class="border-start border-white border-opacity-25 ps-3">
                            <span class="d-block text-white fw-bold small text-uppercase"
                                style="letter-spacing: 0.5px;">M&M Servicios Médicos</span>
                            <span class="text-white-50 small" style="font-size: 0.75rem;">Laboratorio de Anatomía
                                Patológica &amp; Citodiagnóstico</span>
                        </div>
                    </div>
                    <div class="col-md-6 text-md-end">
                        @auth
                            <a href="{{ Route::has('examenes.index') ? route('examenes.index') : url('/dashboard') }}"
                                class="btn-intranet-footer">
                                <i class="bi bi-speedometer2"></i> Ir al Sistema
                            </a>
                        @else
                            <a href="{{ Route::has('login') ? route('login') : url('/login') }}"
                                class="btn-intranet-footer">
                                <i class="bi bi-lock-fill"></i> Acceso Clientes &amp; Patólogos
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Fila 2: Las 4 Sucursales (25% cada una, sin desbordes) -->
                <div class="row g-4">
                    <!-- Casa Matriz -->
                    <div class="col-lg-3 col-sm-6">
                        <div class="p-3 rounded-3"
                            style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); height: 100%;">
                            <h6 class="footer-col-title text-white mb-2"><i
                                    class="bi bi-geo-alt-fill text-info me-1"></i> Casa Matriz</h6>
                            <p class="footer-col-text">
                                Manuel Rodríguez 565, Box 8<br>
                                Curicó, Región del Maule
                            </p>
                            <hr class="my-2 border-white border-opacity-10">
                            <p class="footer-col-text" style="word-break: break-all;">
                                <i class="bi bi-envelope text-info me-1"></i> <a
                                    href="mailto:casamatriz@mymserviciosmedicos.cl">casamatriz@mymserviciosmedicos.cl</a><br>
                                <i class="bi bi-telephone text-info me-1"></i> <a href="tel:+56934488994">+56 9 3448
                                    8994</a>
                            </p>
                        </div>
                    </div>

                    <!-- Sucursal Curicó -->
                    <div class="col-lg-3 col-sm-6">
                        <div class="p-3 rounded-3"
                            style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); height: 100%;">
                            <h6 class="footer-col-title text-white mb-2"><i
                                    class="bi bi-geo-alt-fill text-info me-1"></i> Sucursal Curicó</h6>
                            <p class="footer-col-text">
                                Villota 160, Oficina 301<br>
                                Curicó
                            </p>
                            <hr class="my-2 border-white border-opacity-10">
                            <p class="footer-col-text" style="word-break: break-all;">
                                <i class="bi bi-envelope text-info me-1"></i> <a
                                    href="mailto:sanmartin@mymserviciosmedicos.cl">sanmartin@mymserviciosmedicos.cl</a><br>
                                <i class="bi bi-telephone text-info me-1"></i> <a href="tel:+56934488994">+56 9 3448
                                    8994</a>
                            </p>
                        </div>
                    </div>

                    <!-- Sucursal Talca -->
                    <div class="col-lg-3 col-sm-6">
                        <div class="p-3 rounded-3"
                            style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); height: 100%;">
                            <h6 class="footer-col-title text-white mb-2"><i
                                    class="bi bi-geo-alt-fill text-info me-1"></i> Sucursal Talca</h6>
                            <p class="footer-col-text">
                                Calle 1 Norte #1209<br>
                                Talca
                            </p>
                            <hr class="my-2 border-white border-opacity-10">
                            <p class="footer-col-text" style="word-break: break-all;">
                                <i class="bi bi-envelope text-info me-1"></i> <a
                                    href="mailto:talca@mymserviciosmedicos.cl">talca@mymserviciosmedicos.cl</a><br>
                                <i class="bi bi-telephone text-info me-1"></i> <a href="tel:+56934488994">+56 9 3448
                                    8994</a>
                            </p>
                        </div>
                    </div>

                    <!-- Sucursal Rengo -->
                    <div class="col-lg-3 col-sm-6">
                        <div class="p-3 rounded-3"
                            style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); height: 100%;">
                            <h6 class="footer-col-title text-white mb-2"><i
                                    class="bi bi-geo-alt-fill text-info me-1"></i> Sucursal Rengo</h6>
                            <p class="footer-col-text">
                                Alonso de Ercilla #305<br>
                                Rengo, Región de O'Higgins
                            </p>
                            <hr class="my-2 border-white border-opacity-10">
                            <p class="footer-col-text" style="word-break: break-all;">
                                <i class="bi bi-envelope text-info me-1"></i> <a
                                    href="mailto:rengo@mymserviciosmedicos.cl">rengo@mymserviciosmedicos.cl</a><br>
                                <i class="bi bi-telephone text-info me-1"></i> <a href="tel:+56934488994">+56 9 3448
                                    8994</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <hr class="footer-divider">

        <div class="footer-bottom">
            <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    &copy; {{ date('Y') }} M&M Servicios Médicos. Todos los derechos reservados. •
                    Acreditados ante la Superintendencia de Salud • Resolución Sanitaria al Día
                </div>
                <div>
                    Anatomía Patológica &amp; Citodiagnóstico
                </div>
            </div>
        </div>
    </footer>

    <!-- ═══ WHATSAPP FLOTANTE ═══ -->
    <a href="https://wa.me/56934488994?text=Hola,%20quisiera%20hacer%20una%20consulta%20a%20M+M%20Servicios%20Médicos"
        class="btn-whatsapp-float" target="_blank" title="Contáctanos por WhatsApp"
        aria-label="Contacto por WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>

    <!-- ═══ SCRIPTS ═══ -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // 1. Selector de pestañas de sucursales
        function mostrarSucursal(id, btn) {
            document.querySelectorAll('.branch-btn').forEach(function(b) {
                b.classList.remove('active');
            });
            btn.classList.add('active');
            document.querySelectorAll('.branch-content').forEach(function(c) {
                c.classList.add('d-none');
            });
            var target = document.getElementById('suc-' + id);
            if (target) target.classList.remove('d-none');
        }

        // 2. Calculadora de Formol
        function calcularFormol() {
            var select = document.getElementById('sampleSizeSelect');
            var volumenTejido = parseInt(select.value, 10);
            var volumenFormol = volumenTejido * 10;
            document.getElementById('formolResult').textContent = volumenFormol + ' mL de Formalina al 10%';
        }

        // 3. Barra de progreso de lectura en el tope
        window.addEventListener('scroll', function() {
            var scrollTop = window.scrollY || document.documentElement.scrollTop;
            var docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            var scrollPercent = (scrollTop / docHeight) * 100;
            var bar = document.getElementById('scroll-progress-bar');
            if (bar && docHeight > 0) {
                bar.style.width = scrollPercent + '%';
            }
        });

        // 4. Efecto de desplazamiento y aparición suave (IntersectionObserver)
        document.addEventListener('DOMContentLoaded', function() {
            var observerOptions = {
                root: null,
                rootMargin: '0px 0px -40px 0px',
                threshold: 0.12
            };

            var observer = new IntersectionObserver(function(entries, obs) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.reveal-on-scroll').forEach(function(el) {
                observer.observe(el);
            });
        });
    </script>
</body>

</html>
