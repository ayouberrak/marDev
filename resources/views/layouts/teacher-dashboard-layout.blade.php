<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MarDev') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --sidebar-width: 280px;
        }

        body {
            font-family: 'Figtree', sans-serif;
        }

        /* Logo style */
        .logo {
            font-size: 24px;
            padding: 20px;
            color: white;
        }

        .logo span {
            color: #ff4081;
        }

        /* Sidebar styles */
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            width: var(--sidebar-width);
            padding: 0;
            background: linear-gradient(180deg, #6366f1 0%, #8b5cf6 100%);
            z-index: 100;
            transition: all 0.3s;
        }

        .sidebar-sticky {
            height: 100vh;
            padding-top: 1rem;
            overflow-x: hidden;
            overflow-y: auto;
        }

        .sidebar .nav-link {
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.95rem;
            border-radius: 8px;
            margin: 4px 12px;
            transition: all 0.3s;
        }

        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .sidebar .nav-link i {
            margin-right: 10px;
            font-size: 1.1rem;
        }

        /* Divider */
        .sidebar-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.1);
            margin: 1rem;
        }

        /* Main content wrapper */
        .content-wrapper {
            margin-left: var(--sidebar-width);
            transition: all 0.3s;
        }

        /* Subtitle style */
        .sidebar-subtitle {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.8rem;
            padding: 0 20px;
            margin-top: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .content-wrapper {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <nav class="sidebar">
        <div class="logo">
            Mar<span>Dev</span>
        </div>
        <div class="sidebar-subtitle">Administration</div>
        <div class="sidebar-sticky">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}" href="{{ route('teacher.dashboard') }}">
                        <i class="bi bi-house-door"></i>
                        Tableau de bord
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('teacher.grades.*') ? 'active' : '' }}" href="{{ route('teacher.grades.create') }}">
                        <i class="bi bi-journal-text"></i>
                        Saisir des notes
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('teacher.absences.*') ? 'active' : '' }}" href="{{ route('teacher.absences.create') }}">
                        <i class="bi bi-person-x"></i>
                        Marquer des absences
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('teacher.tests.*') ? 'active' : '' }}" href="{{ route('teacher.tests.create') }}">
                        <i class="bi bi-file-earmark-text"></i>
                        Planifier un test
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('teacher.messages.*') ? 'active' : '' }}" href="{{ route('teacher.messages.index') }}">
                        <i class="bi bi-chat-dots"></i>
                        Messages
                    </a>
                </li>
                <div class="sidebar-divider"></div>
                <li class="nav-item mt-2">
                    <form method="POST" action="{{ route('teacher.logout') }}">
                        @csrf
                        <a class="nav-link" href="{{ route('teacher.logout') }}" 
                           onclick="event.preventDefault(); this.closest('form').submit();">
                            <i class="bi bi-box-arrow-right"></i>
                            Déconnexion
                        </a>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    <div class="content-wrapper">
        <main class="p-4">
            @yield('content')
        </main>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>