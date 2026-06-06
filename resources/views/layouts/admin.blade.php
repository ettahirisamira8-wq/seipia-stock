<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SEIPIA SARL — @yield('title', 'Gestion de Stock')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --primary: #1a3c5e;
            --primary-light: #2563a8;
            --accent: #e8a020;
            --sidebar-bg: #0f2540;
            --sidebar-text: #c8d8e8;
            --sidebar-hover: rgba(255,255,255,0.08);
            --sidebar-active: rgba(255,255,255,0.15);
        }
        body { background: #f0f4f8; font-family: 'Segoe UI', sans-serif; }

        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            transition: transform 0.3s;
            display: flex;
            flex-direction: column;
        }
        .sidebar-brand {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-brand h5 { color: #fff; font-weight: 700; margin: 0; font-size: 1.1rem; }
        .sidebar-brand small { color: var(--accent); font-size: 0.72rem; }
        .sidebar-nav { padding: 1rem 0; flex: 1; overflow-y: auto; }
        .nav-section {
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.35);
            padding: 1rem 1.25rem 0.4rem;
        }
        .sidebar-nav .nav-link {
            color: var(--sidebar-text);
            padding: 0.6rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.875rem;
            transition: background 0.15s;
        }
        .sidebar-nav .nav-link:hover { background: var(--sidebar-hover); color: #fff; }
        .sidebar-nav .nav-link.active {
            background: var(--sidebar-active);
            color: #fff;
            border-left: 3px solid var(--accent);
        }
        .sidebar-nav .nav-link i { font-size: 1rem; width: 20px; }
        .badge-menu { margin-left: auto; font-size: 0.65rem; padding: 2px 7px; }
        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,0.08);
            font-size: 0.8rem;
            color: rgba(255,255,255,0.4);
        }

        /* Main */
        #main { margin-left: var(--sidebar-width); min-height: 100vh; display: flex; flex-direction: column; }

        /* Topbar */
        #topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            position: sticky; top: 0; z-index: 999;
        }
        .topbar-title { font-weight: 600; font-size: 1rem; color: #1e293b; }

        /* Avatar initiales — PAS de photo réelle */
        .user-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1a3c5e, #2563a8);
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            flex-shrink: 0;
            user-select: none;
        }

        /* Content */
        .content-wrap { padding: 1.75rem; flex: 1; }
        .breadcrumb { font-size: 0.8rem; margin-bottom: 1.25rem; }

        /* Cards */
        .card { border: none; box-shadow: 0 1px 3px rgba(0,0,0,0.07); border-radius: 10px; }
        .card-header { background: #fff; border-bottom: 1px solid #f1f5f9; font-weight: 600; padding: 1rem 1.25rem; }

        /* KPI */
        .kpi-card { border-radius: 10px; padding: 1.25rem; color: #fff; }
        .kpi-card .kpi-value { font-size: 1.8rem; font-weight: 700; }
        .kpi-card .kpi-label { font-size: 0.78rem; opacity: 0.85; }
        .kpi-card i { font-size: 2rem; opacity: 0.3; }

        /* Flash */
        .flash-container { position: fixed; top: 1rem; right: 1rem; z-index: 9999; min-width: 300px; }

        /* Tables */
        .table th { font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; font-weight: 600; }
        .table td { vertical-align: middle; font-size: 0.875rem; }

        /* Stock badges */
        .badge-stock-ok  { background: #dcfce7; color: #166534; }
        .badge-stock-low { background: #fef9c3; color: #854d0e; }
        .badge-stock-out { background: #fee2e2; color: #991b1b; }

        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #main { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- SIDEBAR --}}
<div id="sidebar">
    <div class="sidebar-brand">
        <h5><i class="bi bi-boxes me-2"></i>SEIPIA SARL</h5>
        <small>Gestion de Stock</small>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section">Principal</div>
        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Tableau de bord
        </a>

        <div class="nav-section">Catalogue</div>
        <a href="{{ route('admin.products.index') }}"
           class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Produits
            @php $lowStock = \App\Models\Product::lowStock()->count(); @endphp
            @if($lowStock > 0)
                <span class="badge bg-warning text-dark badge-menu">{{ $lowStock }}</span>
            @endif
        </a>
        <a href="{{ route('admin.categories.index') }}"
           class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i> Catégories
        </a>
        <a href="{{ route('admin.suppliers.index') }}"
           class="nav-link {{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }}">
            <i class="bi bi-truck"></i> Fournisseurs
        </a>

        <div class="nav-section">Stock</div>
        <a href="{{ route('admin.stock-entries.index') }}"
           class="nav-link {{ request()->routeIs('admin.stock-entries.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-down-circle"></i> Entrées de stock
        </a>
        <a href="{{ route('admin.stock-exits.index') }}"
           class="nav-link {{ request()->routeIs('admin.stock-exits.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-up-circle"></i> Sorties de stock
        </a>
    </nav>
    <div class="sidebar-footer">
        v1.0 &copy; {{ date('Y') }} SEIPIA SARL
    </div>
</div>

{{-- MAIN --}}
<div id="main">
    <div id="topbar">
        <button class="btn btn-sm btn-light d-md-none"
                onclick="document.getElementById('sidebar').classList.toggle('show')">
            <i class="bi bi-list"></i>
        </button>
        <span class="topbar-title">@yield('title', 'Tableau de bord')</span>
        <div class="ms-auto d-flex align-items-center gap-2">
            <div class="dropdown">
                <button class="btn btn-sm btn-light d-flex align-items-center gap-2 px-2"
                        data-bs-toggle="dropdown">
                    {{-- Avatar initiales uniquement, pas de photo --}}
                    <div class="user-avatar">{{ auth()->user()->initials }}</div>
                    <span class="d-none d-md-inline" style="font-size:0.85rem;color:#1e293b">
                        {{ auth()->user()->name }}
                    </span>
                    <i class="bi bi-chevron-down" style="font-size:0.7rem;color:#64748b"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="min-width:180px">
                    <li>
                        <span class="dropdown-item-text small text-muted">
                            <i class="bi bi-shield-check me-1"></i>{{ auth()->user()->role_label }}
                        </span>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <a class="dropdown-item text-danger small" href="{{ route('logout') }}"
                           onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- FLASH --}}
    <div class="flash-container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible shadow-sm" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible shadow-sm" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <div class="content-wrap">
        @hasSection('breadcrumb')
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Accueil</a>
                </li>
                @yield('breadcrumb')
            </ol>
        </nav>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    setTimeout(() => {
        document.querySelectorAll('.flash-container .alert').forEach(a => {
            new bootstrap.Alert(a).close();
        });
    }, 4000);
</script>
@stack('scripts')
</body>
</html>