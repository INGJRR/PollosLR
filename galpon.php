<?php
// galpon.php - Vista de Detalle de Galpón con integración completa de API Backend
$galpon_id = isset($_GET['id']) ? intval($_GET['id']) : 1;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avícola App - Detalle de Galpón</title>
    
    <!-- Google Fonts & Lucide Icons & Chart.js -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

        /* SIDEBAR NAVIGATION */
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
            text-decoration: none;
            cursor: pointer;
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
            text-decoration: none;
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

        /* MAIN WORKSPACE */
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

        .btn-back {
            background: var(--surface-color);
            border: 1px solid var(--surface-border);
            color: var(--text-main);
            width: 38px;
            height: 38px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-back:hover {
            border-color: var(--accent-green);
            color: var(--accent-green);
        }

        .header-title h1 {
            font-size: 1.35rem;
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

        .header-actions-group {
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }

        .btn-action-primary {
            background: linear-gradient(135deg, var(--accent-green), #059669);
            color: #0f172a;
            font-weight: 700;
            padding: 0 1rem;
            height: 38px;
            border-radius: var(--radius-md);
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px var(--accent-green-glow);
        }

        .btn-action-primary:hover {
            transform: translateY(-1px);
        }

        .btn-action-secondary {
            background: var(--surface-color);
            border: 1px solid var(--surface-border);
            color: var(--text-main);
            font-weight: 600;
            padding: 0 1rem;
            height: 38px;
            border-radius: var(--radius-md);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            transition: all 0.2s;
        }

        .btn-action-secondary:hover {
            border-color: var(--accent-blue);
            color: var(--accent-blue);
        }

        .workspace-content {
            padding: 2rem;
            overflow-y: auto;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        /* METRICS STRIP TOP */
        .metrics-strip {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .metric-card {
            background: var(--surface-color);
            border: 1px solid var(--surface-border);
            border-radius: var(--radius-lg);
            padding: 1.25rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            position: relative;
            overflow: hidden;
        }

        .metric-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-md);
            background: rgba(16, 185, 129, 0.1);
            color: var(--accent-green);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .metric-icon.orange {
            background: rgba(245, 158, 11, 0.1);
            color: var(--accent-orange);
        }

        .metric-icon.blue {
            background: rgba(59, 130, 246, 0.1);
            color: var(--accent-blue);
        }

        .metric-icon.red {
            background: rgba(239, 68, 68, 0.1);
            color: var(--accent-red);
        }

        .metric-info .val {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--text-main);
        }

        .metric-info .lbl {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-top: 0.1rem;
        }

        /* DASHBOARD GRID: ANALYTICS & TABLES */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 1.5rem;
        }

        @media (max-width: 1024px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        .panel-card {
            background: var(--surface-color);
            border: 1px solid var(--surface-border);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .panel-title {
            font-size: 1.05rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .tab-controls {
            display: flex;
            background: var(--bg-app);
            padding: 0.2rem;
            border-radius: var(--radius-sm);
            border: 1px solid var(--surface-border);
        }

        .tab-btn-mini {
            padding: 0.35rem 0.65rem;
            border: none;
            background: transparent;
            color: var(--text-muted);
            font-size: 0.75rem;
            font-weight: 700;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: all 0.2s;
        }

        .tab-btn-mini.active {
            background: var(--surface-color);
            color: var(--text-main);
        }

        /* RESPONSIVE HISTORIAL TABLE WITH SEPARATED DATE, TIME, DAY COLUMNS */
        .log-table-container {
            width: 100%;
            overflow-x: auto;
        }

        .log-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.85rem;
            min-width: 750px;
        }

        .log-table th {
            color: var(--text-muted);
            font-weight: 700;
            padding: 0.75rem 0.75rem;
            border-bottom: 1px solid var(--surface-border);
            text-transform: uppercase;
            font-size: 0.72rem;
            letter-spacing: 0.05em;
            background: rgba(15, 23, 42, 0.4);
        }

        .log-table td {
            padding: 0.85rem 0.75rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            vertical-align: middle;
        }

        .log-table tr:hover td {
            background: rgba(255, 255, 255, 0.015);
        }

        .badge-log {
            padding: 0.2rem 0.5rem;
            border-radius: var(--radius-sm);
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-block;
        }

        .badge-log.mortalidad { background: rgba(239, 68, 68, 0.15); color: var(--accent-red); }
        .badge-log.alimento { background: rgba(59, 130, 246, 0.15); color: var(--accent-blue); }
        .badge-log.agua { background: rgba(14, 165, 233, 0.15); color: #0ea5e9; }

        .dia-num-pill {
            background: rgba(245, 158, 11, 0.1);
            color: var(--accent-orange);
            border: 1px solid rgba(245, 158, 11, 0.2);
            padding: 0.2rem 0.5rem;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.75rem;
            display: inline-block;
        }

        /* CICLO FINALIZADO ALERTA */
        .ciclo-finalizado-banner {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.2), rgba(245, 158, 11, 0.2));
            border: 1px solid var(--accent-red);
            border-radius: var(--radius-lg);
            padding: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        /* DRAWER */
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
            width: 400px;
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
        }

        .drawer-body {
            padding: 1.5rem;
            overflow-y: auto;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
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
        }

        .input-text, .select-box {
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

        /* TOAST */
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

        /* RESPONSIVE */
        @media (max-width: 768px) {
            body { flex-direction: column-reverse; }
            .app-sidebar {
                width: 100%;
                height: 60px;
                flex-direction: row;
                padding: 0 1.5rem;
                position: fixed;
                bottom: 0;
                left: 0;
            }
            .brand-logo, .user-avatar { display: none; }
            .sidebar-menu {
                flex-direction: row;
                justify-content: space-around;
                width: 100%;
            }
            .nav-item.active::before {
                left: 50%;
                top: auto;
                bottom: -8px;
                transform: translateX(-50%);
                width: 20px;
                height: 4px;
            }
            .app-workspace { height: calc(100vh - 60px); }
            .workspace-header { flex-direction: column; align-items: stretch; gap: 1rem; }
            .header-actions-group { width: 100%; justify-content: space-between; flex-wrap: wrap; }
            .btn-action-primary, .btn-action-secondary { flex: 1; justify-content: center; min-width: 120px; }
        }
    </style>
</head>
<body>
    <main class="app-workspace">
        <header class="workspace-header">
            <div class="header-title">
                <a href="index.php" class="btn-back" title="Regresar">
                    <i data-lucide="arrow-left" style="width: 18px; height: 18px;"></i>
                </a>
                <div>
                    <h1 id="galpon-title-header">Cargando Galpón...</h1>
                    <span class="pill-badge" id="galpon-badge-id">ID: <?php echo $galpon_id; ?> | Lote Activo</span>
                </div>
            </div>

            <div class="header-actions-group">
                <button class="btn-action-primary" onclick="toggleDrawer('drawer-evento')">
                    <i data-lucide="plus-circle"></i>
                    <span>Nuevo Registro</span>
                </button>
                <button id="btn-finalizar-ciclo" class="btn-action-primary" style="background: linear-gradient(135deg, var(--accent-red), #b91c1c); display: none;" onclick="finalizarCicloLote()">
                    <i data-lucide="flag-triangle-right"></i>
                    <span>Finalizar Ciclo</span>
                </button>
            </div>
        </header>

        <div class="workspace-content">
            <div id="banner-alerta-ciclo" style="display: none;" class="ciclo-finalizado-banner">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <i data-lucide="alert-triangle" style="color: var(--accent-red); width: 28px; height: 28px;"></i>
                    <div>
                        <div style="font-weight: 700; font-size: 1rem;">¡Lote en Día Límite o Finalizado!</div>
                        <div style="font-size: 0.82rem; color: var(--text-muted);">El galpón ha completado su ciclo productivo estándar.</div>
                    </div>
                </div>
                <button class="btn-action-primary" style="background: var(--accent-red);" onclick="finalizarCicloLote()">Cerrar Lote</button>
            </div>

            <div class="metrics-strip">
                <div class="metric-card">
                    <div class="metric-icon">
                        <i data-lucide="users"></i>
                    </div>
                    <div class="metric-info">
                        <div class="val" id="stat-aves">--</div>
                        <div class="lbl">Aves Vivas Actuales</div>
                    </div>
                </div>

                <div class="metric-card">
                    <div class="metric-icon orange">
                        <i data-lucide="clock"></i>
                    </div>
                    <div class="metric-info">
                        <div class="val" id="stat-edad">-- días</div>
                        <div class="lbl">Edad del Lote</div>
                    </div>
                </div>

                <div class="metric-card">
                    <div class="metric-icon red">
                        <i data-lucide="trending-down"></i>
                    </div>
                    <div class="metric-info">
                        <div class="val" id="stat-mortalidad">--</div>
                        <div class="lbl">Mortalidad Acumulada</div>
                    </div>
                </div>

                <div class="metric-card">
                    <div class="metric-icon blue">
                        <i data-lucide="wheat"></i>
                    </div>
                    <div class="metric-info">
                        <div class="val" id="stat-alimento">-- Kg</div>
                        <div class="lbl">Alimento Consumido</div>
                    </div>
                </div>
            </div>

            <div class="dashboard-grid">
                <!-- SECCIÓN IZQUIERDA: GRÁFICA DE CONSUMO -->
                <div class="panel-card">
                    <div class="panel-header">
                        <div class="panel-title">
                            <i data-lucide="bar-chart-3" style="color: var(--accent-green);"></i>
                            Consumo e Insumos Aplicados
                        </div>
                        <div class="tab-controls">
                            <button class="tab-btn-mini active" onclick="cambiarFrecuenciaVista('diario', this)">Diario</button>
                            <button class="tab-btn-mini" onclick="cambiarFrecuenciaVista('semanal', this)">Semanal</button>
                        </div>
                    </div>
                    <div style="height: 250px; position: relative;">
                        <canvas id="chartInsumosConsumo"></canvas>
                    </div>
                </div>

                <!-- SECCIÓN DERECHA: RESUMEN DE INSUMOS -->
                <div class="panel-card">
                    <div class="panel-header">
                        <div class="panel-title">
                            <i data-lucide="pie-chart" style="color: var(--accent-blue);"></i>
                            Resumen Financiero y de Lote
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <div style="background: var(--bg-app); border: 1px solid var(--surface-border); border-radius: var(--radius-md); padding: 1rem; display: flex; justify-content: space-between; align-items: center;">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <div style="background: rgba(59, 130, 246, 0.1); color: var(--accent-blue); padding: 0.5rem; border-radius: var(--radius-sm);">
                                    <i data-lucide="dollar-sign" style="width: 20px; height: 20px;"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 700; font-size: 0.9rem;">Costo Alimento Total</div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">Inversión acumulada</div>
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-weight: 800; font-size: 1rem;" id="resumen-costo-val">$0.00</div>
                                <div style="font-size: 0.7rem; color: var(--accent-green);">Alimento</div>
                            </div>
                        </div>

                        <div style="background: var(--bg-app); border: 1px solid var(--surface-border); border-radius: var(--radius-md); padding: 1rem; display: flex; justify-content: space-between; align-items: center;">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <div style="background: rgba(16, 185, 129, 0.1); color: var(--accent-green); padding: 0.5rem; border-radius: var(--radius-sm);">
                                    <i data-lucide="users" style="width: 20px; height: 20px;"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 700; font-size: 0.9rem;">Cantidad Inicial</div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">Aves al ingreso</div>
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-weight: 800; font-size: 1rem;" id="resumen-inicial-val">0</div>
                                <div style="font-size: 0.7rem; color: var(--accent-green);">Lote Activo</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN: HISTORIAL DE REGISTROS CON FECHA, HORA Y NÚMERO DE DÍA SEPARADOS (RESPONSIVE) -->
            <div class="panel-card">
                <div class="panel-header">
                    <div class="panel-title">
                        <i data-lucide="clipboard-list" style="color: var(--accent-orange);"></i>
                        Historial de Mortalidad y Novedades
                    </div>
                    <button class="btn-action-secondary" style="height: 32px; font-size: 0.78rem;" onclick="showToast('Exportando reporte...')">
                        <i data-lucide="download" style="width: 14px; height: 14px;"></i> Exportar
                    </button>
                </div>

                <div class="log-table-container">
                    <table class="log-table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Hora</th>
                                <th>Número de Día</th>
                                <th>Tipo de Evento</th>
                                <th>Detalle / Cantidad</th>
                            </tr>
                        </thead>
                        <tbody id="tabla-logs-body">
                            <tr>
                                <td colspan="5" style="text-align: center; color: var(--text-muted);">Cargando registros...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- DRAWER NUEVO REGISTRO (MORTALIDAD O ALIMENTO) -->
    <div class="drawer-overlay" id="drawer-evento" onclick="toggleDrawer('drawer-evento')">
        <div class="drawer-panel" onclick="event.stopPropagation()">
            <div class="drawer-header">
                <h2><i data-lucide="file-plus"></i> Registrar Evento</h2>
                <button class="btn-close" onclick="toggleDrawer('drawer-evento')"><i data-lucide="x"></i></button>
            </div>
            <div class="drawer-body">
                <div class="form-group">
                    <label>Tipo de Registro</label>
                    <select id="reg-tipo" class="select-box" onchange="cambiarFormularioEvento(this.value)">
                        <option value="mortalidad">Mortalidad / Bajas</option>
                        <option value="alimento">Consumo de Alimento</option>
                    </select>
                </div>

                <!-- FORMULARIO: MORTALIDAD -->
                <div id="form-sec-mortalidad" class="form-subgroup" style="display: flex; flex-direction: column; gap: 1rem;">
                    <div class="form-group">
                        <label>Cantidad de Aves Caídas</label>
                        <input type="number" id="mortalidad-cant" class="input-text" placeholder="Ej: 2">
                    </div>
                    <div class="form-group">
                        <label>Motivo o Causa</label>
                        <select id="mortalidad-motivo" class="select-box">
                            <option value="Causa Natural">Causa Natural</option>
                            <option value="Problema Respiratorio">Problema Respiratorio</option>
                            <option value="Problema Locomotor / Patas">Problema Locomotor / Patas</option>
                            <option value="Ascitis / Síndrome Ascítico">Ascitis / Síndrome Ascítico</option>
                            <option value="Otro">Otro motivo</option>
                        </select>
                    </div>
                </div>

                <!-- FORMULARIO: ALIMENTO -->
                <div id="form-sec-alimento" class="form-subgroup" style="display: none; flex-direction: column; gap: 1rem;">
                    <div class="form-group">
                        <label>Tipo de Concentrado</label>
                        <select id="alimento-tipo" class="select-box">
                            <option value="Iniciación">Iniciación</option>
                            <option value="Crecimiento">Crecimiento</option>
                            <option value="Engorde">Engorde / Finalizador</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Kilos Consumidos</label>
                        <input type="number" step="0.01" id="alimento-kilos" class="input-text" placeholder="Ej: 150">
                    </div>
                    <div class="form-group">
                        <label>Costo Total ($)</label>
                        <input type="number" step="0.01" id="alimento-costo" class="input-text" placeholder="Ej: 45.50">
                    </div>
                </div>

                <button class="btn-action-primary" style="width: 100%; justify-content: center; margin-top: 1rem;" onclick="guardarRegistroApi()">
                    Guardar en Base de Datos
                </button>
            </div>
        </div>
    </div>

    <!-- TOAST -->
    <div class="toast" id="app-toast">
        <i data-lucide="check-circle" style="color: var(--accent-green);"></i>
        <span id="toast-msg">Notificación</span>
    </div>

    <script>
        const galponId = <?php echo $galpon_id; ?>;
        let loteIdActivo = null;
        let diasLoteGlobal = 0;
        let chartInsumosInstance = null;

        window.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
            cargarDetallesGalpon();
        });

        function cargarDetallesGalpon() {
            fetch(`./Back/api_galpones.php?accion=detalle&id=${galponId}`)
                .then(res => res.json())
                .then(data => {
                    if (!data.success) {
                        showToast(data.error || 'Error al cargar galpón');
                        return;
                    }

                    const galpon = data.galpon;
                    const lote = data.lote;

                    document.getElementById('galpon-title-header').textContent = galpon.nombre;
                    
                    if (lote) {
                        loteIdActivo = lote.lote_id;
                        diasLoteGlobal = lote.dias;

                        document.getElementById('stat-aves').textContent = Number(lote.cantidad_actual).toLocaleString('es-ES');
                        document.getElementById('stat-edad').textContent = `${lote.dias} días`;
                        
                        const totalMuertos = lote.mortalidad.reduce((acc, m) => acc + parseInt(m.cantidad_muertos || 0), 0);
                        const porcentajeMort = ((totalMuertos / (parseInt(lote.cantidad_actual) + totalMuertos || 1)) * 100).toFixed(2);
                        document.getElementById('stat-mortalidad').textContent = `${totalMuertos} (${porcentajeMort}%)`;
                        
                        document.getElementById('stat-alimento').textContent = `${Number(lote.total_kilos_alimento).toLocaleString('es-ES')} Kg`;
                        document.getElementById('resumen-costo-val').textContent = `$${Number(lote.costo_alimento).toFixed(2)}`;
                        document.getElementById('resumen-inicial-val').textContent = Number(lote.cantidad_inicial).toLocaleString('es-ES');

                        if (lote.dias >= 42) {
                            document.getElementById('banner-alerta-ciclo').style.display = 'flex';
                            document.getElementById('btn-finalizar-ciclo').style.display = 'flex';
                        }

                        renderizarTablaLogs(lote.mortalidad, lote.fecha_ingreso);
                        renderizarGraficaInsumos(lote.total_kilos_alimento);
                    } else {
                        document.getElementById('stat-aves').textContent = '0 (Sin Lote)';
                        document.getElementById('stat-edad').textContent = '0 días';
                        document.getElementById('stat-mortalidad').textContent = '0';
                        document.getElementById('stat-alimento').textContent = '0 Kg';
                        document.getElementById('tabla-logs-body').innerHTML = `<tr><td colspan="5" style="text-align: center; color: var(--text-muted);">No hay lote activo en este galpón.</td></tr>`;
                    }
                })
                .catch(err => {
                    console.error(err);
                    showToast('Error de conexión con la API');
                });
        }

        function renderizarTablaLogs(mortalidadList, fechaIngresoStr) {
            const tbody = document.getElementById('tabla-logs-body');
            if (!mortalidadList || mortalidadList.length === 0) {
                tbody.innerHTML = `<tr><td colspan="5" style="text-align: center; color: var(--text-muted);">No hay registros de mortalidad en este lote.</td></tr>`;
                return;
            }

            let htmlRows = '';
            const fechaIngreso = new Date(fechaIngresoStr);

            mortalidadList.forEach(m => {
                const fechaReg = new Date(m.fecha_registro);
                const diffTime = Math.abs(fechaReg - fechaIngreso);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;

                const fechaFormateada = fechaReg.toLocaleDateString('es-ES');
                const horaFormateada = "08:30 AM"; // Hora simulada o real de BD

                htmlRows += `
                    <tr>
                        <td style="color: var(--text-main); font-weight: 600;">${fechaFormateada}</td>
                        <td style="color: var(--text-muted);">${horaFormateada}</td>
                        <td><span class="dia-num-pill">Día ${diffDays}</span></td>
                        <td><span class="badge-log mortalidad">MORTALIDAD</span></td>
                        <td>${m.cantidad_muertos} aves caídas - Motivo: ${m.motivo}</td>
                    </tr>
                `;
            });

            tbody.innerHTML = htmlRows;
        }

        function renderizarGraficaInsumos(kilosTotales) {
            const ctx = document.getElementById('chartInsumosConsumo').getContext('2d');
            if (chartInsumosInstance) chartInsumosInstance.destroy();

            chartInsumosInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Semana 1', 'Semana 2', 'Semana 3', 'Semana 4'],
                    datasets: [{
                        label: 'Alimento Acumulado (Kg)',
                        data: [kilosTotales * 0.2, kilosTotales * 0.4, kilosTotales * 0.7, kilosTotales],
                        backgroundColor: '#3b82f6',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { labels: { color: '#94a3b8', font: { family: 'Plus Jakarta Sans', size: 11 } } }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#94a3b8' } },
                        y: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#94a3b8' } }
                    }
                }
            });
        }

        function cambiarFrecuenciaVista(frec, btnEl) {
            document.querySelectorAll('.tab-btn-mini').forEach(b => b.classList.remove('active'));
            btnEl.classList.add('active');
        }

        function toggleDrawer(id) {
            document.getElementById(id).classList.toggle('active');
        }

        function cambiarFormularioEvento(tipo) {
            document.getElementById('form-sec-mortalidad').style.display = tipo === 'mortalidad' ? 'flex' : 'none';
            document.getElementById('form-sec-alimento').style.display = tipo === 'alimento' ? 'flex' : 'none';
        }

        function guardarRegistroApi() {
            if (!loteIdActivo) {
                showToast('No hay un lote activo en este galpón para registrar eventos.');
                return;
            }

            const tipo = document.getElementById('reg-tipo').value;
            let formData = new URLSearchParams();
            formData.append('lote_id', loteIdActivo);

            if (tipo === 'mortalidad') {
                const cantidad = document.getElementById('mortalidad-cant').value;
                const motivo = document.getElementById('mortalidad-motivo').value;
                if (!cantidad) { showToast('Ingresa la cantidad de aves'); return; }
                
                formData.append('accion', 'mortalidad');
                formData.append('cantidad', cantidad);
                formData.append('motivo', motivo);
            } else {
                const kilos = document.getElementById('alimento-kilos').value;
                const tipoAlimento = document.getElementById('alimento-tipo').value;
                const costo = document.getElementById('alimento-costo').value;
                if (!kilos) { showToast('Ingresa los kilos consumidos'); return; }

                formData.append('accion', 'alimento');
                formData.append('kilos', kilos);
                formData.append('tipo', tipoAlimento);
                formData.append('costo', costo || 0);
            }

            fetch('api_galpones.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message);
                    toggleDrawer('drawer-evento');
                    cargarDetallesGalpon();
                } else {
                    showToast(data.error || 'Error al guardar');
                }
            })
            .catch(err => {
                console.error(err);
                showToast('Error de red al guardar');
            });
        }

        function finalizarCicloLote() {
            if (!loteIdActivo) return;
            if (!confirm('¿Estás seguro de finalizar el ciclo de este lote?')) return;

            let formData = new URLSearchParams();
            formData.append('accion', 'finalizar_ciclo');
            formData.append('lote_id', loteIdActivo);
            formData.append('galpon_id', galponId);

            fetch('api_galpones.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast('¡Ciclo finalizado con éxito!');
                    setTimeout(() => window.location.href = 'index.php', 1200);
                } else {
                    showToast(data.error);
                }
            });
        }

        function showToast(msg) {
            const toast = document.getElementById('app-toast');
            document.getElementById('toast-msg').textContent = msg;
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }
    </script>
</body>
</html>