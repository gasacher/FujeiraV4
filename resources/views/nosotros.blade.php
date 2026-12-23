@extends('layouts.store')

@section('title', 'Nosotros | FUJEIRA')
@section('description', 'FUJEIRA diseña remeras Retro Series y cuadros de arte futbolero. Diseños que nacen del apodo, la fecha y la mística de la tribuna.')
@section('canonical', \App\Support\Site::url('/nosotros'))
@section('body-class', 'inner-page nosotros-page')

@section('content')
<section class="page-shell">
  <div class="container container-nosotros">
    <header class="nosotros-hero">
      <div class="nosotros-hero__panel">
        <p class="eyebrow">Fujeira Retro Series</p>
        <h1 class="section-title nosotros-hero__title text-center">Nosotros</h1>
        <p class="nosotros-hero__lead text-center mb-3">Diseños que nacen de nosotros.</p>
        <p class="nosotros-hero__tagline text-center mb-0 mx-auto">El apodo. La fecha. La mística que nunca se estampó.</p>
      </div>
    </header>
    <div class="row g-4 mt-4 align-items-center">
      <div class="col-md-6">
        <figure class="nosotros-figure">
          <img src="{{ \App\Support\Site::image('assets/img/retroseries_serie01.png') }}" alt="Fujeira Retro Series" class="img-fluid" width="900" height="1200" loading="lazy" decoding="async">
        </figure>
      </div>
      <div class="col-md-6 nosotros-copy">
        <p>FUJEIRA hace remeras de diseño propio y cuadros de arte futbolero. La Retro Series toma un apodo, una fecha o un color de tribuna y lo convierte en una prenda de edición limitada.</p>
        <p>Cada remera es ilustración propia, en serigrafía vintage sobre algodón 100%. Los cuadros son para tu pared: piezas para colgar, con marco a elección.</p>
        <p>Si te representa, la elegís, la sumás al carrito y coordinamos el envío por WhatsApp.</p>
        <a class="cta-fujeira" href="{{ route('catalogo') }}">Ver el catálogo</a>
      </div>
    </div>
  </div>
</section>
@endsection
