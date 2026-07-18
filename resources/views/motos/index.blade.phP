<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MotoStore</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body class="bg-dark">

    <nav class="navbar navbar-dark bg-black shadow">

        <div class="container">

            <span class="navbar-brand fs-3">
                MotoStore
            </span>

            <a href="/motos/create" class="btn btn-success">
                <i class="bi bi-plus-circle"></i>
                Nueva Moto
            </a>

        </div>

    </nav>



    <div class="container mt-5">

        <h2 class="text-white mb-4">
            Catálogo de Motos
        </h2>

        <div class="row">

            @foreach($motos as $moto)

                <div class="col-md-4 mb-4">

                    <div class="card shadow h-100">

                        <div class="card-body">

                            <h4 class="card-title">
                                 {{ $moto->modelo }}
                            </h4>

                            <p>
                                <strong>Marca:</strong>

                                <span class="badge bg-primary">
                                    {{ $moto->marca->nombre }}
                                </span>
                            </p>

                            <p>
                                <strong> Cilindraje:</strong>

                                {{ $moto->cilindraje }} cc
                            </p>

                            <p>
                                <strong>Precio:</strong>

                                ${{ number_format($moto->precio,2) }}
                            </p>

                            <hr>

                            <strong>Accesorios</strong>

                            <div class="mt-2">

                                @foreach($moto->accesorios as $accesorio)

                                    <span class="badge bg-secondary">

                                        {{ $accesorio->nombre }}

                                    </span>

                                @endforeach

                            </div>

                            <div class="mt-4">

                                <a href="/motos/{{ $moto->id }}/edit"
                                    class="btn btn-warning btn-sm">

                                    <i class="bi bi-pencil-square"></i>

                                    Editar

                                </a>


                                <form id="delete-form-{{ $moto->id }}"
                                    action="/motos/{{ $moto->id }}"
                                    method="POST"
                                    class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="button"
                                        class="btn btn-danger btn-sm"
                                        onclick="confirmarEliminar({{ $moto->id }}, '{{ $moto->modelo }}')">

                                        <i class="bi bi-trash"></i>

                                        Eliminar

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

        <div class="mt-4">

            {{ $motos->links() }}

        </div>

    </div>



    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>

        function confirmarEliminar(id, modelo) {

            Swal.fire({

                title: '¿Eliminar moto?',

                text: 'Se eliminará "' + modelo + '".',

                icon: 'warning',

                showCancelButton: true,

                confirmButtonColor: '#dc3545',

                cancelButtonColor: '#6c757d',

                confirmButtonText: 'Sí, eliminar',

                cancelButtonText: 'Cancelar'

            }).then((result) => {

                if (result.isConfirmed) {

                    document.getElementById('delete-form-' + id).submit();

                }

            });

        }

    </script>

</body>

</html>