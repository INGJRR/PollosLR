<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avícola App - Control de Galpones</title>
    
    <!-- Google Fonts & Lucide Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --bg-app: #0f172a;
            --sidebar-bg: #090d16;
            --surface-color: #1e293b;
            --surface-border: #334155;
            --surface-hover: #273549;
            
            --accent-green: #10b981;
            --accent-green-glow: rgba(16, 185, 129, 0.2);
            --accent-orange: #f59e0b;
            --accent-red: #ef4444;
            --accent-blue: #3b82f6;

            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            
            --radius-sm: 0.5rem;
            --radius-md: 0.85rem;
            --radius-lg: 1.25rem;
            --sidebar-width: 80px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: var(--bg-app);
            color: var(--text-main);
            height: 100vh;
            overflow: hidden;
            display: flex;
        }

        .app-sidebar {
            width: var(--sidebar-width);
            background-color: var(--sidebar-bg);
            border-right: 1px solid var(--surface-border);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            padding: 1.5rem 0;
            z-index: 20;
            flex-shrink: 0;
        }

        .brand-logo {
            background: linear-gradient(135deg, var(--accent-green), #059669);
            color: #0f172a;
            width: 44px;
            height: 44px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.2rem;
            box-shadow: 0 0 15px var(--accent-green-glow);
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .nav-item {
            width: 44px;
            height: 44px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }

        .nav-item:hover, .nav-item.active {
            background-color: var(--surface-color);
            color: var(--accent-green);
        }

        .nav-item.active::before {
            content: '';
            position: absolute;
            left: -12px;
            width: 4px;
            height: 20px;
            background-color: var(--accent-green);
            border-radius: 0 4px 4px 0;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--surface-border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--accent-green);
            border: 2px solid var(--surface-border);
        }

        .app-workspace {
            flex: 1;
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow: hidden;
            position: relative;
        }

        .workspace-header {
            padding: 1.25rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--surface-border);
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
            z-index: 10;
        }

        .header-title {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .header-title h1 {
            font-size: 1.4rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .pill-badge {
            background: rgba(16, 185, 129, 0.1);
            color: var(--accent-green);
            border: 1px solid rgba(16, 185, 129, 0.2);
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .btn-manage {
            background: linear-gradient(135deg, var(--accent-green), #059669);
            color: #0f172a;
            font-weight: 700;
            padding: 0 1.25rem;
            height: 42px;
            border-radius: var(--radius-md);
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px var(--accent-green-glow);
        }

        .btn-manage:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px var(--accent-green-glow);
        }

        .workspace-content {
            padding: 2rem;
            overflow-y: auto;
            flex: 1;
        }

        /* METRICS STRIP */
        .metrics-strip {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .metric-pill {
            background: var(--surface-color);
            border: 1px solid var(--surface-border);
            border-radius: var(--radius-md);
            padding: 0.85rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            flex: 1;
            min-width: 200px;
        }

        .metric-pill i {
            color: var(--accent-green);
        }

        .metric-pill .val {
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--text-main);
        }

        .metric-pill .lbl {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .filter-bar {
            background: var(--surface-color);
            border: 1px solid var(--surface-border);
            border-radius: var(--radius-lg);
            padding: 1rem 1.25rem;
            margin-bottom: 2rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .filter-group-left {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex: 1;
            flex-wrap: wrap;
            min-width: 280px;
        }

        .search-box-wrapper {
            position: relative;
            flex: 1 1 240px;
            max-width: 380px;
            min-width: 150px;
            display: flex;
            align-items: center;
        }

        .search-box-wrapper i,
        .search-box-wrapper svg {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            width: 15px;
            height: 15px;
            pointer-events: none;
        }

        .search-input {
            width: 100%;
            padding: 0.45rem 0.75rem 0.45rem 2.2rem;
            background: var(--bg-app);
            border: 1px solid var(--surface-border);
            border-radius: var(--radius-md);
            color: var(--text-main);
            font-size: 0.82rem;
            outline: none;
            transition: border-color 0.2s ease;
        }

        .search-input:focus {
            border-color: var(--accent-green);
        }

        .select-sort {
            padding: 0.65rem 1rem;
            background: var(--bg-app);
            border: 1px solid var(--surface-border);
            border-radius: var(--radius-md);
            color: var(--text-main);
            font-size: 0.88rem;
            outline: none;
            cursor: pointer;
            transition: border-color 0.2s ease;
        }

        .select-sort:focus {
            border-color: var(--accent-green);
        }

        .filter-group-right {
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }

        .toggle-switch-label {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
            user-select: none;
            transition: color 0.2s ease;
        }

        .toggle-switch-label:hover {
            color: var(--text-main);
        }

        .toggle-checkbox {
            appearance: none;
            width: 38px;
            height: 22px;
            background: var(--bg-app);
            border: 1px solid var(--surface-border);
            border-radius: 999px;
            position: relative;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .toggle-checkbox::before {
            content: '';
            position: absolute;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            top: 3px;
            left: 3px;
            background: var(--text-muted);
            transition: all 0.25s ease;
        }

        .toggle-checkbox:checked {
            background: var(--accent-green);
            border-color: var(--accent-green);
        }

        .toggle-checkbox:checked::before {
            transform: translateX(16px);
            background: #0f172a;
        }

        .btn-reset-filters {
            background: transparent;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.4rem 0.6rem;
            border-radius: var(--radius-sm);
            transition: all 0.2s ease;
        }

        .btn-reset-filters:hover {
            color: var(--accent-green);
            background: rgba(16, 185, 129, 0.1);
        }

        .galpones-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .galpon-card {
            background: var(--surface-color);
            border: 1px solid var(--surface-border);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            cursor: pointer;
            transition: all 0.25s ease;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 210px;
            text-decoration: none;
            color: inherit;
        }

        .galpon-card:hover {
            transform: translateY(-4px);
            border-color: var(--accent-green);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
        }

        .galpon-card.vacio {
            opacity: 0.6;
            border-style: dashed;
        }

        .galpon-card.vacio:hover {
            opacity: 0.9;
        }

        .card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .card-top h3 {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--text-main);
        }

        .status-tag {
            padding: 0.25rem 0.6rem;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-tag.activo {
            background: rgba(16, 185, 129, 0.15);
            color: var(--accent-green);
        }

        .status-tag.vacio {
            background: rgba(148, 163, 184, 0.15);
            color: var(--text-muted);
        }

        .card-stats {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-bottom: 1.25rem;
        }

        .stat-item {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
        }

        .stat-item span:first-child {
            color: var(--text-muted);
        }

        .stat-item span:last-child {
            font-weight: 700;
            color: var(--text-main);
        }

        .progress-bar-bg {
            width: 100%;
            height: 6px;
            background: var(--surface-border);
            border-radius: 999px;
            overflow: hidden;
            margin-top: 0.4rem;
        }

        .progress-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--accent-green), #059669);
            border-radius: 999px;
        }

        .card-action {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.4rem;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--accent-green);
            padding-top: 0.75rem;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .drawer-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
            z-index: 100;
        }

        .drawer-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }

        .drawer-panel {
            position: fixed;
            top: 0;
            right: 0;
            width: 380px;
            max-width: 90vw;
            height: 100vh;
            background: var(--surface-color);
            border-left: 1px solid var(--surface-border);
            box-shadow: -10px 0 30px rgba(0,0,0,0.5);
            transform: translateX(100%);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
            z-index: 101;
        }

        .drawer-overlay.active .drawer-panel {
            transform: translateX(0);
        }

        .drawer-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--surface-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .drawer-header h2 {
            font-size: 1.15rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-close {
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 0.25rem;
            border-radius: var(--radius-sm);
        }

        .btn-close:hover {
            color: var(--text-main);
        }

        .drawer-body {
            padding: 1.5rem;
            overflow-y: auto;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-group label {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .input-text {
            width: 100%;
            padding: 0.75rem 1rem;
            background: var(--bg-app);
            border: 1px solid var(--surface-border);
            border-radius: var(--radius-md);
            color: var(--text-main);
            font-size: 0.9rem;
            outline: none;
        }

        .input-text:focus {
            border-color: var(--accent-green);
        }

        .tab-buttons {
            display: flex;
            background: var(--bg-app);
            padding: 0.25rem;
            border-radius: var(--radius-md);
            border: 1px solid var(--surface-border);
        }

        .tab-btn {
            flex: 1;
            padding: 0.6rem;
            border: none;
            background: transparent;
            color: var(--text-muted);
            font-weight: 600;
            font-size: 0.85rem;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .tab-btn.active {
            background: var(--surface-color);
            color: var(--text-main);
        }

        .delete-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .delete-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 1rem;
            background: var(--bg-app);
            border: 1px solid var(--surface-border);
            border-radius: var(--radius-md);
        }

        .btn-delete-action {
            background: rgba(239, 68, 68, 0.15);
            color: var(--accent-red);
            border: 1px solid rgba(239, 68, 68, 0.3);
            padding: 0.4rem 0.75rem;
            border-radius: var(--radius-sm);
            cursor: pointer;
            font-weight: 700;
            font-size: 0.8rem;
        }

        .btn-delete-action:hover {
            background: var(--accent-red);
            color: white;
        }

        /* TOAST NOTIFICATION */
        .toast {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            background: var(--surface-color);
            border: 1px solid var(--accent-green);
            color: var(--text-main);
            padding: 0.75rem 1.5rem;
            border-radius: var(--radius-md);
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            transition: transform 0.3s ease;
            z-index: 200;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .toast.show {
            transform: translateX(-50%) translateY(0);
        }

        @media (max-width: 768px) {
            body {
                flex-direction: column-reverse;
            }

            .app-sidebar {
                width: 100%;
                height: 60px;
                flex-direction: row;
                padding: 0 1.5rem;
                border-right: none;
                border-top: 1px solid var(--surface-border);
                position: fixed;
                bottom: 0;
                left: 0;
                background-color: var(--sidebar-bg);
            }

            .brand-logo, .user-avatar {
                display: none;
            }

            .sidebar-menu {
                flex-direction: row;
                justify-content: space-around;
                width: 100%;
                gap: 0;
            }

            .nav-item.active::before {
                left: 50%;
                top: auto;
                bottom: -8px;
                transform: translateX(-50%);
                width: 20px;
                height: 4px;
                border-radius: 4px 4px 0 0;
            }

            .app-workspace {
                height: calc(100vh - 60px);
            }

            .workspace-header {
                flex-direction: column;
                align-items: stretch;
                gap: 0.85rem;
                padding: 1rem 1.25rem;
            }

            .header-title {
                justify-content: space-between;
                width: 100%;
            }

            .header-actions {
                width: 100%;
            }

            .btn-manage {
                width: 100%;
                justify-content: center;
            }

            .workspace-content {
                padding: 1rem;
            }

            .metrics-strip {
                flex-direction: column;
                gap: 0.75rem;
            }

            .filter-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-group-left {
                width: 100%;
            }

            .search-box-wrapper {
                flex: 1 1 100%;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="app-sidebar">
        <div class="brand-logo">G</div>

        <nav class="sidebar-menu">
            <div class="nav-item active" title="Galpones">
                <i data-lucide="layout-grid"></i>
            </div>
            <div class="nav-item" title="Mortalidad">
                <i data-lucide="trending-down"></i>
            </div>
            <div class="nav-item" title="Alimento">
                <i data-lucide="wheat"></i>
            </div>
            <div class="nav-item" title="Reportes">
                <i data-lucide="bar-chart-2"></i>
            </div>
        </nav>

        <div class="user-avatar">AG</div>
    </aside>

    <!-- MAIN WORKSPACE -->
    <main class="app-workspace">
        <header class="workspace-header">
            <div class="header-title">
                <h1>Galpones</h1>
                <span class="pill-badge" id="badge-total-count">0 Lotes</span>
            </div>

            <div class="header-actions">
                <button class="btn-manage" onclick="toggleDrawer('drawer-manage')">
                    <i data-lucide="plus-circle"></i>
                    <span>Gestionar Galpones</span>
                </button>
            </div>
        </header>

        <div class="workspace-content">
            <!-- KPIs SUPERIORES -->
            <div class="metrics-strip">
                <div class="metric-pill">
                    <i data-lucide="users"></i>
                    <div>
                        <div class="val" id="kpi-pollos">0</div>
                        <div class="lbl">Total Pollos</div>
                    </div>
                </div>
                <div class="metric-pill">
                    <i data-lucide="home"></i>
                    <div>
                        <div class="val" id="kpi-activos">0 / 0</div>
                        <div class="lbl">Activos / Vacíos</div>
                    </div>
                </div>
                <div class="metric-pill">
                    <i data-lucide="clock"></i>
                    <div>
                        <div class="val" id="kpi-dias">0 días</div>
                        <div class="lbl">Edad Promedio</div>
                    </div>
                </div>
            </div>

            <!-- BARRA DE FILTROS -->
            <section class="filter-bar">
                <div class="filter-group-left">
                    <div class="search-box-wrapper">
                        <i data-lucide="search"></i>
                        <input type="text" id="filter-search" class="search-input" placeholder="Buscar galpón por nombre..." oninput="aplicarFiltros()">
                    </div>

                    <select id="filter-order" class="select-sort" onchange="aplicarFiltros()">
                        <option value="nombre_asc">Ordenar: Nombre (A - Z)</option>
                        <option value="dias_desc">Más Tiempo (Días ▼)</option>
                        <option value="dias_asc">Menos Tiempo (Días ▲)</option>
                        <option value="pollos_desc">Mayor Cantidad Pollos ▼</option>
                        <option value="pollos_asc">Menor Cantidad Pollos ▲</option>
                    </select>
                </div>

                <div class="filter-group-right">
                    <label class="toggle-switch-label">
                        <input type="checkbox" id="filter-hide-empty" class="toggle-checkbox" onchange="aplicarFiltros()">
                        <span>Ocultar Vacíos</span>
                    </label>

                    <button class="btn-reset-filters" onclick="resetearFiltros()" title="Restablecer Filtros">
                        <i data-lucide="rotate-ccw" style="width: 14px; height: 14px;"></i>
                        <span>Limpiar</span>
                    </button>
                </div>
            </section>

            <!-- GRID DE GALPONES -->
            <div class="galpones-grid" id="grid-galpones">
                <!-- Tarjetas cargadas dinámicamente -->
            </div>
        </div>
    </main>

    <!-- DRAWER: CREAR Y ELIMINAR GALPÓN -->
    <div class="drawer-overlay" id="drawer-manage" onclick="toggleDrawer('drawer-manage')">
        <div class="drawer-panel" onclick="event.stopPropagation()">
            <div class="drawer-header">
                <h2><i data-lucide="settings-2"></i> Gestión de Galpones</h2>
                <button class="btn-close" onclick="toggleDrawer('drawer-manage')"><i data-lucide="x"></i></button>
            </div>
            <div class="drawer-body">
                <div class="tab-buttons">
                    <button class="tab-btn active" id="tab-add" onclick="switchTab('add')">Crear Nuevo</button>
                    <button class="tab-btn" id="tab-del" onclick="switchTab('del')">Eliminar Galpón</button>
                </div>

                <!-- SECCIÓN CREAR -->
                <div id="section-add" class="form-group" style="gap: 1.25rem;">
                    <div class="form-group">
                        <label>Nombre del Galpón</label>
                        <input type="text" id="add-nombre" class="input-text" placeholder="Ej: Galpón 07 - Sur">
                    </div>
                    <div class="form-group">
                        <label>Capacidad</label>
                        <input type="number" id="add-pollos" class="input-text" placeholder="Ej: 100">
                    </div>
                    <div class="form-group">
                        <label>Fecha de creación</label>
                        <input type="date" id="add-fecha" class="input-text">
                    </div>
                    <button class="btn-manage" style="width: 100%; justify-content: center; margin-top: 1rem;" onclick="crearGalponBackend()">
                        Guardar Galpón
                    </button>
                </div>

                <!-- SECCIÓN ELIMINAR -->
                <div id="section-del" class="form-group" style="display: none;">
                    <label>Selecciona para eliminar:</label>
                    <div class="delete-list" id="delete-list-container">
                        <!-- Lista dinámica -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TOAST NOTIFICATION -->
    <div class="toast" id="app-toast">
        <i data-lucide="check-circle" style="color: var(--accent-green);"></i>
        <span id="toast-msg">Notificación</span>
    </div>

    <script>
        let galponesGlobal = [];
        let statsGlobal = {};
        const MAX_CICLO_DIAS = 45;

        document.addEventListener('DOMContentLoaded', () => {
            obtenerDatosBackend();
        });

        async function obtenerDatosBackend() {
            try {
                const response = await fetch('./Back/api_galpones.php?accion=obtener');
                const data = await response.json();

                if (data.success) {
                    galponesGlobal = data.galpones;
                    statsGlobal = data.stats;
                    
                    actualizarKPIsVisuales(statsGlobal);
                    aplicarFiltros();
                    renderDeleteList();
                } else {
                    showToast('Error al cargar datos de la base de datos');
                }
            } catch (error) {
                console.error('Error de red:', error);
                showToast('Error de conexión con la API');
            }
        }

        function renderGrid(lista = galponesGlobal) {
            const gridGalpones = document.getElementById('grid-galpones');
            gridGalpones.innerHTML = '';
            
            if (lista.length === 0) {
                gridGalpones.innerHTML = `
                    <div style="grid-column: 1/-1; text-align: center; padding: 4rem 1rem; color: var(--text-muted);">
                        <i data-lucide="inbox" style="width: 48px; height: 48px; margin-bottom: 0.5rem; opacity: 0.5;"></i>
                        <p>No hay galpones que coincidan con la búsqueda.</p>
                    </div>
                `;
                lucide.createIcons();
                return;
            }

            lista.forEach(g => {
                const esVacio = (g.estado === 'vacio' || Number(g.cantidad_pollos) === 0);
                const dias = Number(g.dias) || 0;
                const porcentaje = Math.min(Math.round((dias / MAX_CICLO_DIAS) * 100), 100);
                const cantidadAves = Number(g.cantidad_pollos) || 0;

                const cardHtml = `
                    <a href="galpon.php?id=${g.id}" class="galpon-card ${esVacio ? 'vacio' : ''}">
                        <div class="card-top">
                            <h3>${escapeHtml(g.nombre)}</h3>
                            <span class="status-tag ${esVacio ? 'vacio' : 'activo'}">
                                ${esVacio ? 'Vacío' : 'Activo'}
                            </span>
                        </div>

                        <div class="card-stats">
                            <div class="stat-item">
                                <span>Aves en Galpón</span>
                                <span>${esVacio ? '0' : cantidadAves.toLocaleString('es-ES')}</span>
                            </div>
                            <div class="stat-item">
                                <span>Edad / Tiempo</span>
                                <span>${esVacio ? '-' : dias + ' días'}</span>
                            </div>

                            ${!esVacio ? `
                                <div style="margin-top: 0.25rem;">
                                    <div class="stat-item" style="font-size: 0.75rem;">
                                        <span style="color: var(--text-muted)">Avance de Ciclo</span>
                                        <span>${porcentaje}%</span>
                                    </div>
                                    <div class="progress-bar-bg">
                                        <div class="progress-bar-fill" style="width: ${porcentaje}%"></div>
                                    </div>
                                </div>
                            ` : ''}
                        </div>

                        <div class="card-action">
                            <span>Ingresar al Galpón</span>
                            <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
                        </div>
                    </a>
                `;
                gridGalpones.insertAdjacentHTML('beforeend', cardHtml);
            });

            lucide.createIcons();
        }

        function actualizarKPIsVisuales(stats) {
            document.getElementById('kpi-pollos').textContent = Number(stats.total_pollos).toLocaleString('es-ES');
            document.getElementById('kpi-activos').textContent = `${stats.galpones_activos} / ${stats.total_galpones - stats.galpones_activos}`;
            document.getElementById('kpi-dias').textContent = `${stats.promedio_dias} días`;
            document.getElementById('badge-total-count').textContent = `${stats.total_galpones} Galpones Total`;
        }

        function aplicarFiltros() {
            const searchVal = document.getElementById('filter-search').value.toLowerCase().trim();
            const orderVal = document.getElementById('filter-order').value;
            const hideEmpty = document.getElementById('filter-hide-empty').checked;

            let resultado = galponesGlobal.filter(g => {
                const matchName = g.nombre.toLowerCase().includes(searchVal);
                const esVacio = (g.estado === 'vacio' || Number(g.cantidad_pollos) === 0);
                const matchEmpty = hideEmpty ? (!esVacio) : true;
                return matchName && matchEmpty;
            });

            resultado.sort((a, b) => {
                if (orderVal === 'dias_desc') return Number(b.dias) - Number(a.dias);
                if (orderVal === 'dias_asc') return Number(a.dias) - Number(b.dias);
                if (orderVal === 'pollos_desc') return Number(b.cantidad_pollos) - Number(a.cantidad_pollos);
                if (orderVal === 'pollos_asc') return Number(a.cantidad_pollos) - Number(b.cantidad_pollos);
                return a.nombre.localeCompare(b.nombre);
            });

            renderGrid(resultado);
        }

        function resetearFiltros() {
            document.getElementById('filter-search').value = '';
            document.getElementById('filter-order').value = 'nombre_asc';
            document.getElementById('filter-hide-empty').checked = false;
            aplicarFiltros();
        }

        // CREAR GALPÓN EN EL BACKEND
        async function crearGalponBackend() {
            const nombre = document.getElementById('add-nombre').value.trim();
            const capacidad = document.getElementById('add-pollos').value;
            const fecha = document.getElementById('add-fecha').value;

            if (!nombre) {
                showToast('Por favor escribe el nombre del galpón');
                return;
            }

            const formData = new URLSearchParams();
            formData.append('nombre', nombre);
            formData.append('capacidad', capacidad || 0);
            formData.append('fecha_creacion', fecha || 0);

            try {
                const response = await fetch('./Back/api_galpones.php?accion=crear', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: formData.toString()
                });
                const data = await response.json();

                if (data.success) {
                    document.getElementById('add-nombre').value = '';
                    document.getElementById('add-pollos').value = '';
                    document.getElementById('add-fecha').value = '';
                    toggleDrawer('drawer-manage');
                    showToast(`¡${nombre} creado con éxito!`);
                    obtenerDatosBackend();
                } else {
                    showToast('Error: ' + data.error);
                }
            } catch (error) {
                showToast('Error de conexión con el servidor');
            }
        }

        function renderDeleteList() {
            const container = document.getElementById('delete-list-container');
            container.innerHTML = '';
            
            if (galponesGlobal.length === 0) {
                container.innerHTML = '<p style="color:var(--text-muted); font-size:0.85rem;">No hay galpones registrados.</p>';
                return;
            }

            galponesGlobal.forEach(g => {
                const item = `
                    <div class="delete-item">
                        <div>
                            <div style="font-weight: 700; font-size: 0.9rem;">${escapeHtml(g.nombre)}</div>
                            <div style="font-size: 0.75rem; color: var(--text-muted);">${g.cantidad_pollos} aves</div>
                        </div>
                        <button class="btn-delete-action" onclick="eliminarGalponBackend(${g.id})">
                            Eliminar
                        </button>
                    </div>
                `;
                container.insertAdjacentHTML('beforeend', item);
            });
        }

        async function eliminarGalponBackend(id) {
            if (!confirm('¿Estás seguro de eliminar este galpón?')) return;

            const formData = new URLSearchParams();
            formData.append('id', id);

            try {
                const response = await fetch('./Back/api_galpones.php?accion=eliminar', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: formData.toString()
                });
                const data = await response.json();

                if (data.success) {
                    showToast('Galpón eliminado correctamente');
                    obtenerDatosBackend();
                    toggleDrawer('drawer-manage');
                } else {
                    showToast('Error al eliminar');
                }
            } catch (error) {
                showToast('Error de red');
            }
        }

        function switchTab(tab) {
            document.getElementById('tab-add').classList.toggle('active', tab === 'add');
            document.getElementById('tab-del').classList.toggle('active', tab === 'del');

            document.getElementById('section-add').style.display = tab === 'add' ? 'flex' : 'none';
            document.getElementById('section-del').style.display = tab === 'del' ? 'flex' : 'none';
        }

        function toggleDrawer(id) {
            document.getElementById(id).classList.toggle('active');
        }

        function showToast(msg) {
            const toast = document.getElementById('app-toast');
            document.getElementById('toast-msg').textContent = msg;
            toast.classList.add('show');
            setTimeout(() => { toast.classList.remove('show'); }, 3000);
        }

        function escapeHtml(text) {
            const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
            return text.replace(/[&<>"']/g, m => map[m]);
        }
    </script>
</body>
</html>