<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mantenimiento - S.C.A.T.</title>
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
        }

        .layout-container {
            display: flex;
            min-height: 100vh;
        }

        aside {
            width: 260px;
            background-color: var(--sidebar-bg);
            color: white;
            display: flex;
            flex-direction: column;
            padding: 25px 20px;
            flex-shrink: 0;
        }

        .sidebar-brand {
            background: rgba(255, 255, 255, 0.05);
            padding: 18px 15px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .text-logo-sidebar {
            font-size: 30px;
            font-weight: 800;
            color: #fff;
            margin: 0;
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
            gap: 14px;
            color: #cbd5e1;
            text-decoration: none;
            padding: 13px 16px;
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

        main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        header {
            background: var(--card-bg);
            padding: 18px 36px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
        }

        .content-area {
            padding: 36px;
            overflow-y: auto;
            flex: 1;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .page-header h1 {
            font-size: 26px;
            font-weight: 700;
            color: var(--secondary);
        }

        .btn-primary {
            padding: 10px 18px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
        }

        .table-container {
            background: var(--card-bg);
            border-radius: 14px;
            border: 1px solid var(--border-color);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: #f8fafc;
            padding: 14px 18px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
        }

        td {
            padding: 14px 18px;
            border-top: 1px solid var(--border-color);
            font-size: 14px;
        }

        tbody tr:hover {
            background-color: #f8fafc;
        }

        .btn-action {
            padding: 6px 10px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .btn-edit {
            background: #fef3c7;
            color: #b45309;
        }

        .btn-delete {
            background: #ffe4e6;
            color: #e11d48;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }

        .project-footer {
            margin-top: auto;
            padding: 18px;
            text-align: center;
            font-size: 12px;
            color: var(--text-muted);
            background: white;
            border-top: 1px solid var(--border-color);
        }
        .btn-logout-float {
            position: fixed;
            right: 24px;
            bottom: 24px;
            z-index: 1000;
            background-color: var(--accent, #e11d48);
            color: #ffffff;
            border: none;
            border-radius: 50px;
            padding: 12px 18px;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(225, 29, 72, 0.3);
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

<body>
    <div class="layout-container">
        <aside>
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
                <li onclick="navegarPestana(this, 'tab-licencias')">
                    <a href="{{ route('licencias.index') }}"><i class="fa-solid fa-toolbox"></i> Licencias</a>
                </li>
                <li onclick="navegarPestana(this, 'tab-mantenimiento')">
                    <a href="{{ route('mantenimiento.index') }}"><i class="fa-solid fa-toolbox"></i>Mantenimientos</a>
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



        <main>
            <header>
                <span style="font-size: 14px; color: var(--text-muted);">
                    Sistema de Control de Activos Tecnológicos
                </span>
            </header>

            <div class="content-area">
                @if (session('success'))
                <div class="alert-success">
                    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                </div>
                @endif

                <div class="page-header">
                    <div>
                        <h1>Mantenimiento</h1>
                        <p style="color: var(--text-muted); font-size: 14px;">
                            Listado de mantenimientos registrados en la base de datos
                        </p>
                    </div>
                    <a href="{{ route('mantenimiento.create') }}" class="btn-primary">
                        <i class="fa-solid fa-plus"></i> Nuevo Mantenimiento
                    </a>
                </div>

                <div class="table-container">
                    <table id="t-all" class="data-table display nowrap" width="100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Equipo</th>
                                <th>Tipo</th>
                                <th>Fecha Mantenimiento</th>
                                <th>Próximo Mantenimiento</th>
                                <th>Descripción</th>
                                <th>Estado</th>
                                <th style="text-align: right;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($mantenimientos as $mantenimiento)
                            <tr>
                                <td><strong>#{{ $mantenimiento->ID_MANTENIMIENTO }}</strong></td>
                                <td>
                                    @if ($mantenimiento->equipo)
                                    {{ $mantenimiento->equipo->COMPUTADOR }}
                                    @else
                                    <span style="color: var(--text-muted);">Sin asignar</span>
                                    @endif
                                </td>
                                <td>{{ $mantenimiento->TIPO_MANTENIMIENTO }}</td>
                                <td>{{ $mantenimiento->FECHA_MANTENIMIENTO }}</td>
                                <td>{{ $mantenimiento->PROXIMO_MANTENIMIENTO ?? 'N/A' }}</td>
                                <td>{{ $mantenimiento->DESCRIPCION }}</td>
                                <td>{{ $mantenimiento->ESTADO }}</td>
                                <td style="text-align: right; white-space: nowrap;">
                                    <a href="{{ route('mantenimiento.edit', $mantenimiento) }}" class="btn-action btn-edit" title="Editar">
                                        <i class="fa-solid fa-pen-to-square"></i> Editar
                                    </a>
                                    <form action="{{ route('mantenimiento.destroy', $mantenimiento) }}"
                                        method="POST"
                                        style="display: inline;"
                                        onsubmit="return confirm('¿Deseas eliminar este registro de mantenimiento?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" title="Borrar">
                                            <i class="fa-solid fa-trash-can"></i> Borrar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 28px; color: var(--text-muted);">
                                    No hay mantenimientos registrados todavía.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <footer class="project-footer">
                <strong>Software S.C.A.T.</strong> (Sistema de Control de Activos Tecnológicos) -<br>
                Centro de Formación SENA (2026) | Desarrolladores: Marlon Rey, Santiago García y Santiago Villamil.
            </footer>

        </main>
    </div>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn-logout-float" title="Cerrar Sesión">
            <i class="fa-solid fa-power-off"></i>
            <span>Cerrar Sesión</span>
        </button>
    </form>
    </main>
    </div>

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
        });
    </script>
</body>

</html>