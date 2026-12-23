@extends('layouts.store')

@section('title', 'FUJEIRA | Remeras de diseño propio, cuadros y arte futbolero')
@section('description', 'FUJEIRA: remeras de diseño propio de Fujeira Retro Series y cuadros de arte futbolero. Edición limitada, con envío que se confirma por WhatsApp.')
@section('canonical', \App\Support\Site::url('/'))
@section('og-image', $heroProductos->first()?->fotoAbsoluta() ?? \App\Support\Site::imageAbsolute('assets/catalogo/retro_series/diablos_rojos/diablos_rojos02.png'))
@section('body-class', 'home-page')

@php
  $heroPrimero = $heroProductos->first();
@endphp

@push('head')
  <link rel="preload" as="image" href="{{ \App\Support\Site::image('assets/img/Logolima_transparente.png') }}">
  @if ($heroPrimero)
    <link rel="preload" as="image" href="{{ $heroPrimero->fotoPublica() }}" fetchpriority="high">
  @endif
@endpush

@section('content')
@if ($heroPrimero)
  @php
    $heroTotal = $heroProductos->count();
    $heroNombres = $heroProductos->map(fn ($producto) => $producto->nombreVisible())->values();
  @endphp
  <section id="hero" class="hero" data-hero-series data-hero-total="{{ $heroTotal }}">
    <div class="wrap hero__in">
      <div class="hero__copy">
        <div class="eyebrow hero__eyebrow"><span class="eyebrow__dot"></span>DISEÑOS PROPIOS · EDICIÓN LIMITADA</div>
        @foreach ($heroProductos as $index => $producto)
          @php
            $titulo = mb_strtoupper($producto->nombreVisible());
            $partes = preg_split('/\s+/', $titulo) ?: [$titulo];
            $bajada = $heroCopy[$producto->codigo] ?? $producto->descripcionPublica();
          @endphp
          <div class="hero__slide {{ $index === 0 ? 'is-active' : '' }}" data-hero-slide="{{ $index }}" @if ($index !== 0) hidden @endif>
            @if ($index === 0)
              <h1 class="hero__title">
            @else
              <p class="hero__title">
            @endif
              @if (count($partes) >= 3)
                {{ implode(' ', array_slice($partes, 0, -1)) }}<br>{{ $partes[count($partes) - 1] }}
              @else
                {{ $titulo }}
              @endif
            @if ($index === 0)
              </h1>
            @else
              </p>
            @endif
            <p class="hero__sub">{{ $bajada }}</p>
            <div class="hero__ctas">
              <a class="cta-fujeira btn--primary" href="{{ route('producto.show', $producto->codigo) }}">VER MODELO <span>→</span></a>
              <a class="link-underline" href="#retro-series">Ver toda la Retro Series</a>
            </div>
          </div>
        @endforeach
        @if ($heroTotal > 1)
          <div class="hero__slides">
            <span class="hero__count"><span data-hero-current>01</span> <i>/ {{ str_pad((string) $heroTotal, 2, '0', STR_PAD_LEFT) }}</i></span>
            <span class="hero__bar" aria-hidden="true"><b data-hero-progress style="width: {{ 100 / $heroTotal }}%"></b></span>
            <span class="hero__names">
              @foreach ($heroProductos as $index => $producto)
                <button type="button" class="hero__name {{ $index === 0 ? 'is-active' : '' }}" data-hero-goto="{{ $index }}">{{ $producto->nombreVisible() }}</button>@if (! $loop->last)<span aria-hidden="true"> · </span>@endif
              @endforeach
            </span>
          </div>
        @endif
      </div>
      <div class="hero__media-stack">
        @foreach ($heroProductos as $index => $producto)
          <figure class="hero__media {{ $index === 0 ? 'is-active' : '' }}" data-hero-media="{{ $index }}" @if ($index !== 0) hidden @endif>
            <img
              src="{{ $producto->fotoPublica() }}"
              alt="Remera Fujeira Retro Series {{ $producto->nombreVisible() }}"
              width="824"
              height="1236"
              @if ($index === 0) fetchpriority="high" @endif
              loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
              decoding="async"
            >
          </figure>
        @endforeach
      </div>
    </div>
  </section>
