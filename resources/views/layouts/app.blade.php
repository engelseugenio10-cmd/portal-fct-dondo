<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Repositório Académico - FCT Dondo') }}</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --fct-gray-bg: #e2e8f0;
            --fct-header-navy: #0b2c59;
            --fct-footer-navy: #0b2c59;
            --fct-card: #ffffff;
            --fct-border: #cbd5e1;
            --fct-blue: #0077b6;
            --fct-blue-dark: #023e8a;
            --fct-yellow: #ffc107;
            --fct-yellow-hover: #e0a800;
            --fct-text: #1e293b;
            --fct-muted: #64748b;
        }

        body {
            background-color: var(--fct-gray-bg);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--fct-text);
        }

        .navbar-institucional {
            background-color: var(--fct-header-navy);
            border-bottom: 3px solid var(--fct-yellow);
        }

        .brand-title {
            color: #ffffff;
            font-weight: 700;
            line-height: 1.1;
            font-size: 1.1rem;
        }

        .brand-subtitle {
            color: #cbd5e1;
            font-size: 0.78rem;
            line-height: 1.1;
        }

        .navbar-institucional .nav-link {
            color: #f1f5f9;
            font-weight: 600;
            padding: 0.5rem 0.85rem;
            border-radius: 6px;
        }

        .navbar-institucional .nav-link:hover,
        .navbar-institucional .nav-link.active {
            color: var(--fct-yellow);
            background-color: rgba(255, 255, 255, 0.08);
        }

        .navbar-institucional .navbar-toggler-icon {
            filter: invert(1);
        }

        .btn-fct-yellow {
            background-color: var(--fct-yellow);
            border-color: var(--fct-yellow);
            color: #111827;
            font-weight: 700;
        }

        .btn-fct-yellow:hover {
            background-color: var(--fct-yellow-hover);
            border-color: var(--fct-yellow-hover);
            color: #111827;
        }

        .btn-fct-blue {
            background-color: var(--fct-blue);
            border-color: var(--fct-blue);
            color: #ffffff;
            font-weight: 600;
        }

        .btn-fct-blue:hover {
            background-color: var(--fct-blue-dark);
            border-color: var(--fct-blue-dark);
            color: #ffffff;
        }

        .card,
        .list-group-item {
            background-color: var(--fct-card);
            color: var(--fct-text);
            border-color: var(--fct-border);
        }

        .table {
            --bs-table-bg: var(--fct-card);
            --bs-table-color: var(--fct-text);
            --bs-table-border-color: var(--fct-border);
            --bs-table-hover-bg: #f1f5f9;
            --bs-table-hover-color: #0f172a;
        }

        .form-control,
        .form-select {
            background-color: #ffffff;
            color: var(--fct-text);
            border-color: #cbd5e1;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #ffffff;
            color: #0f172a;
            border-color: var(--fct-blue);
            box-shadow: 0 0 0 0.2rem rgba(0, 119, 182, 0.16);
        }

        .dropdown-menu {
            background-color: var(--fct-card);
            border: 1px solid var(--fct-border);
        }

        .dropdown-item {
            color: var(--fct-text);
        }

        .dropdown-item:hover {
            background-color: #f1f5f9;
            color: var(--fct-blue-dark);
        }

        .cookie-banner {
            position: fixed;
            bottom: 16px;
            left: 16px;
            right: 16px;
            z-index: 1080;
            max-width: 540px;
            margin-left: auto;
            background-color: var(--fct-card);
            color: var(--fct-text);
            border: 1px solid var(--fct-border);
            border-top: 4px solid var(--fct-yellow);
        }

        .footer-azul-escuro {
            background-color: var(--fct-footer-navy);
            color: #f8fafc;
            border-top: 3px solid var(--fct-yellow);
        }
    </style>

    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- NAVBAR INSTITUCIONAL AZUL -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-institucional shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center py-1" href="{{ Route::has('home') ? route('home') : url('/') }}">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle me-2" style="width: 42px; height: 42px; background-color: rgba(255, 193, 7, 0.14); border: 2px solid var(--fct-yellow); color: var(--fct-yellow);">
                    <i class="bi bi-mortarboard-fill fs-5"></i>
                </span>
                <span>
                    <span class="d-block brand-title">FCT Dondo</span>
                    <span class="d-block brand-subtitle">Repositório Científico</span>
                </span>
            </a>

            <button class="navbar-toggler border-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Navegação">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('revistas.*') ? 'active' : '' }}" href="{{ route('revistas.index') }}">
                            <i class="bi bi-search me-1 text-warning"></i> Explorar Trabalhos
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center flex-wrap gap-2">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-light fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Entrar
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-fct-yellow shadow-sm">
                                <i class="bi bi-person-plus me-1"></i> Registar
                            </a>
                        @endif
                    @endguest

                    @auth
                        @if(Route::has('revistas.create'))
                            <a href="{{ route('revistas.create') }}" class="btn btn-fct-yellow shadow-sm">
                                <i class="bi bi-plus-circle-fill me-1"></i> Submeter Trabalho
                            </a>
                        @endif

                        <!-- DROPDOWN DE PERFIL -->
                        <div class="dropdown">
                            <button class="btn btn-fct-blue dropdown-toggle shadow-sm" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow mt-2" aria-labelledby="userDropdown">
                                @php
                                    $user = auth()->user();
                                    $isAdmin = $user && (($user->role ?? null) === 'admin' || ($user->is_admin ?? false));
                                    $isProfessor = $user && (($user->role ?? null) === 'professor');
                                @endphp

                                @if($isAdmin)
                                    @if(Route::has('admin.dashboard'))
                                        <li>
                                            <a class="dropdown-item py-2" href="{{ route('admin.dashboard') }}">
                                                <i class="bi bi-speedometer2 text-danger me-2"></i> Painel do Admin
                                            </a>
                                        </li>
                                    @endif
                                @elseif($isProfessor)
                                    @if(Route::has('professor.dashboard'))
                                        <li>
                                            <a class="dropdown-item py-2" href="{{ route('professor.dashboard') }}">
                                                <i class="bi bi-award-fill text-warning me-2"></i> Área do Professor
                                            </a>
                                        </li>
                                    @endif
                                @else
                                    @if(Route::has('estudante.dashboard'))
                                        <li>
                                            <a class="dropdown-item py-2" href="{{ route('estudante.dashboard') }}">
                                                <i class="bi bi-person-workspace text-primary me-2"></i> Área do Estudante
                                            </a>
                                        </li>
                                    @endif
                                @endif

                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                    <a class="dropdown-item py-2 text-danger fw-bold" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right me-2"></i> Sair da Conta
                                    </a>
                                </li>
                            </ul>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="py-4 flex-grow-1">
        @yield('content')
    </main>

    <!-- RODAPÉ AZUL ESCURO -->
    <footer class="footer-azul-escuro py-3 mt-auto">
        <div class="container text-center">
            <small class="d-block">&copy; {{ date('Y') }} Repositório Académico da FCT Dondo. Todos os direitos reservados.</small>
            <small class="text-light opacity-75">Desenvolvido por Engels Eugenio Mateus e Charles Luis</small>
        </div>
    </footer>

    <!-- AVISO DE COOKIES -->
    <div id="cookieBanner" class="cookie-banner card shadow-lg p-3 d-none" role="dialog" aria-label="Aviso de cookies">
        <div class="fw-bold text-dark mb-1">
            <i class="bi bi-cookie text-warning me-1"></i> Utilizamos cookies
        </div>
        <p class="text-muted small mb-3 lh-sm">
            Utilizamos armazenamento necessário para o funcionamento da plataforma e preferências de navegação.
        </p>
        <div class="d-flex gap-2 justify-content-end">
            <button type="button" id="btnCookiePreferencias" class="btn btn-sm btn-outline-secondary fw-semibold">
                Preferências
            </button>
            <button type="button" id="btnAceitarCookies" class="btn btn-sm btn-fct-yellow px-3">
                Aceitar todos
            </button>
        </div>
    </div>

    <!-- Bootstrap 5 JavaScript Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const cookieKey = 'fct_dondo_cookies_aceites';
            const banner = document.getElementById('cookieBanner');
            const btnAceitar = document.getElementById('btnAceitarCookies');
            const btnPref = document.getElementById('btnCookiePreferencias');

            if (banner && !localStorage.getItem(cookieKey)) {
                banner.classList.remove('d-none');
            }

            if (btnAceitar) {
                btnAceitar.addEventListener('click', function () {
                    localStorage.setItem(cookieKey, 'todos');
                    banner.classList.add('d-none');
                });
            }

            if (btnPref) {
                btnPref.addEventListener('click', function () {
                    localStorage.setItem(cookieKey, 'essenciais');
                    banner.classList.add('d-none');
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>