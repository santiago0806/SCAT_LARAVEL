<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Equipo - S.C.A.T.</title>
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
            max-width: 880px;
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

        label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-main);
        }

        input,
        select {
            padding: 10px 12px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 14px;
            color: var(--text-main);
            background: #fff;
        }

        input:focus,
        select:focus {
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

        .btn-logout-float {
            position: fixed;
            right: 24px;
            bottom: 24px;
            z-index: 1000;
            background-color: var(--accent);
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
                <li class="{{ request()->routeIs('licencias.*') ? 'active' : '' }}">
                    <a href="{{ route('licencias.index') }}"><i class="fa-solid fa-key"></i> Licencias</a>
                </li>
                <li class="{{ request()->routeIs('mantenimiento.*') ? 'active' : '' }}">
                    <a href="{{ route('mantenimiento.index') }}"><i class="fa-solid fa-wrench"></i> Mantenimientos</a>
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
                        <h1>Editar Equipo #{{ $equipo->ID_EQUIPOS }}</h1>
                        <p style="color: var(--text-muted); font-size: 14px;">
                            Actualiza los datos del equipo y sus periféricos en la base de datos
                        </p>
                    </div>
                    <a href="{{ route('equipos.index') }}" class="btn-secondary">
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
                    <form action="{{ route('equipos.update', $equipo) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="COMPUTADOR">Computador</label>
                                <input type="text" name="COMPUTADOR" id="COMPUTADOR" maxlength="50"
                                    value="{{ old('COMPUTADOR', $equipo->COMPUTADOR) }}">
                                @error('COMPUTADOR') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="SERIAL">Serial</label>
                                <input type="text" name="SERIAL" id="SERIAL" maxlength="80"
                                    value="{{ old('SERIAL', $equipo->SERIAL) }}">
                                @error('SERIAL') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="MONITORES_ADICIONALES">Monitores Adicionales</label>
                                <input type="text" name="MONITORES_ADICIONALES" id="MONITORES_ADICIONALES" maxlength="50"
                                    value="{{ old('MONITORES_ADICIONALES', $equipo->MONITORES_ADICIONALES) }}">
                                @error('MONITORES_ADICIONALES') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="TECLADOS">Teclados</label>
                                <input type="text" name="TECLADOS" id="TECLADOS" maxlength="50"
                                    value="{{ old('TECLADOS', $equipo->TECLADOS) }}">
                                @error('TECLADOS') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="MOUSE">Mouse</label>
                                <input type="text" name="MOUSE" id="MOUSE" maxlength="50"
                                    value="{{ old('MOUSE', $equipo->MOUSE) }}">
                                @error('MOUSE') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="CAMARA_WEB">Cámara Web</label>
                                <input type="text" name="CAMARA_WEB" id="CAMARA_WEB" maxlength="50"
                                    value="{{ old('CAMARA_WEB', $equipo->CAMARA_WEB) }}">
                                @error('CAMARA_WEB') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="TELEFONO_CORPORATIVO">Teléfono Corporativo</label>
                                <input type="text" name="TELEFONO_CORPORATIVO" id="TELEFONO_CORPORATIVO" maxlength="50"
                                    value="{{ old('TELEFONO_CORPORATIVO', $equipo->TELEFONO_CORPORATIVO) }}">
                                @error('TELEFONO_CORPORATIVO') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="CELULAR_CORPORATIVO">Celular Corporativo</label>
                                <input type="text" name="CELULAR_CORPORATIVO" id="CELULAR_CORPORATIVO" maxlength="20"
                                    value="{{ old('CELULAR_CORPORATIVO', $equipo->CELULAR_CORPORATIVO) }}">
                                @error('CELULAR_CORPORATIVO') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="ID_COLABORADOR">Colaborador</label>
                                <select name="ID_COLABORADOR" id="ID_COLABORADOR">
                                    <option value="">-- Sin asignar --</option>
                                    @foreach ($colaboradores ?? [] as $colaborador)
                                    <option value="{{ $colaborador->ID_COLABORADOR }}"
                                        {{ old('ID_COLABORADOR', $equipo->ID_COLABORADOR) == $colaborador->ID_COLABORADOR ? 'selected' : '' }}>
                                        {{ $colaborador->NOMBRE }} {{ $colaborador->APELLIDO }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('ID_COLABORADOR') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="ID_PROVEEDOR">Proveedor</label>
                                <select name="ID_PROVEEDOR" id="ID_PROVEEDOR">
                                    <option value="">-- Sin asignar --</option>
                                    @foreach ($proveedores ?? [] as $proveedor)
                                    <option value="{{ $proveedor->ID_PROVEEDORES }}"
                                        {{ old('ID_PROVEEDOR', $equipo->ID_PROVEEDOR) == $proveedor->ID_PROVEEDORES ? 'selected' : '' }}>
                                        {{ $proveedor->NOMBRE }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('ID_PROVEEDOR') <span class="error-text">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="ID_ESTADO">Estado del Equipo</label>
                                <select name="ID_ESTADO" id="ID_ESTADO">
                                    <option value="">-- Seleccionar estado --</option>
                                    @foreach ($estados ?? [] as $estado)
                                    <option value="{{ $estado->ID_SISTEMAS_DE_ESTADO }}"
                                        {{ old('ID_ESTADO', $equipo->ID_ESTADO) == $estado->ID_SISTEMAS_DE_ESTADO ? 'selected' : '' }}>
                                        {{ $estado->ESTADO }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('ID_ESTADO') <span class="error-text">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-primary">
                                <i class="fa-solid fa-floppy-disk"></i> Actualizar Equipo
                            </button>
                            <a href="{{ route('equipos.index') }}" class="btn-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>

            <footer class="project-footer">
                <strong>Software S.C.A.T.</strong> (Sistema de Control de Activos Tecnológicos) -<br>
                Centro de Formación SENA (2026) | Desarrolladores: Marlon Rey Y Santiago García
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
</body>

</html>