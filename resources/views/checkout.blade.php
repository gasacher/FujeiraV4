@extends('layouts.store')

@section('title', 'Tus datos | FUJEIRA')
@section('description', 'Completá tus datos y pagá con Mercado Pago. Después coordinamos el envío por WhatsApp.')
@section('canonical', \App\Support\Site::url('/checkout'))
@section('body-class', 'checkout-page')

@section('content')
<section class="page-shell">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-7">
        <div class="checkout-panel">
          <p class="eyebrow">Pago seguro</p>
          <h1 class="section-title mb-4">Tus datos</h1>
          <form method="POST" action="{{ route('checkout.store') }}">
            @csrf
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label" for="nombre">Nombre</label>
                <input class="form-control" id="nombre" name="nombre" value="{{ old('nombre') }}" required>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="apellido">Apellido</label>
                <input class="form-control" id="apellido" name="apellido" value="{{ old('apellido') }}" required>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" required>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="telefono">Teléfono</label>
                <input class="form-control" id="telefono" name="telefono" value="{{ old('telefono') }}" required>
              </div>
              <div class="col-12">
                <label class="form-label" for="direccion">Dirección de envío</label>
                <input class="form-control" id="direccion" name="direccion" value="{{ old('direccion') }}" required>
              </div>
            </div>
            <button class="cta-fujeira mt-4" type="submit">Continuar a Mercado Pago</button>
          </form>
        </div>
      </div>
      <div class="col-md-5">
        <div class="checkout-panel">
          <h2 class="section-title h4">Pedido</h2>
          <ul class="list-unstyled">
            @foreach ($lineas as $linea)
              <li class="mb-2">
                {{ $linea['cantidad'] }} × {{ $linea['product']->nombreVisible() }}
                @if ($linea['talle']) — Talle {{ $linea['talle'] }} @endif
                @if ($linea['marco']) — Marco {{ $linea['marco'] }} @endif
                — ${{ number_format($linea['subtotal'], 0, ',', '.') }}
              </li>
            @endforeach
          </ul>
          <p class="fs-4">Total: ${{ number_format($total, 0, ',', '.') }}</p>
          <p class="small">El precio es el del catálogo. Después del pago te escribimos por WhatsApp para coordinar el envío.</p>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
