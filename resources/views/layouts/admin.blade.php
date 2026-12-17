<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tourliz CMS') - Admin Panel</title>

    <!-- PWA Settings -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#2563eb">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Tourliz">
    <meta name="format-detection" content="telephone=no">
    <link rel="apple-touch-icon" href="/img/apple-touch-icon.png">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary: #5a52e5;
            /* Purple-indigo from image */
            --primary-hover: #4e46c7;
            --primary-light: #efeffd;
            --sidebar-width: 280px;
            --bg-body: #f4f6fa;
            /* Very light gray/blue background */
            --bg-surface: #ffffff;
            /* White card background */
            --text-main: #0f172a;
            --text-muted: #94a3b8;
            --text-muted-darker: #64748b;
            --app-radius: 2.5rem;
            /* Large tablet-like radius */
            --transition-speed: 0.3s;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            padding: 1.5rem;
            min-height: 100vh;
            color: var(--text-main);
        }

        /* The floating App container matching the image */
        .app-wrapper {
            display: flex;
            background: var(--bg-surface);
            border-radius: var(--app-radius);
            min-height: calc(100vh - 3rem);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.03);
            overflow: hidden;
            position: relative;
        }

        /* --- Sidebar Styling --- */
        .sidebar {
            width: var(--sidebar-width);
            background: transparent;
            padding: 2.5rem 1.5rem;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(0, 0, 0, 0.04);
            height: calc(100vh - 3rem);
            overflow-y: auto;
            overflow-x: hidden;
            flex-shrink: 0;
            z-index: 10;
        }

        /* Hide scrollbar for sidebar */
        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background-color: rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        /* Logo Area */
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 2.5rem;
            padding: 0 10px;
            text-decoration: none !important;
        }

        .logo-icon {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, var(--primary), #8b5cf6);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.1rem;
            transform: rotate(-5deg);
            box-shadow: 0 4px 10px rgba(90, 82, 229, 0.3);
        }

        .logo-text {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.5px;
        }

        .logo-text span {
            color: var(--primary);
        }

        .sidebar-section-title {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--text-muted);
            font-weight: 700;
            margin: 1.5rem 0 0.5rem 1.2rem;
        }

        /* Menu Links */
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
            flex: 1;
        }

        .sidebar-menu li {
            margin: 4px 0;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 18px;
            color: var(--text-muted-darker);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            border-radius: 16px;
            transition: all var(--transition-speed) ease;
            position: relative;
        }

        .sidebar-menu a i.main-icon {
            font-size: 1.1rem;
            margin-right: 16px;
            color: var(--text-muted);
            transition: all var(--transition-speed) ease;
        }

        .sidebar-menu a:hover {
            color: var(--primary);
            background-color: var(--primary-light);
        }

        .sidebar-menu a:hover i.main-icon {
            color: var(--primary);
        }

        /* Active State (Purple Pill) */
        .sidebar-menu a.active {
            background-color: var(--primary);
            color: white;
            box-shadow: 0 8px 20px rgba(90, 82, 229, 0.25);
        }

        .sidebar-menu a.active i.main-icon {
            color: white;
        }

        /* Arrow / Chevron for Active State */
        .nav-arrow {
            margin-left: auto;
            font-size: 0.8rem;
            opacity: 0;
            transform: translateX(-10px);
            transition: all var(--transition-speed) ease;
        }

        .sidebar-menu a.active .nav-arrow {
            opacity: 1;
            transform: translateX(0);
        }

        /* Badges */
        .nav-badge {
            margin-left: auto;
            background: #ff5e3a;
            /* Orange badge from picture */
            color: white;
            font-size: 0.7rem;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: 800;
            box-shadow: 0 4px 8px rgba(255, 94, 58, 0.3);
        }

        .sidebar-menu a.active .nav-badge {
            background: white;
            color: var(--primary);
        }

        /* Dropdown Styling */
        .sidebar-menu .collapse-inner {
            background: transparent !important;
            padding: 5px 0 5px 15px;
            margin-left: 8px;
            border-left: 2px solid var(--primary-light);
        }

        .sidebar-menu .collapse-inner a.dropdown-item {
            padding: 10px 16px;
            font-size: 0.9rem;
            color: var(--text-muted-darker);
            border-radius: 12px;
            margin: 2px 0;
        }

        .sidebar-menu .collapse-inner a.dropdown-item:hover,
        .sidebar-menu .collapse-inner a.dropdown-item.fw-bold {
            background-color: var(--primary-light);
            color: var(--primary);
            font-weight: 700;
        }

        /* Logout Button Area */
        .logout-wrapper {
            margin-top: auto;
            padding-top: 2rem;
        }

        .btn-logout {
            width: 100%;
            display: flex;
            align-items: center;
            padding: 12px 18px;
            border: none;
            background: transparent;
            color: var(--text-muted-darker);
            font-weight: 600;
            font-size: 0.95rem;
            border-radius: 16px;
            transition: all var(--transition-speed) ease;
        }

        .btn-logout:hover {
            background-color: #fee2e2;
            color: #ef4444;
        }

        .btn-logout i {
            font-size: 1.1rem;
            margin-right: 16px;
        }

        /* --- Main Content Area --- */
        .main-content {
            flex: 1;
            padding: 2.5rem 3rem;
            overflow-y: auto;
            position: relative;
            background: transparent;
        }

        .main-content::-webkit-scrollbar {
            width: 6px;
        }

        .main-content::-webkit-scrollbar-thumb {
            background-color: rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        /* Restyle existing layout elements to blend into the new clean design */
        .page-header {
            background: transparent !important;
            padding: 0 0 2rem 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            border-bottom: 0 !important;
        }

        .page-header h1,
        .page-header h2 {
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.5px;
        }

        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.04);
            margin-bottom: 1.5rem;
            transition: transform var(--transition-speed), box-shadow var(--transition-speed);
        }

        .card:hover {
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.06);
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(0, 0, 0, 0.03);
            padding: 1.25rem 1.5rem;
            font-weight: 700;
        }

        /* Buttons matching the "Upgrade Now" pill style */
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            border-radius: 12px;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            box-shadow: 0 6px 15px rgba(90, 82, 229, 0.25);
            transition: all var(--transition-speed);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(90, 82, 229, 0.35);
        }

        .table-responsive {
            background: transparent;
            border-radius: 0;
            overflow: visible;
        }

        .table {
            color: var(--text-muted-darker);
        }

        .table thead th {
            background: transparent;
            border-bottom: 2px solid rgba(0, 0, 0, 0.04);
            color: var(--text-muted);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            padding: 1rem;
        }

        .table td {
            vertical-align: middle;
            border-bottom: 1px solid rgba(0, 0, 0, 0.02);
            padding: 1rem;
        }

        /* Search Top Bar mockup */
        .top-search-bar {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            margin-bottom: 2rem;
            gap: 20px;
        }

        .search-wrapper {
            position: relative;
            width: 250px;
        }

        .search-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        .search-wrapper input {
            width: 100%;
            padding: 10px 15px 10px 40px;
            border-radius: 20px;
            border: 1px solid transparent;
            background: var(--bg-body);
            font-family: inherit;
            font-size: 0.9rem;
            transition: all var(--transition-speed);
        }

        .search-wrapper input:focus {
            outline: none;
            background: white;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 4px var(--primary-light);
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            background: linear-gradient(135deg, #1e293b, var(--primary));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .notification-bell {
            position: relative;
            width: 40px;
            height: 40px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #fff;
            color: var(--text-main);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .notification-bell:hover { background: var(--primary-light); color: var(--primary); }
        .notification-badge {
            display: none;
            position: absolute;
            top: -5px;
            right: -5px;
            min-width: 18px;
            height: 18px;
            padding: 0 4px;
            border: 2px solid #fff;
            border-radius: 9px;
            background: #dc3545;
            color: #fff;
            font-size: .65rem;
            font-weight: 800;
            line-height: 14px;
        }
        .notification-badge.has-unread { display: block; }
        .notification-menu { width: min(360px, calc(100vw - 2rem)); padding: 0; overflow: hidden; }
        .notification-menu-header { padding: .8rem 1rem; border-bottom: 1px solid #e9ecef; }
        .notification-items { max-height: 330px; overflow-y: auto; }
        .notification-item { display: block; padding: .8rem 1rem; border-bottom: 1px solid #f1f5f9; text-decoration: none; color: inherit; }
        .notification-item:hover { background: #f8fafc; color: inherit; }
        .notification-item-title { font-size: .82rem; font-weight: 800; }
        .notification-item-message { margin-top: .15rem; font-size: .77rem; color: #64748b; white-space: normal; }
        .notification-item-time { margin-top: .3rem; font-size: .68rem; color: #94a3b8; }
        .notification-empty { padding: 1.35rem 1rem; color: #94a3b8; font-size: .8rem; text-align: center; }

        /* Mobile Responsive Styles */
        .mobile-header {
            display: none;
            background: var(--bg-surface);
            padding: 15px 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            border-radius: 20px;
            margin-bottom: 15px;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(4px);
            z-index: 990;
        }

        @media (max-width: 991.98px) {
            body {
                padding: 0;
                /* Remove body padding so it's edge-to-edge */
            }

            .app-wrapper {
                flex-direction: column;
                min-height: 100vh;
                border-radius: 0;
                /* No outside border radius on mobile */
            }

            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                background: var(--bg-surface);
                transform: translateX(-100%);
                transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                box-shadow: 5px 0 25px rgba(0, 0, 0, 0.1);
                border-radius: 0 24px 24px 0;
                z-index: 1000;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                padding: 0.75rem;
                /* Very tight padding for mobile */
            }

            .mobile-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                border-radius: 0;
                /* Edge to edge header */
                margin-bottom: 0;
                padding: 10px 15px;
            }

            .sidebar-overlay.show {
                display: block;
            }

            .top-search-bar {
                display: none;
                /* Hide top bar on mobile to save space */
            }

            .card {
                border-radius: 12px;
                /* Smaller radii for phone screen */
                margin-bottom: 1rem;
            }

            .card-header,
            .card-body {
                padding: 1rem;
                /* Compact card padding */
            }

            .page-header {
                padding: 0.5rem 0 1rem 0 !important;
            }

            .table th,
            .table td {
                padding: 0.5rem;
                /* Compact table */
                font-size: 0.85rem;
            }

            .btn {
                padding: 0.4rem 0.8rem;
                font-size: 0.9rem;
            }
        }
    </style>

    <style>
        /* ============================================================
           Tourliz Admin — Travel Joy-inspired compact design system
           Light SaaS aesthetic: blue accent, dense spacing, responsive
           ============================================================ */
        :root {
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --primary-light: #eaf1fe;
            --primary-soft: #f0f5ff;
            --sidebar-width: 236px;
            --sidebar-collapsed: 72px;
            --bg-body: #f5f6f8;
            --bg-surface: #ffffff;
            --text-main: #111827;
            --text-muted: #6b7280;
            --text-muted-darker: #4b5563;
            --border: #e5e7eb;
            --border-light: #eef0f3;
            --app-radius: 0;
            --radius-card: 12px;
            --radius-btn: 8px;
            --shadow-sm: 0 1px 2px rgba(16,24,40,.05);
            --shadow-md: 0 4px 14px rgba(16,24,40,.07);
        }

        * { scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent; }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            font-size: 14px;
            background: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
        }

        .app-wrapper {
            display: flex;
            min-height: 100vh;
            background: var(--bg-body);
            border-radius: var(--app-radius);
            box-shadow: none;
        }

        /* ---------- Sidebar ---------- */
        .sidebar {
            width: var(--sidebar-width);
            position: sticky;
            top: 0;
            height: 100vh;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            background: var(--bg-surface);
            border-right: 1px solid var(--border-light);
            padding: 1rem .8rem;
            overflow-y: auto;
            overflow-x: hidden;
            transition: width .2s ease, transform .2s ease;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 44px;
            margin-bottom: .9rem;
            padding: 0 .65rem;
            text-decoration: none !important;
        }
        .sidebar-brand img { max-width: 150px; object-fit: contain; }
        .logo-icon {
            width: 34px;
            height: 34px;
            background: linear-gradient(135deg, #2563eb, #60a5fa);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.05rem;
            box-shadow: 0 4px 10px rgba(37,99,235,.28);
        }
        .logo-text { font-size: 1.25rem; font-weight: 800; color: var(--text-main); letter-spacing: -.5px; }
        .logo-text span { color: var(--primary); }

        .sidebar-section-title {
            margin: .9rem 0 .3rem .75rem;
            font-size: .6rem;
            text-transform: uppercase;
            letter-spacing: 1.1px;
            color: var(--text-muted);
            font-weight: 700;
            white-space: nowrap;
        }

        .sidebar-menu { list-style: none; padding: 0; margin: 0; flex: 1; }
        .sidebar-menu li { margin: 2px 0; }
        .sidebar-menu a {
            display: flex;
            align-items: center;
            min-height: 38px;
            padding: .5rem .7rem;
            border-radius: 9px;
            color: var(--text-muted-darker);
            text-decoration: none;
            font-weight: 600;
            font-size: .82rem;
            transition: all .15s ease;
            white-space: nowrap;
        }
        .sidebar-menu a i.main-icon { width: 20px; margin-right: .6rem; font-size: 1rem; text-align: center; color: var(--text-muted); transition: color .15s ease; }
        .sidebar-menu a:hover { color: var(--primary); background: var(--primary-soft); }
        .sidebar-menu a:hover i.main-icon { color: var(--primary); }
        .sidebar-menu a.active {
            background: var(--primary-light);
            color: var(--primary);
            font-weight: 700;
            box-shadow: inset 3px 0 0 var(--primary);
        }
        .sidebar-menu a.active i.main-icon { color: var(--primary); }

        .nav-arrow { margin-left: auto; font-size: .72rem; opacity: 0; transform: translateX(-8px); transition: all .15s ease; }
        .sidebar-menu a.active .nav-arrow { opacity: 1; transform: translateX(0); }

        .nav-badge {
            margin-left: auto;
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            background: #ef4444;
            color: #fff;
            font-size: .62rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
        }
        .sidebar-menu a.active .nav-badge { background: var(--primary); color: #fff; }

        .logout-wrapper { margin-top: auto; padding-top: .75rem; }
        .btn-logout {
            display: flex;
            align-items: center;
            width: 100%;
            min-height: 38px;
            padding: .5rem .7rem;
            border: none;
            background: transparent;
            color: var(--text-muted-darker);
            font-weight: 600;
            font-size: .82rem;
            border-radius: 9px;
            cursor: pointer;
            transition: all .15s ease;
        }
        .btn-logout i { width: 20px; margin-right: .6rem; font-size: 1rem; }
        .btn-logout:hover { background: #fee2e2; color: #dc2626; }

        /* Collapsed sidebar */
        body.sidebar-collapsed .sidebar { width: var(--sidebar-collapsed); }
        body.sidebar-collapsed .sidebar-brand { justify-content: center; padding: 0; overflow: hidden; }
        body.sidebar-collapsed .sidebar-brand img { width: 34px; height: 34px !important; object-fit: cover; object-position: left; }
        body.sidebar-collapsed .logo-text,
        body.sidebar-collapsed .sidebar-section-title,
        body.sidebar-collapsed .sidebar-menu a span,
        body.sidebar-collapsed .sidebar-menu .nav-arrow,
        body.sidebar-collapsed .btn-logout span { display: none; }
        body.sidebar-collapsed .sidebar-menu a,
        body.sidebar-collapsed .btn-logout { justify-content: center; padding-inline: .4rem; }
        body.sidebar-collapsed .sidebar-menu a i.main-icon,
        body.sidebar-collapsed .btn-logout i { margin: 0; }
        body.sidebar-collapsed .nav-badge { position: absolute; top: 1px; right: 1px; }

        /* ---------- Main content ---------- */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 0 1.4rem 1.4rem;
            background: var(--bg-body);
        }

        .top-search-bar {
            position: sticky;
            top: 0;
            z-index: 90;
            min-height: 58px;
            display: flex;
            align-items: center;
            gap: .9rem;
            margin: 0 -1.4rem 1.1rem;
            padding: .55rem 1.4rem;
            background: rgba(245,246,248,.9);
            border-bottom: 1px solid var(--border-light);
            backdrop-filter: blur(10px);
        }
        .sidebar-collapse-btn {
            width: 34px;
            height: 34px;
            padding: 0;
            margin-right: auto;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #fff;
            color: var(--text-muted);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .sidebar-collapse-btn:hover { color: var(--primary); border-color: #bfdbfe; background: var(--primary-light); }

        .search-wrapper { position: relative; width: min(320px, 30vw); }
        .search-wrapper i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: .9rem; }
        .search-wrapper input {
            width: 100%;
            padding: .55rem .9rem .55rem 2.2rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #fff;
            font-size: .82rem;
            font-family: inherit;
            transition: border-color .15s, box-shadow .15s;
        }
        .search-wrapper input:focus { outline: none; border-color: #93c5fd; box-shadow: 0 0 0 3px rgba(37,99,235,.12); }

        .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: linear-gradient(135deg, #1e3a5f, #2563eb);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: .8rem;
        }

        /* Notifications */
        .notification-bell {
            position: relative;
            width: 34px;
            height: 34px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #fff;
            color: var(--text-main);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .notification-bell:hover { background: var(--primary-light); color: var(--primary); }
        .notification-badge {
            display: none;
            position: absolute;
            top: -5px;
            right: -5px;
            min-width: 18px;
            height: 18px;
            padding: 0 4px;
            border: 2px solid #fff;
            border-radius: 9px;
            background: #dc2626;
            color: #fff;
            font-size: .62rem;
            font-weight: 800;
            line-height: 14px;
        }
        .notification-badge.has-unread { display: block; }
        .notification-menu { width: min(360px, calc(100vw - 2rem)); padding: 0; overflow: hidden; }
        .notification-menu-header { padding: .75rem 1rem; border-bottom: 1px solid var(--border-light); }
        .notification-items { max-height: 320px; overflow-y: auto; }
        .notification-item { display: block; padding: .75rem 1rem; border-bottom: 1px solid var(--border-light); text-decoration: none; color: inherit; }
        .notification-item:hover { background: #f8fafc; color: inherit; }
        .notification-item-title { font-size: .8rem; font-weight: 800; }
        .notification-item-message { margin-top: .1rem; font-size: .75rem; color: #64748b; white-space: normal; }
        .notification-item-time { margin-top: .25rem; font-size: .66rem; color: #94a3b8; }
        .notification-empty { padding: 1.25rem 1rem; color: #94a3b8; font-size: .78rem; text-align: center; }

        /* ---------- Page content ---------- */
        .page-header { margin-bottom: .9rem !important; padding: .1rem 0 .6rem !important; background: transparent !important; box-shadow: none !important; border-bottom: 0 !important; }
        .page-header h1, .page-header h2, h1, h2 { letter-spacing: -.4px; color: var(--text-main); }
        .page-header h1 { font-size: 1.5rem; font-weight: 800; }
        .page-header h2, h2 { font-size: 1.35rem; }
        h3 { font-size: 1.2rem; }

        .container-fluid { padding-left: 0; padding-right: 0; }
        .container-fluid.py-4 { padding-top: .2rem !important; padding-bottom: .4rem !important; }
        .mb-5 { margin-bottom: 1.4rem !important; }
        .g-4, .gy-4 { --bs-gutter-y: .9rem; }
        .g-4, .gx-4 { --bs-gutter-x: .9rem; }

        .card, .stat-card, .pkg-card {
            border: 1px solid var(--border-light) !important;
            border-radius: var(--radius-card) !important;
            box-shadow: var(--shadow-sm) !important;
            margin-bottom: .9rem;
        }
        .card:hover { box-shadow: var(--shadow-md) !important; }
        .card-header { padding: .8rem 1rem; border-bottom: 1px solid var(--border-light); background: transparent; font-weight: 700; }
        .card-body { padding: 1rem; }
        .stat-card { padding: .95rem !important; }

        .btn { border-radius: var(--radius-btn); font-size: .8rem; font-weight: 600; }
        .btn-primary { padding: .5rem .85rem; background: var(--primary); border-color: var(--primary); border-radius: var(--radius-btn); box-shadow: 0 2px 6px rgba(37,99,235,.2); }
        .btn-primary:hover, .btn-primary:focus { background: var(--primary-hover); border-color: var(--primary-hover); transform: none; box-shadow: 0 4px 10px rgba(37,99,235,.25); }
        .btn-sm { border-radius: 7px; }
        .rounded-pill.btn { border-radius: var(--radius-btn) !important; }

        .form-label { margin-bottom: .3rem; color: #475569; font-size: .76rem; font-weight: 700; }
        .form-control, .form-select, .select2-container--bootstrap-5 .select2-selection { min-height: 38px; border-color: #dfe4ec; border-radius: 8px; font-size: .83rem; }
        .form-control:focus, .form-select:focus { border-color: #93c5fd; box-shadow: 0 0 0 3px rgba(37,99,235,.1); }
        textarea.form-control { min-height: 84px; }
        .input-group-text { border-color: #dfe4ec; }

        .table-responsive { overflow-x: auto; border-radius: 10px; }
        .table { margin-bottom: 0; font-size: .8rem; color: var(--text-muted-darker); }
        .table thead th { white-space: nowrap; padding: .62rem .7rem; background: #f9fafb; border-bottom: 1px solid var(--border); font-size: .64rem; text-transform: uppercase; letter-spacing: .4px; color: var(--text-muted); font-weight: 700; }
        .table td { padding: .62rem .7rem; border-bottom-color: var(--border-light); vertical-align: middle; }
        .table tbody tr:hover td { background: #f8faff; }

        .badge { border-radius: 6px; font-size: .66rem; }
        .pagination { --bs-pagination-padding-x: .66rem; --bs-pagination-padding-y: .34rem; --bs-pagination-font-size: .76rem; }
        .dropdown-menu { border: 1px solid #e6eaf0 !important; border-radius: 10px !important; box-shadow: 0 12px 30px rgba(16,24,40,.12) !important; }
        .dropdown-item { border-radius: 7px; font-size: .8rem; }
        .alert { padding: .7rem .95rem; border-radius: 10px; font-size: .8rem; }

        /* ---------- Mobile / tablet ---------- */
        .mobile-header { display: none; }
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(17,24,39,.45);
            backdrop-filter: blur(3px);
            z-index: 990;
        }
        .sidebar-overlay.show { display: block; }

        @media (max-width: 991.98px) {
            body.sidebar-collapsed .sidebar { width: var(--sidebar-width); }
            .app-wrapper { flex-direction: column; }
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                width: min(84vw, 272px);
                height: 100vh;
                height: 100dvh;
                padding: calc(.9rem + env(safe-area-inset-top, 0px)) .8rem calc(.9rem + env(safe-area-inset-bottom, 0px));
                transform: translateX(-100%);
                z-index: 1000;
                box-shadow: 4px 0 24px rgba(16,24,40,.14);
                border-radius: 0;
            }
            .sidebar.show { transform: translateX(0); }

            .main-content {
                padding: .8rem max(.8rem, env(safe-area-inset-right, 0px)) calc(.8rem + env(safe-area-inset-bottom, 0px)) max(.8rem, env(safe-area-inset-left, 0px));
            }

            .mobile-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                position: sticky;
                top: 0;
                z-index: 95;
                min-height: calc(54px + env(safe-area-inset-top, 0px));
                padding: calc(.5rem + env(safe-area-inset-top, 0px)) max(.8rem, env(safe-area-inset-right, 0px)) .5rem max(.8rem, env(safe-area-inset-left, 0px));
                background: var(--bg-surface);
                border-bottom: 1px solid var(--border-light);
                box-shadow: none;
            }
            .mobile-header > .d-flex { min-width: 0; }
            .mobile-header #sidebarToggle { flex: 0 0 auto; margin-right: .7rem !important; color: var(--text-main); }
            .mobile-header img { display: block; width: auto; max-width: 132px; height: 30px !important; object-fit: contain; }
            .mobile-header .user-avatar { flex: 0 0 34px; margin-left: .7rem; }
            .mobile-header .bi-list { font-size: 1.6rem !important; }
            .top-search-bar { display: none; }

            .page-header h1 { font-size: 1.28rem; }
            .page-header .d-flex { align-items: flex-start !important; gap: .7rem; flex-wrap: wrap; }
            .card-body, .card-header { padding: .8rem; }
            .card { border-radius: 10px !important; }
            .table thead th, .table td { white-space: nowrap; }
        }

        @media (max-width: 575.98px) {
            .main-content { padding: .6rem .6rem calc(.6rem + env(safe-area-inset-bottom, 0px)); }
            .card-body, .card-header { padding: .7rem; }
            .page-header h1 { font-size: 1.18rem; }
            .btn { padding: .42rem .72rem; }
            .table { font-size: .76rem; }
            .table thead th, .table td { padding: .5rem .6rem; }
        }
    </style>

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
        rel="stylesheet" />

    @stack('styles')
</head>

<body class="admin-panel">
    <!-- Mobile Header -->
    <div class="mobile-header d-lg-none">
        <div class="d-flex align-items-center">
            <button class="btn btn-link p-0 me-3" id="sidebarToggle" style="color: var(--text-main);">
                <i class="bi bi-list fs-1"></i>
            </button>
            @php
                $brand = config('tourliz.brand');
                $logoPath = $brand['logo_path'] ?? 'img/tourliz_logo.png';
                $hasLogo = file_exists(public_path($logoPath));
            @endphp
            @if($hasLogo)
                <img src="{{ asset($logoPath) }}" alt="Tourliz" style="height:32px;">
            @else
                <div class="logo-icon me-2" style="width:28px; height:28px; font-size:1rem;">
                    <i class="bi bi-airplane-fill"></i>
                </div>
                <span class="fs-5 fw-bold"
                    style="color: var(--text-main); letter-spacing:-0.5px;">{{ $brand['name'] ?? 'Tourliz' }}</span>
            @endif
        </div>
        <div class="d-flex align-items-center gap-2">
            <div class="dropdown">
                <button class="notification-bell" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                    <i class="bi bi-bell-fill"></i>
                    <span class="notification-badge" data-notification-badge></span>
                </button>
                <div class="dropdown-menu dropdown-menu-end notification-menu">
                    <div class="notification-menu-header d-flex align-items-center justify-content-between gap-2">
                        <strong class="small">Notifications</strong>
                        <button class="btn btn-link btn-sm p-0 text-decoration-none" type="button" data-mark-all-notifications>Mark all read</button>
                    </div>
                    <div class="notification-items" data-notification-items></div>
                    <button class="btn btn-light btn-sm w-100 rounded-0 py-2 d-none" type="button" data-enable-device-notifications>Enable device alerts</button>
                </div>
            </div>
            <div class="user-avatar" style="width:36px; height:36px; font-size:0.8rem;">
                {{ substr(auth()->user()->name ?? 'Admin', 0, 1) }}
            </div>
        </div>
    </div>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="app-wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            @php
                $brand = config('tourliz.brand');
                $logoPath = $brand['logo_path'] ?? 'img/tourliz_logo.png';
                $hasLogo = file_exists(public_path($logoPath));
            @endphp
            <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
                @if($hasLogo)
                    <img src="{{ asset($logoPath) }}" alt="Tourliz" style="height:42px;">
                @else
                    <div class="logo-icon">
                        <i class="bi bi-airplane-fill"></i>
                    </div>
                    <div class="logo-text">
                        {{ $brand['name'] ?? 'Tourliz' }}<span>.</span>
                    </div>
                @endif
            </a>

            <!-- 1. ADVISOR WORKSPACE -->
            <div class="sidebar-section-title">Advisor Workspace</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2-fill main-icon"></i>
                        <span>Dashboard</span>
                        <i class="bi bi-arrow-right nav-arrow"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.destinations.index') }}" class="{{ request()->routeIs('admin.destinations.*') ? 'active' : '' }}">
                        <i class="bi bi-geo-alt-fill main-icon"></i>
                        <span>Destinations</span>
                        <i class="bi bi-arrow-right nav-arrow"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.packages.index') }}" class="{{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">
                        <i class="bi bi-briefcase-fill main-icon"></i>
                        <span>Packages</span>
                        <i class="bi bi-arrow-right nav-arrow"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.attractions.index') }}" class="{{ request()->routeIs('admin.attractions.*') ? 'active' : '' }}">
                        <i class="bi bi-camera-fill main-icon"></i>
                        <span>Attractions / Places</span>
                        <i class="bi bi-arrow-right nav-arrow"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.services.index') }}" class="{{ request()->routeIs('admin.services.*') && !request()->has('category') ? 'active' : '' }}">
                        <i class="bi bi-tools main-icon"></i>
                        <span>Services</span>
                        <i class="bi bi-arrow-right nav-arrow"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.reviews.index') }}" class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                        <i class="bi bi-star-fill main-icon"></i>
                        <span>Reviews</span>
                        <i class="bi bi-arrow-right nav-arrow"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.website.index') }}" class="{{ request()->routeIs('admin.website.*') ? 'active' : '' }}">
                        <i class="bi bi-sliders main-icon"></i>
                        <span>Website Settings</span>
                        <i class="bi bi-arrow-right nav-arrow"></i>
                    </a>
                </li>
            </ul>

            <!-- 2. ITINERARY MANAGEMENT -->
            <div class="sidebar-section-title mt-4">Itinerary Management</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('admin.travel-desk.index') }}" class="{{ request()->routeIs('admin.travel-desk.*') ? 'active' : '' }}">
                        <i class="bi bi-journal-text main-icon"></i>
                        <span>Travel Desk</span>
                        <i class="bi bi-arrow-right nav-arrow"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.itineraries.b2c.index') }}" class="{{ request()->routeIs('admin.itineraries.b2c.*') ? 'active' : '' }}">
                        <i class="bi bi-person-badge-fill main-icon"></i>
                        <span>B2C Templates &amp; Quotes</span>
                        <i class="bi bi-arrow-right nav-arrow"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.group-packages.index') }}" class="{{ request()->routeIs('admin.group-packages.*') || request()->routeIs('admin.group-package-itineraries.*') ? 'active' : '' }}">
                        <i class="bi bi-people-fill main-icon"></i>
                        <span>Website Group Tours</span>
                        <i class="bi bi-arrow-right nav-arrow"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.fixed-itineraries.index') }}" class="{{ request()->routeIs('admin.fixed-itineraries.*') ? 'active' : '' }}">
                        <i class="bi bi-pin-map-fill main-icon"></i>
                        <span>Fixed-Price Itineraries</span>
                        <i class="bi bi-arrow-right nav-arrow"></i>
                    </a>
                </li>
            </ul>

            <!-- 3. SALES & BOOKINGS -->
            <div class="sidebar-section-title mt-4">Sales & Bookings</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('admin.group-departures.index') }}" class="{{ request()->routeIs('admin.group-departures.*') ? 'active' : '' }}">
                        <i class="bi bi-calendar2-event-fill main-icon"></i>
                        <span>Departure Guests &amp; Operations</span>
                        <i class="bi bi-arrow-right nav-arrow"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.marketing-campaigns.index') }}" class="{{ request()->routeIs('admin.marketing-campaigns.*') ? 'active' : '' }}">
                        <i class="bi bi-megaphone-fill main-icon"></i>
                        <span>Marketing</span>
                        <i class="bi bi-arrow-right nav-arrow"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.b2c-itineraries.index') }}" class="{{ request()->routeIs('admin.b2c-itineraries.*') ? 'active' : '' }}">
                        <i class="bi bi-funnel-fill main-icon"></i>
                        <span>Legacy Leads &amp; Quotes</span>
                        <i class="bi bi-arrow-right nav-arrow"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.follow-ups.index') }}" class="{{ request()->routeIs('admin.follow-ups.*') ? 'active' : '' }}">
                        <i class="bi bi-alarm-fill main-icon"></i>
                        <span>Follow-up Queue</span>
                        <i class="bi bi-arrow-right nav-arrow"></i>
                    </a>
                </li>
                @if(auth()->user()->isSuperAdmin())
                <li>
                    <a href="{{ route('admin.notification-campaigns.index') }}" class="{{ request()->routeIs('admin.notification-campaigns.*') ? 'active' : '' }}">
                        <i class="bi bi-bell-fill main-icon"></i>
                        <span>Notifications</span>
                        <i class="bi bi-arrow-right nav-arrow"></i>
                    </a>
                </li>
                @endif
                <li>
                    <a href="{{ route('admin.b2b-itineraries.index') }}" class="{{ request()->routeIs('admin.b2b-itineraries.*') ? 'active' : '' }}">
                        <i class="bi bi-building-fill main-icon"></i>
                        <span>B2B Itineraries</span>
                        <i class="bi bi-arrow-right nav-arrow"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.bookings.index') }}" class="{{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                        <i class="bi bi-ticket-detailed-fill main-icon"></i>
                        <span>B2C Bookings</span>
                        @php
                            $pendingBookings = \App\Models\Booking::where('status', 'pending')->count();
                        @endphp
                        @if($pendingBookings > 0)
                            <span class="nav-badge">{{ $pendingBookings }}</span>
                        @else
                            <i class="bi bi-arrow-right nav-arrow"></i>
                        @endif
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.agencies.index') }}" class="{{ request()->routeIs('admin.agencies.*') ? 'active' : '' }}">
                        <i class="bi bi-person-workspace main-icon"></i>
                        <span>Agents & Partners</span>
                        <i class="bi bi-arrow-right nav-arrow"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.site-users.index') }}" class="{{ request()->routeIs('admin.site-users.*') ? 'active' : '' }}">
                        <i class="bi bi-people-fill main-icon"></i>
                        <span>Customers</span>
                        <i class="bi bi-arrow-right nav-arrow"></i>
                    </a>
                </li>
            </ul>

            <!-- 4. OPERATIONS -->
            <div class="sidebar-section-title mt-4">Operations</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('admin.tourist-spots.index') }}" class="{{ request()->routeIs('admin.tourist-spots.*') ? 'active' : '' }}">
                        <i class="bi bi-signpost-split-fill main-icon"></i>
                        <span>Tourist Spots</span>
                        <i class="bi bi-arrow-right nav-arrow"></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.suppliers.index') }}" class="{{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }}">
                        <i class="bi bi-shop main-icon"></i>
                        <span>Suppliers & Vendors</span>
                        <i class="bi bi-arrow-right nav-arrow"></i>
                    </a>
                </li>
            </ul>

            <!-- 5. SETTINGS -->
            @if(auth()->user()->isSuperAdmin())
                <div class="sidebar-section-title mt-4">Settings</div>
                <ul class="sidebar-menu">
                    <li>
                        <a href="{{ route('admin.countries.index') }}" class="{{ request()->routeIs('admin.countries.*') ? 'active' : '' }}">
                            <i class="bi bi-globe-americas main-icon"></i>
                            <span>Countries</span>
                            <i class="bi bi-arrow-right nav-arrow"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.currency-rates.index') }}" class="{{ request()->routeIs('admin.currency-rates.*') ? 'active' : '' }}">
                            <i class="bi bi-currency-exchange main-icon"></i>
                            <span>Currency Rates</span>
                            <i class="bi bi-arrow-right nav-arrow"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.coupons.index') }}" class="{{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                            <i class="bi bi-tags-fill main-icon"></i>
                            <span>Coupons</span>
                            <i class="bi bi-arrow-right nav-arrow"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            <i class="bi bi-person-fill-lock main-icon"></i>
                            <span>System Users</span>
                            <i class="bi bi-arrow-right nav-arrow"></i>
                        </a>
                    </li>
                </ul>
            @endif
            </ul>

            <div class="logout-wrapper">
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="main-content">
            <!-- Top App Bar -->
            <div class="top-search-bar d-none d-lg-flex">
                <button type="button" class="sidebar-collapse-btn" id="sidebarCollapse" title="Collapse sidebar" aria-label="Collapse sidebar">
                    <i class="bi bi-layout-sidebar-inset"></i>
                </button>
                <form action="{{ route('admin.search') }}" method="GET" class="search-wrapper">
                    <i class="bi bi-search"></i>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search client, title, ID...">
                </form>
                <div class="d-flex align-items-center gap-2">
                    <div class="dropdown">
                        <button class="notification-bell" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                            <i class="bi bi-bell-fill"></i>
                            <span class="notification-badge" data-notification-badge></span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end notification-menu">
                            <div class="notification-menu-header d-flex align-items-center justify-content-between gap-2">
                                <strong class="small">Notifications</strong>
                                <button class="btn btn-link btn-sm p-0 text-decoration-none" type="button" data-mark-all-notifications>Mark all read</button>
                            </div>
                            <div class="notification-items" data-notification-items></div>
                            <button class="btn btn-light btn-sm w-100 rounded-0 py-2 d-none" type="button" data-enable-device-notifications>Enable device alerts</button>
                        </div>
                    </div>
                    <div class="user-avatar" title="{{ auth()->user()->name ?? 'Admin' }}">
                        {{ substr(auth()->user()->name ?? 'Admin', 0, 1) }}
                    </div>
                </div>
            </div>

            <!-- Page Specific Content -->
            @yield('content')

        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script>
        $(document).ready(function () {
            // Remember the preferred desktop sidebar size.
            if (localStorage.getItem('tourliz-sidebar') === 'collapsed') {
                $('body').addClass('sidebar-collapsed');
            }

            $('#sidebarCollapse').on('click', function () {
                $('body').toggleClass('sidebar-collapsed');
                localStorage.setItem('tourliz-sidebar', $('body').hasClass('sidebar-collapsed') ? 'collapsed' : 'expanded');
            });

            // Mobile sidebar toggle
            $('#sidebarToggle, #sidebarOverlay').on('click', function () {
                $('.sidebar').toggleClass('show');
                $('#sidebarOverlay').toggleClass('show');
                $('body').toggleClass('overflow-hidden');
            });

            // --- Global Realtime AJAX Delete ---
            // Automatically intercepts any standard Laravel delete form and processes it via AJAX!
            $('form:has(input[name="_method"][value="DELETE"])').not('.no-ajax-delete').on('submit', function (e) {
                e.preventDefault();

                let form = $(this);
                // The form already has an onsubmit confirm, but if not we can add one
                if (form.attr('onsubmit') === undefined && !confirm('Are you sure you want to delete this item?')) {
                    return;
                }

                let row = form.closest('tr');
                let card = form.closest('.card'); // Fallback if it's not a table
                let elementToRemove = row.length ? row : card;
                let submitBtn = form.find('button[type="submit"]');
                let originalHtml = submitBtn.html();

                submitBtn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>').prop('disabled', true);

                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: form.serialize(),
                    success: function (response) {
                        elementToRemove.fadeOut(400, function () {
                            $(this).remove();
                            // Optional: Show a little toast or notification
                        });
                    },
                    error: function (xhr) {
                        alert('Error deleting item: ' + (xhr.responseJSON?.message || 'Server error.'));
                        submitBtn.html(originalHtml).prop('disabled', false);
                    }
                });
            });
        });
    </script>
    <!-- Toast Notification Container -->
    <div class="position-fixed bottom-0 end-0 p-3 d-flex flex-column gap-2" id="toast-container" style="z-index: 1100"></div>
    <script>
        function showToast(message, type = 'success') {
            const config = {
                success: { bg: 'text-bg-success', icon: 'bi-check-circle-fill' },
                error:   { bg: 'text-bg-danger',  icon: 'bi-x-circle-fill' },
                warning: { bg: 'text-bg-warning', icon: 'bi-exclamation-triangle-fill' },
                info:    { bg: 'text-bg-primary', icon: 'bi-info-circle-fill' }
            };
            const c = config[type] || config.success;

            const toastEl = document.createElement('div');
            toastEl.className = `toast align-items-center ${c.bg} border-0 shadow-lg`;
            toastEl.setAttribute('role', 'alert');
            toastEl.setAttribute('aria-live', 'assertive');
            toastEl.setAttribute('aria-atomic', 'true');
            toastEl.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body d-flex align-items-center gap-2">
                        <i class="bi ${c.icon} fs-5"></i>
                        <span>${message}</span>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>`;

            document.getElementById('toast-container').appendChild(toastEl);

            const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
            toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
            toast.show();
        }
    </script>
    <!-- Quill Rich Text Editor -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <!-- Select2 JS (loaded globally after jQuery) -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <style>
        .ql-container {
            min-height: 200px;
            font-size: 14px;
            border-radius: 0 0 12px 12px;
            border-color: rgba(0, 0, 0, 0.1) !important;
        }

        .ql-toolbar {
            border-radius: 12px 12px 0 0;
            border-color: rgba(0, 0, 0, 0.1) !important;
            background: #f8fafc;
        }

        .ql-editor {
            min-height: 200px;
        }

        .image-preview {
            max-width: 200px;
            max-height: 200px;
            margin-top: 10px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* --- Floating Action Button (FAB) --- */
        .fab-container {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1050;
            display: flex;
            flex-direction: column-reverse;
            align-items: flex-end;
            gap: 15px;
            pointer-events: none;
        }

        .fab-main {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563eb, #60a5fa);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.4);
            border: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            outline: none;
            pointer-events: auto;
        }

        .fab-main:hover {
            transform: scale(1.1);
            box-shadow: 0 12px 30px rgba(37, 99, 235, 0.5);
        }

        .fab-main.active {
            transform: scale(1.05) rotate(135deg);
            background: #ef4444;
            box-shadow: 0 10px 25px rgba(239, 68, 68, 0.4);
        }

        .fab-menu {
            display: flex;
            flex-direction: column-reverse;
            align-items: flex-end;
            gap: 12px;
            visibility: hidden;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .fab-menu.show {
            visibility: visible;
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .fab-item {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none !important;
            pointer-events: auto;
        }

        .fab-label {
            background: white;
            color: var(--text-main);
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            white-space: nowrap;
            opacity: 0;
            transform: translateX(10px);
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.03);
        }

        .fab-menu.show .fab-label {
            opacity: 1;
            transform: translateX(0);
        }

        .fab-item:hover .fab-label {
            background: var(--primary-light);
            color: var(--primary);
        }

        .fab-icon-btn {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.2s ease;
            border: none;
        }

        .fab-icon-btn:hover {
            transform: scale(1.1);
        }

        .fab-icon-btn.b2b {
            background: #06b6d4;
        }

        .fab-icon-btn.b2c {
            background: #10b981;
        }

        .fab-icon-btn.group {
            background: #f59e0b;
        }

        @media (max-width: 991.98px) {
            .fab-container {
                bottom: 20px;
                right: 20px;
            }

            .fab-label {
                opacity: 1;
                transform: translateX(0);
            }
        }
    </style>


    <script>
        // CSRF Token setup for AJAX
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        // Ensure token is included in every request even if meta tag changes
        $(document).ajaxSend(function (e, xhr, options) {
            xhr.setRequestHeader('X-CSRF-TOKEN', $('meta[name="csrf-token"]').attr('content'));
        });

        // Initialize Quill Editor
        function initQuillEditor(selector, height = 300) {
            if (typeof Quill !== 'undefined') {
                var quill = new Quill(selector, {
                    theme: 'snow',
                    modules: {
                        toolbar: [
                            [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                            ['bold', 'italic', 'underline', 'strike'],
                            [{ 'color': [] }, { 'background': [] }],
                            [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                            [{ 'align': [] }],
                            ['link', 'image'],
                            ['clean']
                        ]
                    },
                    placeholder: 'Start typing...'
                });

                // Handle image upload in Quill
                quill.getModule('toolbar').addHandler('image', function () {
                    var input = document.createElement('input');
                    input.setAttribute('type', 'file');
                    input.setAttribute('accept', 'image/*');
                    input.click();

                    input.onchange = function () {
                        var file = input.files[0];
                        if (file) {
                            var formData = new FormData();
                            formData.append('image', file);

                            $.ajax({
                                url: '{{ route("admin.upload.image") }}',
                                type: 'POST',
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function (response) {
                                    if (response.success && response.url) {
                                        var range = quill.getSelection(true);
                                        quill.insertEmbed(range.index, 'image', response.url);
                                    }
                                },
                                error: function () {
                                    alert('Error uploading image');
                                }
                            });
                        }
                    };
                });

                return quill;
            }
            return null;
        }
    </script>

    <!-- Quick Create FAB -->
    <div class="fab-container" id="quickCreateFab">
        <div class="fab-menu" id="fabMenu">
            <!-- New Group Lead -->
            <a href="{{ route('admin.group-itineraries.create') }}" class="fab-item">
                <span class="fab-label">New Group Lead</span>
                <div class="fab-icon-btn group" title="New Group Lead">
                    <i class="bi bi-people-fill"></i>
                </div>
            </a>
            <!-- New Walk-in Lead -->
            <a href="{{ route('admin.itineraries.b2c.create') }}" class="fab-item">
                <span class="fab-label">New B2C Quote</span>
                <div class="fab-icon-btn b2c" title="New B2C Quote">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
            </a>
            <!-- New B2B Proposal -->
            <a href="{{ route('admin.b2b-itineraries.create') }}" class="fab-item">
                <span class="fab-label">New B2B Proposal</span>
                <div class="fab-icon-btn b2b" title="New B2B Proposal">
                    <i class="bi bi-building-fill"></i>
                </div>
            </a>
        </div>
        <button class="fab-main" id="fabMainBtn" title="Quick Create">
            <i class="bi bi-plus-lg"></i>
        </button>
    </div>

    <script>
        $(document).ready(function () {
            // --- FAB Menu Toggle ---
            $('#fabMainBtn').on('click', function (e) {
                e.stopPropagation();
                $(this).toggleClass('active');
                $('#fabMenu').toggleClass('show');
            });

            $(document).on('click', function (e) {
                if (!$(e.target).closest('#quickCreateFab').length) {
                    $('#fabMainBtn').removeClass('active');
                    $('#fabMenu').removeClass('show');
                }
            });
        });
    </script>

    <!-- Native app launch helpers -->
    <script>
        window.openWhatsApp = function (message, phone = '') {
            const text = encodeURIComponent(message || '');
            const number = String(phone || '').replace(/[^0-9]/g, '');
            const query = `${number ? `phone=${number}&` : ''}text=${text}`;
            const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
            const isStandalone = window.navigator.standalone === true ||
                window.matchMedia('(display-mode: standalone)').matches;

            if (isIOS && isStandalone) {
                // A custom URL scheme is required to leave an installed iOS PWA
                // and hand the prepared message directly to the WhatsApp app.
                window.location.href = `whatsapp://send?${query}`;
                return;
            }

            window.open(`https://wa.me/${number}?text=${text}`, '_blank', 'noopener');
        };

        document.addEventListener('click', event => {
            const link = event.target.closest('a[href*="wa.me"], a[href*="api.whatsapp.com"]');
            if (!link) return;

            const isIOSStandalone = /iPad|iPhone|iPod/.test(navigator.userAgent) &&
                !window.MSStream &&
                (window.navigator.standalone === true || window.matchMedia('(display-mode: standalone)').matches);

            if (!isIOSStandalone) return;

            try {
                const url = new URL(link.href);
                const pathNumber = url.hostname === 'wa.me' ? url.pathname.replace(/\D/g, '') : '';
                event.preventDefault();
                window.openWhatsApp(url.searchParams.get('text') || '', url.searchParams.get('phone') || pathNumber);
            } catch (error) {
                // Leave malformed or unexpected links to the browser.
            }
        });
    </script>

    <!-- PWA Scripts & iOS Install Banner -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/service-worker.js')
                    .then(reg => console.log('Service Worker registered successfully:', reg.scope))
                    .catch(err => console.error('Service Worker registration failed:', err));
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
            const isStandalone = window.navigator.standalone === true || window.matchMedia('(display-mode: standalone)').matches;
            const isDismissed = localStorage.getItem('ios-pwa-prompt-dismissed');

            // Only show prompt if iOS Safari and not standalone, and not dismissed in the last 7 days
            if (isIOS && !isStandalone && (!isDismissed || Date.now() > parseInt(isDismissed))) {
                const iosBanner = document.createElement('div');
                iosBanner.id = 'ios-pwa-banner';
                iosBanner.style.cssText = `
                    position: fixed;
                    bottom: 20px;
                    left: 20px;
                    right: 20px;
                    background: rgba(15, 23, 42, 0.95);
                    backdrop-filter: blur(10px);
                    border: 1px solid rgba(255, 255, 255, 0.1);
                    color: #f8fafc;
                    padding: 16px 20px;
                    border-radius: 16px;
                    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.4);
                    z-index: 99999;
                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
                    display: flex;
                    flex-direction: column;
                    gap: 8px;
                `;

                iosBanner.innerHTML = `
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <img src="/img/pwa-icon-192.png" alt="App Icon" style="width: 48px; height: 48px; border-radius: 10px; border: 1px solid rgba(255, 255, 255, 0.2);">
                            <div>
                                <h6 style="margin: 0; font-weight: 600; font-size: 0.95rem; color: #ffffff; text-align: left;">Install Tourliz App</h6>
                                <p style="margin: 0; font-size: 0.75rem; color: #94a3b8; text-align: left;">Add to your Home Screen for a native app experience.</p>
                            </div>
                        </div>
                        <button id="close-ios-banner" style="background: none; border: none; color: #94a3b8; font-size: 1.5rem; cursor: pointer; padding: 0 4px; line-height: 0.8; font-weight: 300;">&times;</button>
                    </div>
                    <div style="border-top: 1px solid rgba(255, 255, 255, 0.1); padding-top: 8px; margin-top: 4px; font-size: 0.8rem; color: #cbd5e1; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; text-align: left;">
                        <span>Tap the share button</span>
                        <i class="bi bi-box-arrow-up" style="color: #3b82f6; font-size: 1rem;"></i>
                        <span>then scroll down and select</span>
                        <strong style="color: #ffffff; font-weight: 600;">Add to Home Screen</strong>
                    </div>
                `;

                document.body.appendChild(iosBanner);

                document.getElementById('close-ios-banner').addEventListener('click', () => {
                    iosBanner.style.display = 'none';
                    // Suppress prompt for 7 days
                    localStorage.setItem('ios-pwa-prompt-dismissed', Date.now() + 7 * 24 * 60 * 60 * 1000);
                });
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const unreadUrl = @json(route('admin.notifications.unread'));
            const readBaseUrl = @json(url('/admin/notifications'));
            const readAllUrl = @json(route('admin.notifications.read-all'));
            const pushSubscriptionUrl = @json(route('admin.notifications.push-subscriptions.store'));
            const vapidPublicKey = @json(config('services.webpush.public_key'));
            const csrfToken = @json(csrf_token());
            const dashboardUrl = @json(route('admin.dashboard'));
            const seenNotificationIds = new Set();
            let notificationFeedInitialized = false;

            const isDeviceNotificationSupported = 'Notification' in window && 'serviceWorker' in navigator;
            const urlBase64ToUint8Array = value => {
                const padding = '='.repeat((4 - value.length % 4) % 4);
                const base64 = (value + padding).replace(/-/g, '+').replace(/_/g, '/');
                const raw = window.atob(base64);
                return Uint8Array.from(raw, character => character.charCodeAt(0));
            };

            const savePushSubscription = async () => {
                if (!vapidPublicKey || !isDeviceNotificationSupported || Notification.permission !== 'granted') return;

                try {
                    const registration = await navigator.serviceWorker.ready;
                    let subscription = await registration.pushManager.getSubscription();
                    if (!subscription) {
                        subscription = await registration.pushManager.subscribe({
                            userVisibleOnly: true,
                            applicationServerKey: urlBase64ToUint8Array(vapidPublicKey)
                        });
                    }

                    await fetch(pushSubscriptionUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify(subscription.toJSON())
                    });
                } catch (error) {
                    console.warn('Unable to enable background push notifications.', error);
                }
            };

            document.querySelectorAll('[data-enable-device-notifications]').forEach(button => {
                if (isDeviceNotificationSupported && Notification.permission !== 'granted') {
                    button.classList.remove('d-none');
                }

                button.addEventListener('click', async () => {
                    if (!isDeviceNotificationSupported) return;
                    const permission = await Notification.requestPermission();
                    if (permission === 'granted') {
                        document.querySelectorAll('[data-enable-device-notifications]').forEach(item => item.classList.add('d-none'));
                        await savePushSubscription();
                    }
                });
            });

            const safeNotificationUrl = value => {
                try {
                    const parsed = new URL(value || dashboardUrl, window.location.origin);
                    return parsed.origin === window.location.origin ? parsed.href : dashboardUrl;
                } catch (error) {
                    return dashboardUrl;
                }
            };

            const request = (url, options = {}) => fetch(url, Object.assign({
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            }, options));

            // Re-save an existing browser subscription after a user signs in.
            // This also restores delivery after browsers rotate subscription keys.
            savePushSubscription();

            const markNotificationRead = notificationId => request(`${readBaseUrl}/${encodeURIComponent(notificationId)}/read`, {
                method: 'POST'
            });

            const showDeviceNotification = notification => {
                if (!isDeviceNotificationSupported || Notification.permission !== 'granted' || document.visibilityState === 'visible') return;

                navigator.serviceWorker.ready.then(registration => registration.showNotification(notification.title, {
                    body: notification.message,
                    icon: '/img/pwa-icon-192.png',
                    badge: '/img/pwa-icon-192.png',
                    tag: `tourliz-${notification.id}`,
                    data: { url: safeNotificationUrl(notification.url) }
                })).catch(() => {});
            };

            const renderNotifications = notifications => {
                document.querySelectorAll('[data-notification-items]').forEach(container => {
                    container.replaceChildren();

                    if (!notifications.length) {
                        const empty = document.createElement('div');
                        empty.className = 'notification-empty';
                        empty.textContent = 'No unread notifications.';
                        container.appendChild(empty);
                        return;
                    }

                    notifications.forEach(notification => {
                        const item = document.createElement('a');
                        item.href = safeNotificationUrl(notification.url);
                        item.className = 'notification-item';

                        const title = document.createElement('div');
                        title.className = 'notification-item-title';
                        title.textContent = notification.title;
                        const message = document.createElement('div');
                        message.className = 'notification-item-message';
                        message.textContent = notification.message;
                        const time = document.createElement('div');
                        time.className = 'notification-item-time';
                        time.textContent = notification.created_at || '';

                        item.append(title, message, time);
                        item.addEventListener('click', async event => {
                            event.preventDefault();
                            await markNotificationRead(notification.id).catch(() => {});
                            window.location.assign(item.href);
                        });
                        container.appendChild(item);
                    });
                });
            };

            const updateBadges = unreadCount => {
                document.querySelectorAll('[data-notification-badge]').forEach(badge => {
                    badge.textContent = unreadCount > 99 ? '99+' : unreadCount;
                    badge.classList.toggle('has-unread', unreadCount > 0);
                });
            };

            const loadNotifications = async () => {
                try {
                    const response = await request(unreadUrl);
                    if (!response.ok) return;
                    const payload = await response.json();
                    const notifications = payload.notifications || [];
                    const freshNotifications = notifications.filter(notification => !seenNotificationIds.has(notification.id));

                    notifications.forEach(notification => seenNotificationIds.add(notification.id));
                    renderNotifications(notifications);
                    updateBadges(payload.unread_count || 0);

                    if (notificationFeedInitialized) {
                        freshNotifications.forEach(showDeviceNotification);
                    }
                    notificationFeedInitialized = true;
                } catch (error) {
                    // Notifications are supplementary; never interrupt the CMS when polling fails.
                }
            };

            document.querySelectorAll('[data-mark-all-notifications]').forEach(button => {
                button.addEventListener('click', async () => {
                    await request(readAllUrl, { method: 'POST' }).catch(() => {});
                    await loadNotifications();
                });
            });

            loadNotifications();
            window.setInterval(loadNotifications, 60000);
        });
    </script>

    @stack('scripts')
</body>

</html>
