<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S.C.A.T -</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --secondary: #0f172a;
            --accent: #e11d48;
            --bg-body: #f1f5f9;
            --sidebar-bg: #0f172a;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --success: #10b981;
            --warning: #f59e0b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* SCROLLBAR */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-body);
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* ==================== LOGIN SPLIT SCREEN ==================== */
        #login-screen {
            display: flex;
            width: 100vw;
            height: 100vh;
            background: #ffffff;
            overflow: hidden;
        }

        .login-split-container {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            width: 100%;
            height: 100%;
        }

        @media (max-width: 900px) {
            .login-split-container {
                grid-template-columns: 1fr;
            }

            .login-right-panel {
                display: none;
            }
        }

        .login-left-panel {
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px 60px;
            overflow-y: auto;
            position: relative;
        }

        .login-right-panel {
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.92) 0%, rgba(30, 27, 75, 0.95) 50%, rgba(49, 16, 66, 0.95) 100%),
                url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=2000&auto=format&fit=crop') center/cover;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            padding: 60px;
            color: white;
            position: relative;
            text-align: center;
        }

        .text-logo-login {
            font-size: 42px;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -2px;
            margin-bottom: 2px;
            line-height: 1;
        }

        .input-group {
            position: relative;
            margin-bottom: 20px;
            text-align: left;
        }

        .input-group i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        .input-group input {
            width: 100%;
            padding: 14px 16px 14px 45px;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            outline: none;
            transition: all 0.3s;
            font-size: 14px;
            background: #f8fafc;
        }

        .input-group input:focus {
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        .btn-primary {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
        }

        /* ==================== DASHBOARD LAYOUT ==================== */
        #app-screen {
            display: none;
            min-height: 100vh;
        }

        .layout-container {
            display: flex;
            min-height: 100vh;
        }

        /* BARRA LATERAL */
        aside {
            width: 280px;
            background-color: var(--sidebar-bg);
            color: white;
            display: flex;
            flex-direction: column;
            padding: 25px 20px;
            flex-shrink: 0;
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.1);
            z-index: 10;
        }

        .sidebar-brand {
            background: rgba(255, 255, 255, 0.05);
            padding: 20px 15px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 40px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .text-logo-sidebar {
            font-size: 32px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -1px;
            margin: 0;
            line-height: 1;
        }

        .sidebar-menu {
            list-style: none;
            flex: 1;
        }

        .sidebar-menu li {
            margin-bottom: 8px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 15px;
            color: #cbd5e1;
            text-decoration: none;
            padding: 14px 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu li.active a {
            background-color: var(--primary);
            color: white;
        }

        .user-footer {
            background: rgba(255, 255, 255, 0.05);
            padding: 15px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary), #8b5cf6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* CONTENIDO PRINCIPAL */
        main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* TOPBAR */
        header {
            background: var(--card-bg);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            z-index: 5;
        }

        .header-search {
            position: relative;
            width: 300px;
        }

        .header-search input {
            width: 100%;
            padding: 10px 15px 10px 40px;
            border-radius: 20px;
            border: 1px solid var(--border-color);
            background: #f8fafc;
            outline: none;
        }

        .header-search i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .icon-btn {
            background: none;
            border: none;
            font-size: 20px;
            color: var(--text-muted);
            cursor: pointer;
            position: relative;
            transition: color 0.3s;
        }

        .icon-btn:hover {
            color: var(--primary);
        }

        .notification-dot {
            position: absolute;
            top: 0;
            right: -2px;
            width: 10px;
            height: 10px;
            background: var(--accent);
            border-radius: 50%;
            border: 2px solid white;
        }

        /* AREA DE CONTENIDO */
        .content-area {
            padding: 40px;
            overflow-y: auto;
            flex: 1;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--secondary);
            margin-bottom: 5px;
        }

        /* MÉTRICAS */
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        .metric-card {
            background: var(--card-bg);
            padding: 24px;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            display: flex;
            align-items: center;
            gap: 20px;
            border: 1px solid rgba(226, 232, 240, 0.8);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .metric-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .metric-icon {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        /* TABLAS */
        .table-container {
            background: var(--card-bg);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .table-header {
            padding: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
            background: #fcfcfc;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: #f8fafc;
            padding: 16px 24px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 18px 24px;
            border-top: 1px solid var(--border-color);
            font-size: 14px;
            vertical-align: middle;
        }

        tbody tr {
            transition: background 0.2s;
        }

        tbody tr:hover {
            background-color: #f1f5f9;
            cursor: default;
        }

        /* COMPONENTES UI */
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .badge-success {
            background: #dcfce7;
            color: #15803d;
        }

        .badge-success .dot {
            background: #15803d;
            animation: pulse-green 2s infinite;
        }

        .badge-warning {
            background: #fef3c7;
            color: #b45309;
        }

        .badge-warning .dot {
            background: #b45309;
        }

        .badge-info {
            background: #e0e7ff;
            color: #4338ca;
        }

        @keyframes pulse-green {
            0% {
                box-shadow: 0 0 0 0 rgba(21, 128, 61, 0.7);
            }

            70% {
                box-shadow: 0 0 0 6px rgba(21, 128, 61, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(21, 128, 61, 0);
            }
        }

        .btn-action {
            background: transparent;
            color: var(--text-muted);
            border: none;
            padding: 8px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 16px;
        }

        .btn-action:hover {
            background: #e2e8f0;
            color: var(--primary);
        }

        .btn-action.delete:hover {
            background: #ffe4e6;
            color: var(--accent);
        }

        .tab-content {
            display: none;
            animation: slideUp 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .tab-content.active {
            display: block;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* MODAL */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 100;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .modal-overlay.active {
            display: flex;
            opacity: 1;
        }

        .modal-card {
            background: white;
            width: 100%;
            max-width: 500px;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            transform: translateY(20px);
            transition: transform 0.3s;
        }

        .modal-overlay.active .modal-card {
            transform: translateY(0);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .modal-header h3 {
            font-size: 20px;
            color: var(--secondary);
        }

        /* TOAST NOTIFICACIONES */
        #toast-container {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 999;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .toast {
            background: white;
            border-left: 4px solid var(--primary);
            padding: 16px 24px;
            border-radius: 8px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 500;
            font-size: 14px;
            animation: slideInRight 0.3s ease forwards;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .project-footer {
            margin-top: auto;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: var(--text-muted);
            background: white;
            border-top: 1px solid var(--border-color);
        }
        
    </style>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css" />
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
</head>
</head>

<body>

    <!-- ================= TOAST CONTAINER ================= -->
    <div id="toast-container"></div>
    <!-- ================= PANTALLA DE INICIO DE SESIÓN ================= -->
    <div id="login-screen">
        <div class="login-split-container">
            <!-- PANEL IZQUIERDO: FORMULARIO -->
            <div class="login-left-panel">
                <div style="max-width: 380px; width: 100%; margin: 0 auto;">
                    <div style="margin-bottom: 25px;">
                        <h1 class="text-logo-login">S.C.A.T.</h1>
                    </div>

                    <h2 style="font-size: 24px; font-weight: 700; color: var(--secondary); margin-bottom: 8px;">Iniciar Sesión</h2>
                    <p style="color: var(--text-muted); margin-bottom: 30px; font-size: 14px;">Control y gestión de activos tecnológicos corporativos.</p>

                    <form id="login-form" onsubmit="event.preventDefault(); validarLogin();">
                        <div class="input-group">
                            <i class="fa-solid fa-user"></i>
                            <input type="text" id="userInput" placeholder="Usuario " required>
                        </div>
                        <div class="input-group">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" id="passInput" placeholder="Contraseña " required>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; font-size: 13px;">
                            <label style="display: flex; align-items: center; gap: 8px; color: var(--text-muted); cursor: pointer;">
                            </label>
                        </div>
                        <button type="submit" class="btn-primary" id="btn-login-submit">
                            Ingresar <i class="fa-solid fa-arrow-right-to-bracket"></i>
                        </button>
                    </form>

                    <div style="margin-top: 50px; font-size: 12px; color: var(--text-muted); text-align: center; border-top: 1px solid var(--border-color); padding-top: 20px;">
                        © 2026 S.C.A.T. — Centro de Formación SENA<br>
                        Desarrolladores:Marlon Rey, Santiago García 
                    </div>
                </div>
            </div>

            <!-- PANEL DERECHO: -->
            <div class="login-right-panel">
                <div style="z-index: 2; margin-top: 20px;">
                    <span style="background: rgba(255,255,255,0.1); padding: 6px 16px; border-radius: 20px; font-size: 13px; font-weight: 500; border: 1px solid rgba(255,255,255,0.2);">🚀 Transformación Digital y Trazabilidad</span>
                </div>

                <div style="z-index: 2; max-width: 450px; margin: auto 0; padding: 20px;">
                    <h2 style="font-size: 32px; font-weight: 800; margin-bottom: 15px; letter-spacing: -0.5px;">Centraliza tu Hardware</h2>
                    <p style="font-size: 15px; color: #cbd5e1; line-height: 1.6;">Elimina el desorden de los registros manuales en Excel y papel. Garantiza el control total del ciclo de vida de los equipos en tiempo real.</p>
                </div>

                <div style="z-index: 2; font-size: 12px; color: #94a3b8; margin-bottom: 10px;">
                    Sistema de Control de Activos Tecnológicos — S.C.A.T.
                </div>
            </div>
        </div>
    </div>

    <!-- ================= DASHBOARD ================= -->
    <div id="app-screen">
        <div class="layout-container">

            <!-- BARRA LATERAL -->
            <aside>
                <div>
                    <div class="sidebar-brand">
                        <h2 class="text-logo-sidebar">S.C.A.T.</h2>
                    </div>

                    <ul class="sidebar-menu">
                <li class="{{ request()->routeIs('proveedores.*') ? 'active' : '' }}">
                    <a href="{{ route('proveedores.index') }}"><i class="fa-solid fa-truck"></i> Proveedores</a>
                </li>
                <li class="{{ request()->routeIs('equipos.*') ? 'active' : '' }}">
                    <a href="{{ route('equipos.index') }}"><i class="fa-solid fa-server"></i> Equipos</a>
                </li>
                <li class="{{ request()->routeIs('colaboradores.*') ? 'active' : '' }}">
                    <a href="{{ route('colaboradores.index') }}"><i class="fa-solid fa-users-gear"></i> Colaborador</a>
                </li>
                <li class="{{ request()->routeIs('incidencias.*') ? 'active' : '' }}">
                    <a href="{{ route('incidencias.index') }}"><i class="fa-solid fa-toolbox"></i> Incidencias</a>
                </li>
                <li class="{{ request()->routeIs('sistemasEstado.*') ? 'active' : '' }}">
                    <a href="{{ route('sistemasEstado.index') }}"><i class="fa-solid fa-circle-check"></i> Sistemas De Estado</a>
                </li>
                <li class="{{ request()->routeIs('stock.*') ? 'active' : '' }}">
                    <a href="{{ route('stock.index') }}"><i class="fa-solid fa-boxes-stacked"></i> Stock</a>
                </li>
                  <li class="{{ request()->routeIs('licencias.*') ? 'active' : '' }}">
                    <a href="{{ route('licencias.index') }}"><i class="fa-solid fa-circle-check"></i> Sistemas De Estado</a>
                </li>
                <li class="{{ request()->routeIs('mantenimiento.*') ? 'active' : '' }}">
                    <a href="{{ route('mantenimiento.index') }}"><i class="fa-solid fa-boxes-stacked"></i> Stock</a>
                </li>
            </ul>
        </aside>
                <div class="user-footer">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div>
                            <div style="font-size: 13px; font-weight: 600; color: white;">Cerrar Sesion</div>
                        </div>
                    </div>
                    <button class="icon-btn" onclick="cerrarSesion()" title="Cerrar Sesión"><i class="fa-solid fa-power-off"></i></button>
                </div>
            </aside>

            <!-- CONTENIDO -->
            <main>
                <!-- TOPBAR -->
                <header>
                    <div class="content-area">
                        <div class="page-header">
                            <div>
                                <h1 id="page-title">Lista De Proveedores</h1>
                            </div>
                        </div>
                        <!-- PESTAÑA: INICIO -->
                        <div id="tab-proveedores" class="tab-content">
                            <div class="table-container">
                                <div class="table-header">
                                    <h3 style="font-size: 16px; font-weight: 600;">Lista de Proveedores</h3>
                                    <a href="{{ route('proveedores.create') }}" class="btn-primary" style="width: auto;">
                                        <i class="fa-solid fa-plus"></i> Nuevo Proveedor
                                    </a>
                                </div>
                                <table>
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>Dirección</th>
                                            <th>Teléfono</th>
                                            <th>Equipos</th>
                                            <th style="text-align: right;">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($proveedores as $proveedor)
                                        <tr>
                                            <td><strong>#{{ $proveedor->ID_PROVEEDORES }}</strong></td>
                                            <td>{{ $proveedor->NOMBRE ?? '—' }}</td>
                                            <td>{{ $proveedor->DIRECCION ?? '—' }}</td>
                                            <td>{{ $proveedor->TELEFONO ?? '—' }}</td>
                                            <td>{{ $proveedor->EQUIPOS ?? '—' }}</td>
                                            <td style="text-align: right; white-space: nowrap;">
                                                <a href="{{ route('proveedores.edit', $proveedor) }}" class="btn-action" title="Editar">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                                <form action="{{ route('proveedores.destroy', $proveedor) }}"
                                                    method="POST"
                                                    style="display: inline;"
                                                    onsubmit="return confirm('¿Eliminar este proveedor?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-action delete" title="Eliminar">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" style="text-align: center; padding: 24px; color: var(--text-muted);">
                                                No hay proveedores registrados.
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div id="tab-equipos" class="tab-content">
                            <div class="table-container">
                                <div class="table-header">
                                    <h3 style="font-size: 16px; font-weight: 600;">Equipos Asignados</h3>
                                    <a href="{{ route('equipos.create') }}" class="btn-primary" style="width: auto;">
                                        <i class="fa-solid fa-plus"></i> Nuevo Equipo
                                    </a>
                                </div>
                                <table>
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Computador</th>
                                            <th>Monitor Adicional</th>
                                            <th>Teclado</th>
                                            <th>Mouse</th>
                                            <th>Cámara Web</th>
                                            <th>Teléfono Corp.</th>
                                            <th>Colaborador</th>
                                            <th style="text-align: right;">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($equipos as $equipo)
                                        <tr>
                                            <td><strong>#{{ $equipo->ID_EQUIPOS }}</strong></td>
                                            <td>{{ $equipo->COMPUTADOR }}</td>
                                            <td>{{ $equipo->MONITORES_ADICIONALES }}</td>
                                            <td>{{ $equipo->TECLADOS }}</td>
                                            <td>{{ $equipo->MOUSE }}</td>
                                            <td>{{ $equipo->CAMARA_WEB }}</td>
                                            <td>{{ $equipo->TELEFONO_CORPORATIVO }}</td>
                                            <td>
                                                @if ($equipo->colaborador)
                                                {{ $equipo->colaborador->NOMBRE }} {{ $equipo->colaborador->APELLIDO }}
                                                @else
                                                Sin asignar
                                                @endif
                                            </td>
                                            <td style="text-align: right; white-space: nowrap;">
                                                <a href="{{ route('equipos.edit', $equipo) }}" class="btn-action" title="Editar">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                                <form action="{{ route('equipos.destroy', $equipo) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Eliminar este equipo?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-action delete" title="Eliminar">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="9" style="text-align: center;">No hay equipos registrados.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div id="tab-colaborador" class="tab-content">
                            <div class="table-container">
                                <div class="table-header">
                                    <h3 style="font-size: 16px; font-weight: 600;">Lista de Colaboradores</h3>
                                    <a href="{{ route('colaboradores.create') }}" class="btn-primary" style="width: auto;">
                                        <i class="fa-solid fa-plus"></i> Nuevo Colaborador
                                    </a>
                                </div>
                                <table>
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>Apellido</th>
                                            <th>Teléfono</th>
                                            <th>Correo</th>
                                            <th>Rol / Cargo</th>
                                            <th style="text-align: right;">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($colaboradores as $col)
                                        <tr>
                                            <td><strong>#{{ $col->ID_COLABORADOR }}</strong></td>
                                            <td>{{ $col->NOMBRE }}</td>
                                            <td>{{ $col->APELLIDO }}</td>
                                            <td>{{ $col->TELEFONO }}</td>
                                            <td>{{ $col->CORREO }}</td>
                                            <td>{{ $col->rol->CARGO ?? $col->ID_ROLES }}</td>
                                            <td style="text-align: right; white-space: nowrap;">
                                                <a href="{{ route('colaboradores.edit', $col) }}" class="btn-action" title="Editar">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                                <form action="{{ route('colaboradores.destroy', $col) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Eliminar este colaborador?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-action delete" title="Eliminar">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="7" style="text-align: center;">No hay colaboradores registrados.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div id="tab-incidencias" class="tab-content">
                            <div class="table-container">
                                <div class="table-header">
                                    <h3 style="font-size: 16px; font-weight: 600;">Reportes y Novedades</h3>
                                    <a href="{{ route('incidencias.create') }}" class="btn-primary" style="width: auto;">
                                        <i class="fa-solid fa-plus"></i> Nueva Incidencia
                                    </a>
                                </div>
                                <table>
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>Cargo</th>
                                            <th>Descripción</th>
                                            <th>Falla</th>
                                            <th>Fecha</th>
                                            <th>Fecha Solucion</th>
                                            <th>Solucion</th>
                                            <th>Prioridad</th>
                                            <th>Estado</th>
                                            <th style="text-align: right;">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($incidencias as $inc)
                                        <tr>
                                            <td><strong>#{{ $inc->ID_INCIDENCIAS }}</strong></td>
                                            <td>{{ $inc->NOMBRE }}</td>
                                            <td>{{ $inc->CARGO }}</td>
                                            <td>{{ $inc->DESCRIPCION }}</td>
                                            <td>{{ $inc->FALLA }}</td>
                                            <td>{{ $inc->FECHA }}</td>
                                            <td>{{ $inc->SOLUCION }}</td>
                                            <td style="text-align: right; white-space: nowrap;">
                                                <a href="{{ route('incidencias.edit', $inc) }}" class="btn-action" title="Editar">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                                <form action="{{ route('incidencias.destroy', $inc) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Eliminar esta incidencia?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-action delete" title="Eliminar">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="8" style="text-align: center;">No hay incidencias registradas.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div id="tab-sistemas de estado" class="tab-content">
                            <div class="table-container">
                                <div class="table-header">
                                    <h3 style="font-size: 16px; font-weight: 600;">Sistemas de Estado</h3>
                                    <a href="{{ route('sistemasEstado.create') }}" class="btn-primary" style="width: auto;">
                                        <i class="fa-solid fa-plus"></i> Nuevo Estado
                                    </a>
                                </div>
                                <table>
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Activo</th>
                                            <th>En Mantenimiento</th>
                                            <th>Stock</th>
                                            <th>Inactivo</th>
                                            <th>Estado</th>
                                            <th style="text-align: right;">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($sistemasEstado as $est)
                                        <tr>
                                            <td><strong>#{{ $est->ID_SISTEMAS_DE_ESTADO }}</strong></td>
                                            <td>{{ $est->ACTIVO }}</td>
                                            <td>{{ $est->EN_MANTENIMIENTO }}</td>
                                            <td>{{ $est->STOCK }}</td>
                                            <td>{{ $est->INACTIVO }}</td>
                                            <td><span class="badge badge-info">{{ $est->ESTADO }}</span></td>
                                            <td style="text-align: right; white-space: nowrap;">
                                                <a href="{{ route('sistemasEstado.edit', $est) }}" class="btn-action" title="Editar">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                                <form action="{{ route('sistemasEstado.destroy', $est) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Eliminar este estado?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-action delete" title="Eliminar">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="7" style="text-align: center;">No hay estados registrados.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div id="tab-stock" class="tab-content">
                            <div class="table-container">
                                <div class="table-header">
                                    <h3 style="font-size: 16px; font-weight: 600;">Equipos en Stock</h3>
                                    <a href="{{ route('stock.create') }}" class="btn-primary" style="width: auto;">
                                        <i class="fa-solid fa-plus"></i> Nuevo Stock
                                    </a>
                                </div>
                                <table>
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Proveedor</th>
                                            <th>Equipo</th>
                                            <th>Serial / Modelo</th>
                                            <th>Descripción</th>
                                            <th>Cantidad</th>
                                            <th style="text-align: right;">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($stocks as $item)
                                        <tr>
                                            <td><strong>#{{ $item->ID_STOCK }}</strong></td>
                                            <td>{{ $item->proveedor->NOMBRE ?? $item->ID_PROVEEDORES }}</td>
                                            <td>{{ $item->EQUIPO }}</td>
                                            <td>{{ $item->SERIAL_MODELO }}</td>
                                            <td>{{ $item->DESCRIPCION_DE_EQUIPO }}</td>
                                            <td>{{ $item->CANTIDAD }}</td>
                                            <td style="text-align: right; white-space: nowrap;">
                                                <a href="{{ route('stock.edit', $item) }}" class="btn-action" title="Editar">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                                <form action="{{ route('stock.destroy', $item) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Eliminar este registro de stock?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-action delete" title="Eliminar">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="7" style="text-align: center;">No hay registros en stock.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>


                        <!-- FOOTER -->
                        <footer class="project-footer">
                            <strong>Software S.C.A.T.</strong> (Sistema de Control de Activos Tecnológicos) -<br>
                            Centro de Formación SENA (2026) | Desarrolladores: Marlon Rey, Santiago García y Santiago Villamil.
                        </footer>
            </main>
        </div>
    </div>



    <!-- ================= SCRIPTS ================= -->
    <script>
        function mostrarToast(mensaje, icono = "fa-check-circle", color = "var(--primary)") {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = 'toast';
            toast.style.borderLeftColor = color;
            container.appendChild(toast);
            toast.innerHTML = `<i class="fa-solid ${icono}" style="color: ${color}; font-size: 18px;"></i><span>${mensaje}</span>`;
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        function validarLogin() {
            const user = document.getElementById('userInput').value;
            const pass = document.getElementById('passInput').value;
            const btn = document.getElementById('btn-login-submit');

            if (user === "admin" && pass === "1234") {
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Autenticando...';
                setTimeout(() => {
                    document.getElementById('login-screen').style.display = 'none';
                    document.getElementById('app-screen').style.display = 'block';
                    mostrarToast("Sesión iniciada correctamente. Bienvenido a S.C.A.T.");
                }, 800);
            } else {

                mostrarToast("Credenciales incorrectas, Intente Nuevamente", "fa-circle-xmark", "var(--accent)");
            }
        }

        function cerrarSesion() {
            document.getElementById('app-screen').style.display = 'none';
            document.getElementById('login-screen').style.display = 'flex';
            document.getElementById('btn-login-submit').innerHTML = 'Ingresar <i class="fa-solid fa-arrow-right-to-bracket"></i>';
            document.getElementById('userInput').value = '';
            document.getElementById('passInput').value = '';
        }

        function navegarPestana(elemento, idPestana) {
            document.querySelectorAll('.sidebar-menu li').forEach(item => item.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(sec => sec.classList.remove('active'));
            elemento.classList.add('active');
            document.getElementById(idPestana).classList.add('active');

            const titulos = {
                'tab-proveedores': 'Lista De Nuestros Proveedores',
                'tab-equipos': 'Equipos Asignados',
                'tab-colaborador': 'Lista De Colaboradores',
                'tab-incidencias': 'Reportes Y Novedades ',
                'tab-sistemas de estado': 'Verifica El Estado De Los Equipos',
                'tab-stock': ' Equipos En stock',
                'tab-mantenimiento': 'Novedades Con Los Equipos',
                'tab-licencias': ' Licencias Instaladas',

            };
            document.getElementById('page-title').innerText = titulos[idPestana];
        }

        function abrirModal() {
            document.getElementById('modal-equipo').classList.add('active');
        }

        function cerrarModal() {
            document.getElementById('modal-equipo').classList.remove('active');
        }

        function guardarEquipo() {
            cerrarModal();
            mostrarToast("Nuevo activo registrado exitosamente en la base de datos.", "fa-check-circle", "var(--success)");
        }

        function filtrarTabla() {
            let input = document.getElementById("buscadorGeneral").value.toLowerCase();
            let filas = document.querySelectorAll("#tablaInventario tbody tr");
            filas.forEach(fila => {
                let textoFila = fila.innerText.toLowerCase();
                fila.style.display = textoFila.includes(input) ? "" : "none";
            });
        }
    </script>

    <body>

        <script>
            $(document).ready(function() {
                $('.data-table').DataTable({
                    dom: 'Bfrtip',
                    "language": {
                       "url": "https://cdn.datatables.net/plug-ins/1.11.3/i18n/es_es.json"
                    },
                    "pageLength": 50,
                    buttons: [
                        'copy', 'csv', 'excel', 'pdf', 'print'
                    ]
                });

            })
        </script>
    </body>

</html>