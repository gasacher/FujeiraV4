@php
  $priceClass = $priceClass ?? 'price-text';
  $showCuotas = $showCuotas ?? false;
@endphp
<p class="{{ $priceClass }}">
  @if ($producto->precioAnterior)
    <span class="catalog-price__before">${{ number_format($producto->precioAnterior, 0, ',', '.') }}</span>
  @endif
  <span class="price-now">${{ number_format($producto->precio, 0, ',', '.') }}</span>
  @if ($producto->porcentajeOff() > 0)
    <span class="price-off">{{ $producto->porcentajeOff() }}% OFF</span>
  @endif
</p>
@if ($showCuotas)
  <p class="price-cuotas">{{ $producto->textoCuotas() }}</p>
@endif
