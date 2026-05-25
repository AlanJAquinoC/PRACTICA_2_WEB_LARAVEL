<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Gestión de Empleados - RRHH</title>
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
        }
        h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #212529;
            margin-bottom: 10px;
        }
        .subtitle {
            font-size: 1.25rem;
            color: #6c757d;
        }
        .table {
            font-size: 1.2rem;
            margin-top: 20px;
        }
        .table th {
            padding: 18px 15px;
            font-weight: 600;
            background-color: #212529 !important;
            color: #ffffff !important;
        }
        .table td {
            padding: 16px 15px;
        }
        .btn-action {
            font-size: 1.1rem;
            padding: 8px 20px;
            font-weight: 500;
            border-radius: 6px;
            margin-right: 5px;
        }
        .btn-add {
            font-size: 1.25rem;
            padding: 12px 24px;
            font-weight: 600;
            border-radius: 8px;
            background-color: #198754;
            color: white;
            border: none;
        }
        .btn-add:hover {
            background-color: #157347;
            color: white;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="main-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                <div>
                    <h2>👔 Lista de Empleados</h2>
                    <p class="subtitle mb-0">Empleados registrados en el sistema</p>
                </div>
                <div>
                    <a href="{{ route('empleados.create') }}" class="btn btn-add">+ Registrar Nuevo Empleado</a>
                </div>
            </div>
            
            <hr class="my-4">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show p-3 fs-5 mb-4" role="alert">
                    <strong>¡Éxito!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table border="1" class="table table-striped table-bordered align-middle text-center">
                    <thead>
                        <tr>
                            <th style="width: 8%">ID</th>
                            <th>Nombre</th>
                            <th>Cargo</th>
                            <th>Salario</th>
                            <th>Fecha Contratación</th>
                            <th style="width: 30%">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($empleados as $empleado)
                            <tr>
                                <td><strong>{{ $empleado->id }}</strong></td>
                                <td class="text-start">{{ $empleado->nombre }}</td>
                                <td>{{ $empleado->cargo }}</td>
                                <td>$ {{ number_format($empleado->salario, 2) }}</td>
                                <td>{{ \Carbon\Carbon::parse($empleado->fecha_contratacion)->format('d/m/Y') }}</td>
                                <td>
                                    <div class="d-flex justify-content-center">
                                        <a href="{{ route('empleados.show', $empleado->id) }}" class="btn btn-info text-white btn-action">Ver</a>
                                        <a href="{{ route('empleados.edit', $empleado->id) }}" class="btn btn-warning text-dark btn-action">Editar</a>
                                        <form action="{{ route('empleados.destroy', $empleado->id) }}" method="POST" style="display: inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-action"
                                                onclick="return confirm('¿Quieres eliminar este empleado?')">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $empleados->links() }}
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
