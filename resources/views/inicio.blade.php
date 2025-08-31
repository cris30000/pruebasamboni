<!-- filepath: resources/views/menu.blade.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú de Inicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Ejercicios LARAVEL</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="{{ url('saludo') }}">Saludo</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ url('suma/5/3') }}">Suma</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ url('frmmultiplicar') }}">Multiplicar</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ url('frmcuadratica') }}">Ecuación Cuadrática</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('category.index') }}">Categorías</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Más opciones
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="{{ route('roles.index') }}">Roles</a></li>
            <li><a class="dropdown-item" href="#">Opción 2</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Otra opción</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card text-white bg-success h-100">
                <div class="card-body">
                    <h5 class="card-title">Saludo</h5>
                    <p class="card-text">Ejercicio para mostrar un saludo personalizado.</p>
                    <a href="{{ url('saludo') }}" class="btn btn-light">Ir al ejercicio</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-primary h-100">
                <div class="card-body">
                    <h5 class="card-title">Suma</h5>
                    <p class="card-text">Suma dos números enviados por la URL.</p>
                    <a href="{{ url('suma/5/3') }}" class="btn btn-light">Ir al ejercicio</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning h-100">
                <div class="card-body">
                    <h5 class="card-title">Multiplicar</h5>
                    <p class="card-text">Genera la tabla de multiplicar de un número.</p>
                    <a href="{{ url('frmmultiplicar') }}" class="btn btn-light">Ir al ejercicio</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-danger h-100">
                <div class="card-body">
                    <h5 class="card-title">Ecuación Cuadrática</h5>
                    <p class="card-text">Resuelve ecuaciones cuadráticas con los valores ingresados.</p>
                    <a href="{{ url('frmcuadratica') }}" class="btn btn-light">Ir al ejercicio</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-info h-100">
                <div class="card-body">
                    <h5 class="card-title">Categorías</h5>
                    <p class="card-text">Gestión de categorías y productos.</p>
                    <a href="{{ route('category.index') }}" class="btn btn-light">Ir al ejercicio</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-secondary h-100">
                <div class="card-body">
                    <h5 class="card-title">Roles</h5>
                    <p class="card-text">Gestión de roles de usuario.</p>
                    <a href="{{ route('roles.index') }}" class="btn btn-light">Ir al ejercicio</a>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>