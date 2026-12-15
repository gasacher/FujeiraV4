@extends('layouts.store')

@section('title', 'FUJEIRA | Remeras de diseño propio, cuadros y arte futbolero')
@section('description', 'FUJEIRA: remeras de diseño propio de Fujeira Retro Series y cuadros de arte futbolero. Edición limitada, con envío que se confirma por WhatsApp.')
@section('canonical', \App\Support\Site::url('/'))
@section('og-image', \App\Support\Site::imageAbsolute('assets/catalogo/novedades/manchester_city/manchester_city01.jpg'))
@section('body-class', 'home-page')

@push('head')
  <link rel="preload" as="image" href="{{ \App\Support\Site::image('assets/img/Logolima_transparente.png') }}">
  <link rel="preload" as="image" href="{{ \App\Support\Site::image('assets/catalogo/novedades/manchester_city/manchester_city01.jpg') }}" fetchpriority="high">
@endpush

@section('content')
@php
  $slides = [
    [
      'modifier' => 'city',
      'codigo' => 'FU-NOV-01',
      'tag' => 'Novedades',
      'title' => 'MANCHESTER<br><span>CITY</span>',
      'subtitle' => 'Novedades',
      'desc' => 'Celeste clásico, cuello polo y el sponsor Brother.',
      'feature' => 'assets/catalogo/novedades/manchester_city/manchester_city01.jpg',
      'featureAlt' => 'Manchester City – Retro 90s Brother',
      'left' => 'assets/catalogo/novedades/palmeiras/palmeiras01.jpg',
      'leftAlt' => 'Palmeiras – Retro 90s Parmalat',
      'right' => 'assets/catalogo/novedades/nigeria/nigeria01.jpg',
      'rightAlt' => 'Nigeria – Retro 90s Super Eagles',
      'eager' => true,
    ],
    [
      'modifier' => 'palmeiras',
      'codigo' => 'FU-NOV-02',
      'tag' => 'Novedades',
      'title' => '<span>PALMEIRAS</span>',
      'subtitle' => 'Novedades',
      'desc' => 'Franjas verdes y blancas, y el sponsor Parmalat.',
      'feature' => 'assets/catalogo/novedades/palmeiras/palmeiras01.jpg',
      'featureAlt' => 'Palmeiras – Retro 90s Parmalat',
      'left' => 'assets/catalogo/novedades/nigeria/nigeria01.jpg',
      'leftAlt' => 'Nigeria – Retro 90s Super Eagles',
      'right' => 'assets/catalogo/novedades/manchester_city/manchester_city01.jpg',
      'rightAlt' => 'Manchester City – Retro 90s Brother',
      'eager' => false,
    ],
    [
      'modifier' => 'nigeria',
      'codigo' => 'FU-NOV-05',
      'tag' => 'Novedades',
      'title' => '<span>NIGERIA</span>',
      'subtitle' => 'Novedades',
      'desc' => 'Verde intenso, cuello en V y el águila nigeriana.',
      'feature' => 'assets/catalogo/novedades/nigeria/nigeria01.jpg',
      'featureAlt' => 'Nigeria – Retro 90s Super Eagles',
      'left' => 'assets/catalogo/novedades/manchester_city/manchester_city01.jpg',
      'leftAlt' => 'Manchester City – Retro 90s Brother',
      'right' => 'assets/catalogo/novedades/palmeiras/palmeiras01.jpg',
      'rightAlt' => 'Palmeiras – Retro 90s Parmalat',
      'eager' => false,
    ],
  ];
@endphp

<header id="hero" class="hero-photo">
  <h1 class="visually-hidden">FUJEIRA: remeras de diseño propio, cuadros y arte futbolero</h1>
  <button class="hero-nav hero-nav--prev" type="button" aria-label="Anterior">
    <i class="bi bi-chevron-left"></i>
  </button>
  <button class="hero-nav hero-nav--next" type="button" aria-label="Siguiente">
    <i class="bi bi-chevron-right"></i>
  </button>
  @foreach ($slides as $slide)
    <div class="hero-slide hero-slide--{{ $slide['modifier'] }}">
      <div class="hero-slide__media">
        <img
          class="hero-slide__backdrop"
          src="{{ \App\Support\Site::image($slide['feature']) }}"
          alt=""
          width="1200"
          height="1600"
          @if ($slide['eager']) fetchpriority="high" @endif
          loading="{{ $slide['eager'] ? 'eager' : 'lazy' }}"
          decoding="async"
        >
        <div class="hero-slide__mockup" aria-hidden="true">
          <figure class="hero-mockup__cell">
            <img src="{{ \App\Support\Site::image($slide['left']) }}" alt="{{ $slide['leftAlt'] }}" width="1200" height="1600" loading="{{ $slide['eager'] ? 'eager' : 'lazy' }}" decoding="async">
          </figure>
          <figure class="hero-mockup__cell hero-mockup__cell--feature">
            <img src="{{ \App\Support\Site::image($slide['feature']) }}" alt="{{ $slide['featureAlt'] }}" width="1200" height="1600" loading="{{ $slide['eager'] ? 'eager' : 'lazy' }}" decoding="async">
          </figure>
          <figure class="hero-mockup__cell">
            <img src="{{ \App\Support\Site::image($slide['right']) }}" alt="{{ $slide['rightAlt'] }}" width="1200" height="1600" loading="{{ $slide['eager'] ? 'eager' : 'lazy' }}" decoding="async">
          </figure>
        </div>
      </div>
      <div class="hero-slide__content">
        <div class="hero-slide__left">
          <span class="hero-slide__tag">{{ $slide['tag'] }}</span>
          <h2 class="hero-slide__title">{!! $slide['title'] !!}</h2>
          <p class="hero-slide__subtitle">{{ $slide['subtitle'] }}</p>
          <div class="hero-slide__divider"></div>
          <p class="hero-slide__desc">{{ $slide['desc'] }}</p>
        </div>
        <div class="hero-slide__right">
          <a href="{{ route('producto.show', $slide['codigo']) }}" class="hero-slide__cta">Ver modelo →</a>
        </div>
      </div>
    </div>
  @endforeach
