@extends('layouts.store')

@section('title', 'Carrito | FUJEIRA')
@section('description', 'Tu carrito en FUJEIRA. Después del pago coordinamos el envío por WhatsApp.')
@section('canonical', \App\Support\Site::url('/carrito'))
@section('body-class', 'cart-page')

@section('content')
<section class="page-shell">
  <div class="container">
    <header class="page-hero">
      <p class="eyebrow">Tu pedido</p>
      <h1 class="section-title mb-4">Tu carrito</h1>
    </header>
    @if ($lineas === [])
      <div class="cart-empty">
        <p>Todavía no sumaste nada.</p>
        <a class="cta-fujeira" href="{{ route('catalogo') }}">Ver el catálogo</a>
      </div>
    @else
      <div class="cart-panel">
        @foreach ($lineas as $index => $linea)
          <div class="cart-item d-flex gap-3 align-items-center mb-3">
            <img src="{{ $linea['product']->fotoPublica() }}" alt="" width="72" class="cart-item-img">
            <div class="flex-grow-1">
              <p class="cart-item-name mb-1">{{ $linea['product']->nombreVisible() }}</p>
              <p class="mb-1">
                @if ($linea['marco']) Marco: {{ $linea['marco'] }} @elseif ($linea['talle']) Talle: {{ $linea['talle'] }} @endif
              </p>
              <p class="mb-0">${{ number_format($linea['subtotal'], 0, ',', '.') }}</p>
            </div>
            <form method="POST" action="{{ route('carrito.update', $index) }}" class="d-flex gap-2">
              @csrf
              @method('PATCH')
              <input class="form-control" style="width:5rem" type="number" name="cantidad" min="0" max="10" value="{{ $linea['cantidad'] }}">
              <button class="btn btn-outline-light" type="submit">Actualizar</button>
            </form>
            <form method="POST" action="{{ route('carrito.remove', $index) }}">
              @csrf
              @method('DELETE')
              <button class="btn btn-outline-danger" type="submit">Quitar</button>
            </form>
          </div>
        @endforeach
        <p class="fs-4 text-end">Total: ${{ number_format($total, 0, ',', '.') }}</p>
        <p class="text-end small mb-3">Después del pago te escribimos por WhatsApp para coordinar el envío.</p>
        <div class="d-flex justify-content-end flex-wrap gap-3">
          <a class="cta-fujeira-outline" href="{{ route('catalogo') }}">Seguir comprando</a>
          <a class="cta-fujeira" href="{{ route('checkout.show') }}">Pagar con Mercado Pago</a>
        </div>
      </div>
    @endif
  </div>
</section>
@endsection
