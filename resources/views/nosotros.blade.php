@extends('layouts.store')

@section('title', 'Nosotros | FUJEIRA')
@section('description', 'FUJEIRA diseña remeras oversize Retro Series y cuadros de arte futbolero. Diseños propios, tiradas chicas y mística de tribuna.')
@section('canonical', \App\Support\Site::url('/nosotros'))
@section('body-class', 'inner-page nosotros-page')

@section('content')
<section class="py-5">
  <div class="container container-nosotros">
    <header class="nosotros-hero">
      <div class="nosotros-hero__panel">
        <h1 class="section-title nosotros-hero__title text-center">Nosotros</h1>
        <p class="nosotros-hero__lead text-center mb-3">Diseños que nacen de nosotros.</p>
        <p class="nosotros-hero__tagline text-center mb-0 mx-auto">«FUJEIRA. Como lo dijo el Diego. Si así lo dijo, así queda.»</p>
      </div>
    </header>
    <div class="row g-4 mt-4 align-items-center">
      <div class="col-md-6">
        <img src="{{ \App\Support\Site::image('assets/img/retroseries_serie01.png') }}" alt="Fujeira Retro Series" class="img-fluid" width="900" height="1200" loading="lazy" decoding="async">
      </div>
      <div class="col-md-6 nosotros-copy">
        <p>Fujeira nació entre partidos viejos, charlas de sobremesa y ganas de ponerse algo que diga de qué cuadro sos sin caer en la camiseta de siempre.</p>
        <p>En Retro Series agarramos un apodo, una fecha y la mística de cada tribuna para ilustrarlos desde cero en serigrafía vintage sobre remeras oversize 100% algodón. Diseños propios, tiradas chicas y cero molde repetido. Si te representa, ya sabés cuál es la tuya.</p>
        <a class="cta-fujeira" href="{{ route('catalogo') }}">Ver el catálogo</a>
      </div>
    </div>
  </div>
</section>
@endsection
