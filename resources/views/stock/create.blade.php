<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Estado del Sistema</title>
</head>
<body>
    <h2>Editar Estado #{{ $estado->ID_SISTEMAS_DE_ESTADO }}</h2>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('sistemas-estado.update', $estado->ID_SISTEMAS_DE_ESTADO) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="ACTIVO">Activo</label>
            <input type="text" id="ACTIVO" name="ACTIVO" value="{{ old('ACTIVO', $estado->ACTIVO) }}">
        </div>

        <div>
            <label for="EN_MANTENIMIENTO">En Mantenimiento</label>
            <input type="text" id="EN_MANTENIMIENTO" name="EN_MANTENIMIENTO" value="{{ old('EN_MANTENIMIENTO', $estado->EN_MANTENIMIENTO) }}">
        </div>

        <div>
            <label for="STOCK">Stock</label>
            <input type="text" id="STOCK" name="STOCK" value="{{ old('STOCK', $estado->STOCK) }}">
        </div>

        <div>
            <label for="INACTIVO">Inactivo</label>
            <input type="text" id="INACTIVO" name="INACTIVO" value="{{ old('INACTIVO', $estado->INACTIVO) }}">
        </div>

        <div>
            <label for="ESTADO">Estado</label>
            <input type="text" id="ESTADO" name="ESTADO" value="{{ old('ESTADO', $estado->ESTADO) }}">
        </div>

        <button type="submit">Actualizar</button>
        <a href="{{ route('products.index') }}">Volver</a>
    </form>
</body>
</html>