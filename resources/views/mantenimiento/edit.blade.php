<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Mantenimiento - S.C.A.T.</title>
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

        .btn-secondary {
            padding: 10px 18px;
            background: #e2e8f0;
            color: var(--text-main);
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

        .btn-secondary:hover {
            background: #cbd5e1;
        }

        .form-card {
            background: var(--card-bg);
            border-radius: 14px;
            border: 1px solid var(--border-color);
            padding: 28px;
            max-width: 820px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-main);
        }

        input,
        select,
        textarea {
            padding: 10px 12px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 14px;
            color: var(--text-main);
            background: #fff;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
        }

        .error-text {
            color: var(--accent);
            font-size: 12px;
        }

        .alert-danger {
            background: #ffe4e6;
            color: #be123c;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .form-actions {
            margin-top: 24px;
            display: flex;
            gap: 12px;
        }

        .btn-primary {
            padding: 10px 20px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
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
    </style>
</head>

<body>
    <div class="layout-container">
        <aside>
            <div class="sidebar-brand">
                <h2 class="text-logo-sidebar">S.C.A.T.</h2>
            </div>

            <ul class="sidebar-menu">
                <li class="{{ request()->routeIs('proveedores.*') ? 'active' : '' }}">
                    <a href="{{ route('proveedores.index') }}">
                        <i class="fa-solid fa-server"></i> Proveedores
                    </a>
                </li>
                <li class="{{ request()->routeIs('equipos.*') ? 'active' : '' }}">
                    <a href="{{ route('equipos.index') }}">
                        <i class="fa-solid fa-server"></i> Equipos
                    </a>
                </li>
                <li class="{{ request()->routeIs('colaboradores.*') ? 'active' : '' }}">
                    <a href="{{ route('colaboradores.index') }}">
                        <i class="fa-solid fa-users-gear"></i> Colaborador
                    </a>
                </li>
                <li class="{{ request()->routeIs('incidencias.*') ? 'active' : '' }}">
                    <a href="{{ route('incidencias.index') }}">
                        <i class="fa-solid fa-toolbox"></i> Incidencias
                    </a>
                </li>
                <li class="{{ request()->routeIs('mantenimientos.*') ? 'active' : '' }}">
                    <a href="{{ route('mantenimiento.index') }}">
                        <i class="fa-solid fa-wrench"></i> Mantenimiento
                    </a>
                </li>
                <li class="{{ request()->routeIs('licencias.*') ? 'active' : '' }}">
                    <a href="{{ route('licencias.index') }}">
                        <i class="fa-solid fa-key"></i> Licencias
                    </a>
                </li>
                <li class="{{ request()->routeIs('sistemasEstado.*') ? 'active' : '' }}">
                    <a href="{{ route('sistemasEstado.index') }}">
                        <i class="fa-solid fa-circle-check"></i> Sistemas De Estado
                    </a>
                </li>
                <li class="{{ request()->routeIs('stock.*') ? 'active' : '' }}">
                    <a href="{{ route('stock.index') }}">
                        <i class="fa-solid fa-boxes-stacked"></i> Stock
                    </a>
                </li>
            </ul>
        </aside>

        <main>
            <header>
                <span style="font-size: 14px; color: var(--text-muted);">
                    Sistema de Control de Activos Tecnológicos
                </span>
            </header>

            <div class="content-area">
                <div class="page-header">
                    <div>
                        <h1>Editar Mantenimiento #{{ $mantenimiento->ID_MANTENIMIENTO }}</h1>
                        <p style="color: var(--text-muted); font-size: 14px;">
                            Actualiza la información del mantenimiento seleccionado
                        </p>
                    </div>
                    <a href="{{ route('mantenimiento.index') }}" class="btn-secondary">
                        <i class="fa-solid fa-arrow-left"></i> Volver
                    </a>
                </div>

                @if ($errors->any())
                <div class="alert-danger">
                    <strong>Revisa los campos del formulario:</strong>
                    <ul style="margin-top: 6px; margin-left: 18px;">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="form-card">
                    <form action="{{ route('mantenimiento.update', $mantenimiento) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="ID_EQUIPOS">Equipo</label>
                                <select name="ID_EQUIPOS" id="ID_EQUIPOS" required>
                                    <option value="">-- Seleccionar equipo --</option>
                                    @foreach ($equipos ?? [] as $equipo)
                                    <option value="{{ $equipo->ID_EQUIPOS }}" {{ old('ID_EQUIPOS', $mantenimiento->ID_EQUIPOS) == $equipo->ID_EQUIPOS? 'selected' : '' }}>
                                        #{{ $equipo->ID_EQUIPOS }} - {{ $equipo->COMPUTADOR }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('ID_EQUIPOS') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="TIPO">Tipo de Mantenimiento</label>
                                <select name="TIPO" id="TIPO" required>
                                    <option value="">-- Seleccionar tipo --</option>
                                     @foreach ($equipos ?? [] as $equipo)
                                    <option value="Preventivo" {{ old('TIPO', $mantenimiento->TIPO) == 'PREVENTIVO' ? 'selected' : '' }}>Preventivo</option>
                                    <option value="Correctivo" {{ old('TIPO', $mantenimiento->TIPO) == 'CORRECTIVO' ? 'selected' : '' }}>Correctivo</option>
                                    #{{ $mantenimiento->TIPO }} - {{ $mantenimiento->TIPO }}
                                </select>
                                @error('TIPO') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="FECHA_MANTENIMIENTO">Fecha de Mantenimiento</label>
                                <input type="date" name="FECHA_MANTENIMIENTO" id="FECHA_MANTENIMIENTO" value="{{ old('FECHA_MANTENIMIENTO', $mantenimiento->FECHA_MANTENIMIENTO) }}" required>
                                @error('FECHA_MANTENIMIENTO') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="PROXIMO_MANTENIMIENTO">Próximo Mantenimiento</label>
                                <input type="date" name="PROXIMO_MANTENIMIENTO" id="PROXIMO_MANTENIMIENTO" value="{{ old('PROXIMO_MANTENIMIENTO', $mantenimiento->PROXIMO_MANTENIMIENTO) }}">
                                @error('PROXIMO_MANTENIMIENTO') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group full-width">
                                <label for="ESTADO">Estado</label>
                                <select name="ESTADO" id="ESTADO" required>
                                    <option value="">-- Seleccionar estado --</option>
                                    <option value="Programado" {{ old('ESTADO', $mantenimiento->ESTADO) == 'PROGRAMADO' ? 'selected' : '' }}>Programado</option>
                                    <option value="En proceso" {{ old('ESTADO', $mantenimiento->ESTADO) == 'EN_PROCESO' ? 'selected' : '' }}>En proceso</option>
                                    <option value="Completado" {{ old('ESTADO', $mantenimiento->ESTADO) == 'COMPLETADO' ? 'selected' : '' }}>Completado</option>
                                    <option value="Cancelado" {{ old('ESTADO', $mantenimiento->ESTADO) == 'CANCELADO' ? 'selected' : '' }}>Cancelado</option>
                                </select>
                                @error('ESTADO') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group full-width">
                                <label for="DESCRIPCION">Descripción</label>
                                <textarea name="DESCRIPCION" id="DESCRIPCION" rows="4" required>{{ old('DESCRIPCION', $mantenimiento->DESCRIPCION) }}</textarea>
                                @error('DESCRIPCION') <span class="error-text">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-primary">
                                <i class="fa-solid fa-floppy-disk"></i> Actualizar Mantenimiento
                            </button>
                            <a href="{{ route('mantenimiento.index') }}" class="btn-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>

            <footer class="project-footer">
                <strong>Software S.C.A.T.</strong> (Sistema de Control de Activos Tecnológicos) -<br>
                Centro de Formación SENA (2026) | Desarrolladores: Marlon Rey, Santiago García y Santiago Villamil.
            </footer>
        </main>
    </div>
</body>

</html>