@endif

<section id="retro-series" class="catalog">
  <div class="wrap">
    <div class="catalog__head">
      <div>
        <div class="eyebrow">Colección 2026 · {{ $remeras->count() }} modelos</div>
        <h2 class="catalog__title">RETRO SERIES</h2>
        <p class="catalog__sub">El apodo. La fecha. La mística que nunca se estampó.</p>
      </div>
      <a class="link-underline catalog__all" href="{{ route('catalogo', ['categoria' => 'Fujeira Retro Series']) }}">Ver catálogo completo →</a>
    </div>
    <div class="grid">
      @foreach ($remeras as $producto)
        @include('partials.product-card', [
          'producto' => $producto,
          'cardClass' => $loop->first ? 'card--feature' : '',
          'serieNumero' => app(\App\Catalog\Catalog::class)->numeroSerie($producto),
        ])
      @endforeach
    </div>
  </div>
</section>

<section id="como-funciona" class="how">
  <div class="wrap">
    <div class="how__head">
      <div class="eyebrow">Simple y directo</div>
      <h2 class="how__title">CÓMO FUNCIONA</h2>
    </div>
    <div class="how__grid">
      <div class="step" tabindex="0"><span class="step__n">01</span><h3 class="step__t">Elegís tu remera</h3><p class="step__d">Diseños propios en edición limitada. La que te representa.</p></div>
      <div class="step" tabindex="0"><span class="step__n">02</span><h3 class="step__t">La sumás al carrito</h3><p class="step__d">Abonás fácil y seguro por Mercado Pago.</p></div>
      <div class="step" tabindex="0"><span class="step__n">03</span><h3 class="step__t">Coordinamos el envío</h3><p class="step__d">Te escribimos por WhatsApp para definir envío o retiro y seguir tu pedido.</p></div>
      <div class="step" tabindex="0"><span class="step__n">04</span><h3 class="step__t">Llega tu Fujeira</h3><p class="step__d">Recibís tu prenda con el sello Retro Series.</p></div>
    </div>
  </div>
</section>

<section class="instagram-strip">
  <div class="wrap">
    <div class="instagram-strip__head">
      <div>
        <div class="eyebrow">Comunidad FUJEIRA</div>
        <h2 class="catalog__title">Seguinos en Instagram</h2>
      </div>
      <a href="https://instagram.com/fujeirastore" target="_blank" rel="noopener noreferrer" class="cta-fujeira">@fujeirastore</a>
    </div>
    <div class="insta-grid">
      @foreach ([
        ['assets/img/ig1.png', 'Post de FUJEIRA: El Fortín Retro Series en un bar de Vélez'],
        ['assets/img/ig2.png', 'Post de FUJEIRA: remera El Fortín en la tribuna'],
        ['assets/img/ig3.png', 'Post de FUJEIRA: ilustración El Fortín, Orgullo de Liniers'],
        ['assets/img/ig4.png', 'Post de FUJEIRA: remera Retro Series en un bar de San Lorenzo'],
        ['assets/img/ig5.png', 'Post de FUJEIRA: ilustración Cuervos, El Ciclón de Boedo'],
        ['assets/img/ig6.png', 'Post de FUJEIRA: remera Cuervos en la calle'],
      ] as [$foto, $alt])
        <div class="insta-item">
          <a class="insta-link" href="https://instagram.com/fujeirastore" target="_blank" rel="noopener noreferrer" aria-label="{{ $alt }}">
            <img src="{{ \App\Support\Site::image($foto) }}" alt="{{ $alt }}" width="800" height="800" loading="lazy" decoding="async">
          </a>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endsection
