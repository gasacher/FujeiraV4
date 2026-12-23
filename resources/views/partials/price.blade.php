@php
  $priceClass = $priceClass ?? 'price-text';
  $showCuotas = $showCuotas ?? false;
@endphp
<p class="{{ $priceClass }}">
  @if ($producto->tieneRebaja())
    <span class="price-was">{{ $producto->precioOriginalFormateado() }}</span>
  @endif
  <span class="price-now">{{ $producto->precioFormateado() }}</span>
  @if ($producto->tieneRebaja())
    <span class="price-off">{{ $producto->porcentajeOff() }}% OFF</span>
  @endif
</p>
@if ($showCuotas)
  <p class="price-cuotas">{{ $producto->textoCuotas() }}</p>
@endif
