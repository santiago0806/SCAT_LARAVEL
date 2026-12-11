<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Stock</title>
</head>
<body>
    <h2>Editar Stock #{{ $itemStock->ID_STOCK }}</h2>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('stock.update', $itemStock->ID_STOCK) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="ID_PROVEEDORES">ID Proveedor</label>
            <input type="number" id="ID_PROVEEDORES" name="ID_PROVEEDORES" value="{{ old('ID_PROVEEDORES', $itemStock->ID_PROVEEDORES) }}">
        </div>

        <div>
            <label for="EQUIPO">Equipo</label>
            <input type="text" id="EQUIPO" name="EQUIPO" value="{{ old('EQUIPO', $itemStock->EQUIPO) }}">
        </div>

        <div>
            <label for="SERIAL_MODELO">Serial / Modelo</label>
            <input type="text" id="SERIAL_MODELO" name="SERIAL_MODELO" value="{{ old('SERIAL_MODELO', $itemStock->SERIAL_MODELO) }}">
        </div>

        <div>
            <label for="DESCRIPCION_DE_EQUIPO">Descripción del Equipo</label>
            <textarea id="DESCRIPCION_DE_EQUIPO" name="DESCRIPCION_DE_EQUIPO">{{ old('DESCRIPCION_DE_EQUIPO', $itemStock->DESCRIPCION_DE_EQUIPO) }}</textarea>
        </div>

        <div>
            <label for="CANTIDAD">Cantidad</label>
            <input type="number" id="CANTIDAD" name="CANTIDAD" value="{{ old('CANTIDAD', $itemStock->CANTIDAD) }}">
        </div>

        <button type="submit">Actualizar</button>
        <a href="{{ route('products.index') }}">Volver</a>
    </form>
</body>
</html>