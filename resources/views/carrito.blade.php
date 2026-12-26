@extends('layouts.store')

@section('title', 'Carrito | FUJEIRA')
@section('description', 'Tu carrito en FUJEIRA. Envíos a CABA, GBA y Provincia de Buenos Aires.')
@section('canonical', \App\Support\Site::url('/carrito'))

@section('content')
<section class="py-5">
  <div class="container">
    <h1 class="section-title mb-4">Tu carrito</h1>
    @if ($lineas === [])
      <p>Tu carrito está vacío.</p>
      <a class="cta-fujeira" href="{{ route('catalogo') }}">Ver catálogo</a>
    @else
      @foreach ($lineas as $index => $linea)
        <div class="cart-item cart-item--store mb-3">
          <img src="{{ $linea['product']->fotoPublica() }}" alt="" width="72" class="cart-item-img">
          <div class="cart-item-info">
            <p class="cart-item-name mb-1">{{ $linea['product']->nombreVisible() }}</p>
            <p class="mb-1">
              @if ($linea['marco']) Marco: {{ $linea['marco'] }} @elseif ($linea['talle']) Talle: {{ $linea['talle'] }} @endif
            </p>
            <p class="mb-0">${{ number_format($linea['subtotal'], 0, ',', '.') }}</p>
          </div>
          <div class="cart-item-actions">
            <form method="POST" action="{{ route('carrito.update', $index) }}" class="cart-item-update">
              @csrf
              @method('PATCH')
              <input class="form-control" type="number" name="cantidad" min="0" max="10" value="{{ $linea['cantidad'] }}" aria-label="Cantidad">
              <button class="btn btn-outline-light" type="submit">Actualizar</button>
            </form>
            <form method="POST" action="{{ route('carrito.remove', $index) }}">
              @csrf
              @method('DELETE')
              <button class="btn btn-outline-danger" type="submit">Quitar</button>
            </form>
          </div>
        </div>
      @endforeach
      <p class="fs-4 text-end">Total: ${{ number_format($total, 0, ',', '.') }}</p>
      <p class="text-end small mb-1">3 cuotas sin interés de {{ \App\Catalog\Product::formatearPesos((int) round($total / 3)) }} con cualquier tarjeta vía Mercado Pago.</p>
      <p class="text-end small mb-3">También aceptamos transferencia bancaria. El envío se coordina por WhatsApp después del pago.</p>
      <p class="text-end small mb-3">Enviamos a CABA, GBA y Provincia de Buenos Aires. El envío lo paga el comprador, demora 5 a 7 días hábiles y el costo se confirma por WhatsApp antes del despacho.</p>
      <div class="d-flex justify-content-end flex-wrap gap-3">
        <a class="cta-fujeira-outline" href="{{ route('catalogo') }}">Seguir comprando</a>
        <a class="cta-fujeira" href="{{ route('checkout.show') }}">Pagar con Mercado Pago</a>
      </div>
    @endif
  </div>
</section>
@endsection
