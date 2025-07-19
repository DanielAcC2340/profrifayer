@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
<h2>Bienvenido a la página principal</h2>
    <p>Este es el contenido principal.</p>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Inicio</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="#">Servicios</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Productos</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Contacto</a></li>
      </ul>
    </div>
  </div>
</nav>

@endsection
@section('carrusel')
<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <div class="carousel-indicators">
  <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"></button>
  <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></button>
  <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></button>
  <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="3"></button>
  <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="4"></button>
  <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="5"></button>
  <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="6"></button>
  <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="7"></button>
  <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="8"></button>
  <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="9"></button>
</div>

  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="{{ asset('images/ima1.png') }}" class="d-block w-100" alt="Primera imagen">
    </div>
    <div class="carousel-item">
      <img src="{{ asset('images/ima2.png') }}" class="d-block w-100" alt="Segunda imagen">
    </div>
    <div class="carousel-item">
      <img src="{{ asset('images/ima3.png') }}" class="d-block w-100" alt="Tercera imagen">
    </div>
    <div class="carousel-item ">
      <img src="{{ asset('images/ima4.png') }}" class="d-block w-100" alt="Cuarta imagen">
    </div>
    <div class="carousel-item ">
      <img src="{{ asset('images/ima5.png') }}" class="d-block w-100" alt="Quinta imagen">
    </div>
    <div class="carousel-item ">
      <img src="{{ asset('images/ima6.png') }}" class="d-block w-100" alt="Sexta imagen">
    </div>
    <div class="carousel-item ">
      <img src="{{ asset('images/ima7.png') }}" class="d-block w-100" alt="Septima imagen">
    </div>
    <div class="carousel-item ">
      <img src="{{ asset('images/ima8.png') }}" class="d-block w-100" alt="Octava imagen">
    </div>
    <div class="carousel-item ">
      <img src="{{ asset('images/ima9.png') }}" class="d-block w-100" alt="Novena imagen">
    </div>
    <div class="carousel-item ">
      <img src="{{ asset('images/ima10.png') }}" class="d-block w-100" alt="Decima imagen">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

@endsection