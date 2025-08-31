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
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-5">
    <div class="text-center">
        <h1 class="display-4">Bienvenido a tu Proyecto Laravel</h1>
        <p class="lead">Selecciona una opción del menú para comenzar.</p>
        <img src="https://laravel.com/img/logomark.min.svg" alt="Laravel" width="100">
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>