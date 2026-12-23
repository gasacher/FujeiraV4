@extends('layouts.store')

@section('title', 'Preguntas frecuentes | FUJEIRA')
@section('description', 'Preguntas frecuentes de FUJEIRA: qué hay en el catálogo, cómo ves el stock, cómo pagás con Mercado Pago, cómo es el envío y cómo cambiar una remera.')
@section('canonical', \App\Support\Site::url('/faqs'))
@section('body-class', 'faqs-page')

@php
  $faqs = [
      ['q' => '¿Qué voy a encontrar en FUJEIRA?', 'a' => 'Dos líneas: remeras Fujeira Retro Series de diseño propio, en edición limitada, y cuadros de arte futbolero para tu pared.'],
      ['q' => '¿El catálogo muestra el stock?', 'a' => 'Sí. En cada remera ves solo los talles que tienen unidades. El pedido se confirma antes del despacho.'],
      ['q' => '¿Cómo es la compra y el envío?', 'a' => 'Elegís la remera o el cuadro, lo sumás al carrito, completás tus datos y pagás con Mercado Pago. Enviamos a CABA, GBA y todo el país. El envío lo paga quien compra. Después del pago te escribimos por WhatsApp para coordinar envío o retiro.'],
      ['q' => '¿Puedo cambiar una remera?', 'a' => 'Sí, si está en las mismas condiciones en que la recibiste. El cambio de talle o modelo se coordina por WhatsApp. Si el pedido es un cuadro, escribinos y lo vemos.'],
  ];
  $faqLd = [
      '@context' => 'https://schema.org',
      '@type' => 'FAQPage',
      'mainEntity' => array_map(fn ($faq) => [
          '@type' => 'Question',
          'name' => $faq['q'],
          'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
      ], $faqs),
  ];
@endphp

@section('content')
<section class="section-faqs page-shell">
  <div class="container">
    <header class="page-hero">
      <p class="eyebrow">Simple y directo</p>
      <h1 class="section-title text-center mb-2">Preguntas frecuentes</h1>
      <p class="page-hero__lead text-center mb-5">Lo que necesitás saber antes de pedir tu próxima Retro Series.</p>
    </header>
    <div class="accordion" id="faqList">
      @foreach ($faqs as $index => $faq)
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $index + 1 }}">{{ $faq['q'] }}</button>
          </h2>
          <div id="faq{{ $index + 1 }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}">
            <div class="accordion-body">{{ $faq['a'] }}</div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
<script type="application/ld+json">{!! json_encode($faqLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection
