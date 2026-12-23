@extends('layouts.store')

@section('title', 'Pago | FUJEIRA')
@section('description', 'Estado de tu pago en FUJEIRA. Después coordinamos el envío por WhatsApp.')
@section('canonical', \App\Support\Site::url('/pago/'.$estado))
@section('body-class', 'pago-page')

@section('content')
<section class="page-shell">
  <div class="container text-center">
    <div class="checkout-panel pago-panel">
    @if ($estado === 'exitoso')
      <h1 class="section-title">Pago recibido</h1>
      <p>Mercado Pago registró el pago. Te vamos a escribir por WhatsApp para coordinar el envío.</p>
    @elseif ($estado === 'pendiente')
      <h1 class="section-title">Pago pendiente</h1>
      <p>El pago todavía no se acreditó. Cuando se confirme, seguimos con tu pedido.</p>
    @else
      <h1 class="section-title">El pago no se completó</h1>
      <p>Podés volver al catálogo e intentarlo de nuevo.</p>
    @endif

    @if ($pedido)
      <p>Pedido <strong>{{ $pedido->numero }}</strong> — {{ str_replace('_', ' ', $pedido->estado) }}.</p>
      <p>Total ${{ number_format($pedido->total, 0, ',', '.') }}</p>
    @endif

    <a class="cta-fujeira" href="{{ route('catalogo') }}">Volver al catálogo</a>
    </div>
  </div>
</section>
@endsection
