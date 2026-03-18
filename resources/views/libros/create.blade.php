<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    @extends('layouts.app')

    @section('content')
    <h1><i class="fa-jelly-duo fa-regular fa-user"></i>Agregar nuevo libro</h1>

    <form action="{{ route('libros.store') }}" method="POST">
        <!--Manejo de la informacion por parte de laravel -->
        @csrf

        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-regular fa-user"></i></i></span>
            <input type="text" name="nombre" placeholder="Nombre" class="form-control">
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-brands fa-the-red-yeti"></i></i></span>
            <input type="text" name="autor" placeholder="Autor" class="form-control">
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-house"></i></i></span>
        <input type="text" name="editorial" placeholder="Editorial" class="form-control">
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1"><i class="fa-brands fa-cash-app"></i></span>
        <input type="number" name="precio" placeholder="Precio" class="form-control">
        </div>

        <br><br>
        <button type="submit" class="btn btn-outline-primary"><i class="fa-solid fa-floppy-disk"></i>Guardar</button>
    </form>

    @endsection

</body>
</html>