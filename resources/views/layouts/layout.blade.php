<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SMS Sender')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4F46E5;
            --primary-hover: #4338CA;
            --primary-light: #EEF2FF;
            --success: #059669;
            --success-bg: #ECFDF5;
            --danger: #DC2626;
            --danger-bg: #FEF2F2;
            --gray-50: #F9FAFB;
            --gray-100: #F3F4F6;
            --gray-200: #E5E7EB;
            --gray-300: #D1D5DB;
            --gray-400: #9CA3AF;
            --gray-500: #6B7280;
            --gray-600: #4B5563;
            --gray-700: #374151;
            --gray-800: #1F2937;
            --gray-900: #111827;
            --radius: 12px;
            --radius-sm: 8px;
            --shadow: 0 1px 3px rgba(0,0,0,0.08), 0 1px 2px rgba(0,0,0,0.06);
            --shadow-md: 0 4px 6px rgba(0,0,0,0.07), 0 2px 4px rgba(0,0,0,0.06);
            --shadow-lg: 0 10px 25px rgba(0,0,0,0.1), 0 6px 10px rgba(0,0,0,0.08);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--gray-50);
            color: var(--gray-800);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        /* ---- Navbar ---- */
        .navbar {
            background: white;
            border-bottom: 1px solid var(--gray-200);
            padding: 0 24px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: var(--shadow);
        }
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--primary);
        }
        .navbar-brand svg {
            width: 28px;
            height: 28px;
        }
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .navbar-user {
            font-size: 0.875rem;
            color: var(--gray-600);
            font-weight: 500;
        }
        .btn-logout {
            background: none;
            border: 1px solid var(--gray-300);
            padding: 6px 16px;
            border-radius: var(--radius-sm);
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--gray-600);
            cursor: pointer;
            font-family: inherit;
            transition: all 0.2s;
        }
        .btn-logout:hover {
            background: var(--gray-100);
            border-color: var(--gray-400);
            color: var(--gray-800);
        }

        /* ---- Container ---- */
        .container {
            max-width: 960px;
            margin: 0 auto;
            padding: 32px 24px;
        }

        /* ---- Cards ---- */
        .card {
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            border: 1px solid var(--gray-200);
            overflow: hidden;
        }
        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--gray-100);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .card-header h2 {
            font-size: 1.05rem;
            font-weight: 600;
            color: var(--gray-900);
        }
        .card-header svg {
            width: 20px;
            height: 20px;
            color: var(--primary);
        }
        .card-body {
            padding: 24px;
        }

        /* ---- Forms ---- */
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--gray-700);
            margin-bottom: 6px;
        }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--gray-300);
            border-radius: var(--radius-sm);
            font-size: 0.9rem;
            font-family: inherit;
            color: var(--gray-800);
            background: white;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        }
        .form-control::placeholder {
            color: var(--gray-400);
        }
        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }
        .form-hint {
            font-size: 0.78rem;
            color: var(--gray-400);
            margin-top: 4px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        /* ---- Buttons ---- */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 24px;
            border-radius: var(--radius-sm);
            font-size: 0.9rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            text-decoration: none;
        }
        .btn-primary {
            background: var(--primary);
            color: white;
        }
        .btn-primary:hover {
            background: var(--primary-hover);
            box-shadow: var(--shadow-md);
        }
        .btn svg {
            width: 18px;
            height: 18px;
        }
        .btn-block { width: 100%; }
        .btn-link {
            background: none;
            color: var(--primary);
            padding: 0;
            font-weight: 500;
            font-size: 0.85rem;
        }
        .btn-link:hover {
            text-decoration: underline;
        }

        /* ---- Alerts ---- */
        .alert {
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .alert-success {
            background: var(--success-bg);
            color: var(--success);
            border: 1px solid #A7F3D0;
        }
        .alert-error {
            background: var(--danger-bg);
            color: var(--danger);
            border: 1px solid #FECACA;
        }

        /* ---- Table ---- */
        .table-wrap {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead th {
            text-align: left;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray-500);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 12px 16px;
            border-bottom: 1px solid var(--gray-200);
            background: var(--gray-50);
        }
        tbody td {
            padding: 12px 16px;
            font-size: 0.875rem;
            color: var(--gray-700);
            border-bottom: 1px solid var(--gray-100);
            vertical-align: top;
        }
        tbody tr:last-child td {
            border-bottom: none;
        }
        tbody tr:hover {
            background: var(--gray-50);
        }
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 10px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-success {
            background: var(--success-bg);
            color: var(--success);
        }
        .badge-danger {
            background: var(--danger-bg);
            color: var(--danger);
        }

        /* ---- Auth pages ---- */
        .auth-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .auth-card {
            width: 100%;
            max-width: 420px;
        }
        .auth-card .card-body {
            padding: 32px;
        }
        .auth-logo {
            text-align: center;
            margin-bottom: 24px;
        }
        .auth-logo h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-top: 12px;
        }
        .auth-logo p {
            font-size: 0.875rem;
            color: var(--gray-500);
            margin-top: 4px;
        }
        .auth-logo svg {
            width: 48px;
            height: 48px;
            color: var(--primary);
        }
        .auth-footer {
            text-align: center;
            margin-top: 16px;
            font-size: 0.85rem;
            color: var(--gray-500);
        }
        .auth-footer a {
            color: var(--primary);
            font-weight: 500;
            text-decoration: none;
        }
        .auth-footer a:hover {
            text-decoration: underline;
        }
        .form-error {
            color: var(--danger);
            font-size: 0.78rem;
            margin-top: 4px;
        }

        /* ---- Empty state ---- */
        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: var(--gray-400);
        }
        .empty-state svg {
            width: 48px;
            height: 48px;
            margin-bottom: 12px;
        }
        .empty-state p {
            font-size: 0.9rem;
        }

        /* ---- Pagination ---- */
        .pagination-wrap {
            padding: 16px 24px;
            border-top: 1px solid var(--gray-100);
        }
        .pagination-wrap nav > div:first-child { display: none; }
        .pagination-wrap nav > div { display: flex; justify-content: center; gap: 4px; }
        .pagination-wrap a,
        .pagination-wrap span {
            padding: 6px 12px;
            border: 1px solid var(--gray-200);
            border-radius: 6px;
            font-size: 0.8rem;
            text-decoration: none;
            color: var(--gray-600);
        }
        .pagination-wrap span[aria-current="page"] span {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        /* ---- Responsive ---- */
        @media (max-width: 640px) {
            .form-row { grid-template-columns: 1fr; }
            .navbar { padding: 0 16px; }
            .container { padding: 20px 16px; }
            .card-body { padding: 16px; }
        }
    </style>
</head>
<body>
    @auth
    <nav class="navbar">
        <a href="/" class="navbar-brand">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
            </svg>
            SMS Sender
        </a>
        <div class="navbar-right">
            <span class="navbar-user">{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>
    @endauth

    @yield('content')
</body>
</html>
