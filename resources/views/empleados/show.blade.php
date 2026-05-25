<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Detalle Empleado</title>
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
        .table {
            font-size: 1.2rem;
        }
        .table th {
            width: 35%;
            font-weight: 600;
            background-color: #f8f9fa;
            padding: 18px 20px;
            color: #495057;
        }
        .table td {
            padding: 18px 20px;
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
            <h2>🔍 Detalle del Empleado</h2>
            <p class="text-muted fs-5 mb-0">Información completa almacenada en el sistema</p>
            <hr class="my-4">

            <table border="1" class="table table-bordered align-middle mb-4">
                <tr>
                    <th>ID</th>
                    <td><strong>{{ $empleado->id }}</strong></td>
                </tr>
                <tr>
                    <th>Nombre Completo</th>
                    <td>{{ $empleado->nombre }}</td>
                </tr>
                <tr>
                    <th>Cargo</th>
                    <td>{{ $empleado->cargo }}</td>
                </tr>
                <tr>
                    <th>Salario Mensual</th>
                    <td><strong class="text-success">$ {{ number_format($empleado->salario, 2) }}</strong></td>
                </tr>
                <tr>
                    <th>Fecha de Contratación</th>
                    <td>{{ \Carbon\Carbon::parse($empleado->fecha_contratacion)->format('d/m/Y') }}</td>
                </tr>
            </table>

            <div class="mt-4 pt-2">
                <a href="{{ route('empleados.edit', $empleado->id) }}" class="btn btn-outline-warning text-dark btn-action me-2" style="border-width: 2px;">Editar</a>
                <a href="{{ route('empleados.index') }}" class="btn btn-outline-secondary btn-action" style="border-width: 2px;">Volver</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
