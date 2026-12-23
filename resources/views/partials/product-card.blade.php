@php
  $serieNumero = $serieNumero ?? app(\App\Catalog\Catalog::class)->numeroSerie($producto);
  $esRetro = strcasecmp($producto->categoria, 'Fujeira Retro Series') === 0;
@endphp
<article class="catalog-product-card {{ $cardClass ?? '' }} {{ $producto->sinStock() ? 'catalog-product-card--no-stock' : '' }}" data-search="{{ $producto->nombreVisible() }} {{ $producto->codigo }} {{ $producto->categoria }}">
  <a href="{{ route('producto.show', $producto->codigo) }}" class="catalog-card-link text-decoration-none">
    <figure class="card__media catalog-img-wrapper mb-0">
      <img src="{{ $producto->fotoPublica() }}" alt="{{ $producto->nombreVisible() }}" width="800" height="1200" loading="lazy" decoding="async">
      @if ($producto->sinStock())
        <span class="card__tag catalog-card__badge catalog-card__badge--no-stock">Sin stock</span>
      @elseif ($producto->preventa)
        <span class="card__tag catalog-card__badge catalog-card__badge--preventa">Preventa</span>
      @elseif ($esRetro)
        <span class="card__tag">Edición limitada</span>
      @endif
      @if ($serieNumero)
        <span class="card__num">Nº{{ str_pad((string) $serieNumero, 2, '0', STR_PAD_LEFT) }}</span>
      @endif
    </figure>
    <div class="card__info catalog-info">
      <div>
        <h3 class="card__title catalog-product-name">{{ $producto->nombreVisible() }}</h3>
        <p class="card__meta catalog-product-category {{ $esRetro ? 'catalog-product-category--retro-series' : '' }}">
          @if ($producto->esRemera())
            Algodón 100% · Diseño propio
          @else
            {{ $producto->categoria }}
          @endif
        </p>
      </div>
      <div class="card__price">${{ number_format($producto->precio, 0, ',', '.') }}</div>
    </div>
    <span class="card__cta">Ver modelo <span>→</span></span>
  </a>
</article>