</header>

<section id="novedades" class="section-destacados pt-4 pb-2">
  <div class="container">
    <h2 class="section-title text-center mb-2">Novedades</h2>
    <p class="home-kicker text-center mb-4">Remeras nuevas</p>
    @if ($novedades->isEmpty())
      <p class="text-center mb-4">Las próximas remeras van a aparecer acá.</p>
    @else
      <div class="row g-4 mb-4">
        @foreach ($novedades as $producto)
          <div class="col-6 col-md-4">@include('partials.product-card', ['producto' => $producto, 'cardClass' => 'featured-card', 'loading' => 'eager'])</div>
        @endforeach
      </div>
    @endif
    <div class="text-center mt-3">
      <a href="{{ route('catalogo', ['categoria' => 'novedades']) }}" class="cta-fujeira">Ver novedades</a>
    </div>
  </div>
</section>

<section id="buscador" class="pt-4 pb-2">
  <div class="container">
    <form class="catalog-search mb-0 d-flex justify-content-center" action="{{ route('catalogo') }}" method="get" role="search">
      <div class="search-field">
        <label class="visually-hidden" for="searchInput">Buscar en la tienda</label>
        <div class="input-group">
          <span class="input-group-text bg-dark text-light border-secondary"><i class="bi bi-search"></i></span>
          <input type="search" id="searchInput" name="q" class="form-control bg-dark text-light border-secondary" placeholder="Buscar remera, cuadro, diseño..." autocomplete="off">
        </div>
        <div id="searchLive" class="search-live" hidden></div>
      </div>
    </form>
    <script type="application/json" id="catalogIndex">{!! json_encode($indice, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
  </div>
</section>

<section id="destacados" class="section-destacados pt-4 pb-5">
  <div class="container">
    <h2 class="section-title text-center mb-2">Destacados</h2>
    <p class="home-kicker text-center mb-4">Fujeira Retro Series</p>
    <div class="row g-4 mb-4">
      @foreach ($remeras as $producto)
        <div class="col-6 col-md-3">@include('partials.product-card', ['producto' => $producto, 'cardClass' => 'featured-card'])</div>
      @endforeach
    </div>
    <div class="text-center mt-3">
      <a href="{{ route('catalogo', ['categoria' => 'Fujeira Retro Series']) }}" class="cta-fujeira">Ver Retro Series</a>
    </div>
  </div>
</section>

<section class="section-featured-cuadros py-5">
  <div class="container">
    <h2 class="section-title text-light mb-4">Cuadros destacados</h2>
    <div class="row g-4">
      @foreach ($cuadros as $producto)
        <div class="col-6 col-md-3">@include('partials.product-card', ['producto' => $producto, 'cardClass' => 'cuadro-card'])</div>
      @endforeach
    </div>
  </div>
</section>

<section id="como-funciona" class="section-how">
  <div class="container">
    <div class="howto-header"><h2 class="howto-title">Cómo funciona</h2></div>
    <div class="howto-grid">
      <div class="howto-step"><span class="step-number">01</span><h3 class="step-title">Elegís la camiseta</h3><p class="step-caption">No cualquiera. La que te encuentra.</p></div>
      <div class="howto-step"><span class="step-number">02</span><h3 class="step-title">La sumás al carrito</h3><p class="step-caption">Abonás por Mercado Pago.</p></div>
      <div class="howto-step"><span class="step-number">03</span><h3 class="step-title">Nos WhatsAppeamos</h3><p class="step-caption">Confirmamos los detalles de tu pedido.</p></div>
      <div class="howto-step"><span class="step-number">04</span><h3 class="step-title">Llega tu Fujeira</h3><p class="step-caption">Recibís tu pedido con el sello Retro Series.</p></div>
    </div>
  </div>
</section>

<section class="instagram-strip">
  <div class="container">
    <div class="fj-pill">Comunidad FUJEIRA</div>
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
      <h2 class="section-title mb-0">Seguinos en Instagram</h2>
      <a href="https://instagram.com/fujeirastore" target="_blank" rel="noopener noreferrer" class="cta-fujeira d-inline-flex align-items-center gap-2">@fujeirastore</a>
    </div>
    <div class="insta-grid">
      @foreach ([
        ['assets/img/ig1.png', 'Post de FUJEIRA: remera Retro Series Diablos Rojos'],
        ['assets/img/ig2.png', 'Post de FUJEIRA: detalle de diseño Retro Series'],
        ['assets/img/ig3.png', 'Post de FUJEIRA: comunidad de hinchas con sus remeras'],
        ['assets/img/ig4.png', 'Post de FUJEIRA: nueva colección de cuadros'],
        ['assets/img/ig5.png', 'Post de FUJEIRA: remera Retro Series Los Xeneizes'],
        ['assets/img/ig6.png', 'Post de FUJEIRA: detrás de escena del proceso de diseño'],
      ] as [$foto, $alt])
        <div class="insta-item">
          <a class="insta-link" href="https://instagram.com/fujeirastore" target="_blank" rel="noopener noreferrer" aria-label="{{ $alt }}">
            <img src="{{ \App\Support\Site::image($foto) }}" alt="{{ $alt }}" width="600" height="600" loading="lazy" decoding="async">
          </a>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endsection
