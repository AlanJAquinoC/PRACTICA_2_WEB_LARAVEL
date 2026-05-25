<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Editar Empleado</title>
    <style>
        body {
            font-size: 1.2rem;
            background-color: #f4f6f9;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #333;
        }
        .main-card {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-top: 40px;
            margin-bottom: 40px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #212529;
            margin-bottom: 10px;
        }
        label {
            font-weight: 600;
            margin-bottom: 8px;
            display: inline-block;
            color: #495057;
        }
        .form-control-lg {
            font-size: 1.15rem;
            padding: 12px 15px;
            border-radius: 8px;
        }
        .btn-action {
            font-size: 1.2rem;
            padding: 10px 30px;
            font-weight: 600;
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="main-card">
            <h2>✏️ Editar Empleado</h2>
            <p class="text-muted fs-5 mb-0">Modificar la información del empleado en el sistema</p>
            <hr class="my-4">

            @if($errors->any())
                <div class="alert alert-danger p-3 fs-5 mb-4">
                    <strong class="d-block mb-2">Por favor corrige los siguientes errores:</strong>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('empleados.update', $empleado->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div>
                    <div class="mb-4">
                        <label for="nombre">Nombre Completo</label>
                        <input type="text" name="nombre" id="nombre" class="form-control form-control-lg"
                            value="{{ old('nombre', $empleado->nombre) }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="cargo">Cargo</label>
                        <input type="text" name="cargo" id="cargo" class="form-control form-control-lg"
                            value="{{ old('cargo', $empleado->cargo) }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="salario">Salario Mensual (USD)</label>
                        <input type="number" name="salario" id="salario" class="form-control form-control-lg"
                            value="{{ old('salario', $empleado->salario) }}" step="0.01" min="0" required>
                    </div>

                    <div class="mb-4">
                        <label for="fecha_contratacion">Fecha de Contratación</label>
                        <input type="date" name="fecha_contratacion" id="fecha_contratacion" class="form-control form-control-lg"
                            value="{{ old('fecha_contratacion', $empleado->fecha_contratacion) }}" required>
                    </div>

                    <div class="mt-4 pt-2">
                        <button type="submit" class="btn btn-outline-info btn-action me-2" style="border-width: 2px;">Guardar</button>
                        <a href="{{ route('empleados.index') }}" class="btn btn-outline-secondary btn-action" style="border-width: 2px;">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
