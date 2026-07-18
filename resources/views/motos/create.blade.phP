<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <title>Agregar Moto</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Iconos Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

</head>


<body class="bg-light">


<div class="container mt-5">


    <div class="card shadow-lg border-0">


        <div class="card-header bg-dark text-white text-center">

            <h2>
                <i class="bi bi-bicycle"></i>
                Agregar nueva moto
            </h2>

        </div>



        <div class="card-body">


            <form action="/motos" method="POST">

                @csrf



                <div class="mb-3">

                    <label class="form-label">
                        <i class="bi bi-card-text"></i>
                        Modelo
                    </label>

                    <input 
                        type="text" 
                        name="modelo" 
                        class="form-control"
                        placeholder="Ejemplo: NS160"
                        required>

                </div>




                <div class="mb-3">

                    <label class="form-label">
                        <i class="bi bi-currency-dollar"></i>
                        Precio
                    </label>

                    <input 
                        type="number" 
                        name="precio"
                        class="form-control"
                        placeholder="Ejemplo: 45000"
                        required>

                </div>





                <div class="mb-3">

                    <label class="form-label">
                        <i class="bi bi-speedometer"></i>
                        Cilindraje
                    </label>

                    <input 
                        type="number" 
                        name="cilindraje"
                        class="form-control"
                        placeholder="Ejemplo: 160"
                        required>

                </div>






                <div class="mb-3">

                    <label class="form-label">
                        <i class="bi bi-building"></i>
                        Marca
                    </label>


                    <select 
                        name="marca_id" 
                        class="form-select">


                        @foreach($marcas as $marca)

                            <option value="{{ $marca->id }}">
                                {{ $marca->nombre }}
                            </option>

                        @endforeach


                    </select>


                </div>





                <div class="d-flex justify-content-between">


                    <a href="/motos" class="btn btn-secondary">

                        <i class="bi bi-arrow-left"></i>
                        Regresar

                    </a>



                    <button type="submit" class="btn btn-success">

                        <i class="bi bi-save"></i>
                        Guardar Moto

                    </button>


                </div>



            </form>


        </div>


    </div>


</div>



</body>

</html>