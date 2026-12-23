<!DOCTYPE html>
<html lang="es-AR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  @php
    $pageTitle = trim($__env->yieldContent('title'));
    if ($pageTitle === '') {
        $pageTitle = 'FUJEIRA | Remeras Retro Series de diseño propio';
    }
    $pageDescription = trim($__env->yieldContent('description'));
    if ($pageDescription === '') {
        $pageDescription = 'FUJEIRA: remeras Retro Series de diseño propio y cuadros de arte futbolero. Edición limitada, con envío que se coordina por WhatsApp.';
    }
    $canonical = trim($__env->yieldContent('canonical'));
    if ($canonical === '') {
        $canonical = \App\Support\Site::url(request()->getPathInfo() ?: '/');
    }
    $ogImage = trim($__env->yieldContent('og-image'));
    if ($ogImage === '') {
        $ogImage = \App\Support\Site::imageAbsolute('assets/img/Logolima_transparente.png');
    }
    $ogType = trim($__env->yieldContent('og-type')) ?: 'website';
    $navItems = [
        ['route' => 'home', 'label' => 'Inicio', 'match' => ['home']],
        ['route' => 'catalogo', 'label' => 'Catálogo', 'match' => ['catalogo', 'producto.show']],
        ['route' => 'nosotros', 'label' => 'Nosotros', 'match' => ['nosotros']],
        ['route' => 'faqs', 'label' => 'FAQs', 'match' => ['faqs']],
        ['route' => 'contacto', 'label' => 'Contacto', 'match' => ['contacto']],
    ];
  @endphp
  <title>{{ $pageTitle }}</title>
  <meta name="description" content="{{ $pageDescription }}">
  <link rel="canonical" href="{{ $canonical }}">
  <meta property="og:locale" content="es_AR">
  <meta property="og:site_name" content="FUJEIRA">
  <meta property="og:type" content="{{ $ogType }}">
  <meta property="og:title" content="{{ $pageTitle }}">
  <meta property="og:description" content="{{ $pageDescription }}">
  <meta property="og:url" content="{{ $canonical }}">
  <meta property="og:image" content="{{ $ogImage }}">
  <meta property="og:image:alt" content="{{ $pageTitle }}">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="{{ $pageTitle }}">
  <meta name="twitter:description" content="{{ $pageDescription }}">
  <meta name="twitter:image" content="{{ $ogImage }}">
  <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon-site.png') }}">
  <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="{{ asset('css/main.css') }}?v=tienda8">
  @stack('head')
</head>
<body class="@yield('body-class')">
  <a class="skip-to-content" href="#contenido-principal">Saltar al contenido</a>

  <div class="announce">DISEÑOS PROPIOS EN EDICIÓN LIMITADA · ENVÍOS A CABA, GBA Y TODO EL PAÍS</div>

  <header class="site-header">
    <nav class="navbar navbar-expand-lg navbar-dark navbar-fujeira">
      <div class="wrap nav__in">
        <a class="navbar-brand nav__logo" href="{{ route('home') }}">
          <img src="{{ \App\Support\Site::image('assets/img/Logolima_transparente.png') }}" class="logo-fujeira" alt="FUJEIRA Retro Store" width="64" height="64">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Abrir menú">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
          <ul class="navbar-nav nav__links">
            @foreach ($navItems as $item)
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs(...$item['match']) ? 'is-active' : '' }}" href="{{ route($item['route']) }}">{{ $item['label'] }}</a>
              </li>
            @endforeach
          </ul>
          <a class="nav__cart" href="{{ route('carrito.show') }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 8h14l-1.2 12H6.2L5 8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>
            Carrito <span id="cartCount">({{ $cartCount }})</span>
          </a>
        </div>
      </div>
    </nav>
  </header>

  <main id="contenido-principal">
    @if ($errors->any())
      <div class="wrap mt-4">
        <div class="alert alert-warning" role="alert">{{ $errors->first() }}</div>
      </div>
    @endif
    @if (session('ok'))
      <div class="wrap mt-4">
        <div class="alert alert-success" role="alert">{{ session('ok') }}</div>
      </div>
    @endif
    @yield('content')
  </main>

  <footer class="footer-fujeira">
    <div class="wrap">
      <div class="footer__in">
        <div class="footer__brand">
          <img src="{{ \App\Support\Site::image('assets/img/Logolima_transparente.png') }}" class="footer-logo" alt="FUJEIRA Retro Store" width="74" height="74" loading="lazy" decoding="async">
          <p class="footer-claim">“FUJEIRA. Como lo dijo el Diego.<br>Si así lo dijo, así queda.”</p>
        </div>
        <nav class="footer__links" aria-label="Pie de página">
          <a href="{{ route('home') }}" class="footer-link">Inicio</a>
          <a href="{{ route('catalogo') }}" class="footer-link">Catálogo</a>
          <a href="{{ route('nosotros') }}" class="footer-link">Nosotros</a>
          <a href="{{ route('faqs') }}" class="footer-link">FAQs</a>
          <a href="{{ route('contacto') }}" class="footer-link">Contacto</a>
        </nav>
        <div class="footer__contact">
          <a href="mailto:fujeiraretrostore@gmail.com">fujeiraretrostore@gmail.com</a>
          <div class="footer__socials">
            <a href="https://instagram.com/fujeirastore" target="_blank" rel="noopener noreferrer" class="footer-social" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
            <a href="https://wa.me/5491130124589" target="_blank" rel="noopener noreferrer" class="footer-social" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
          </div>
        </div>
      </div>
      <div class="footer-copy">
        <span>© {{ date('Y') }} FUJEIRA Retro Store — Hecho con alma de potrero.</span>
        <span class="hilo-credit">
          <span>Design by</span>
          <span class="hilo-mark" aria-label="Hilo">
            <svg class="hilo-mark__icon" width="16" height="16" viewBox="0 0 100 100" fill="none" aria-hidden="true">
              <defs>
                <linearGradient id="hilo-lv" x1="55" y1="20" x2="20" y2="76" gradientUnits="userSpaceOnUse">
                  <stop offset="0" stop-color="#C6FF34"></stop>
                  <stop offset="1" stop-color="#8B5CF6"></stop>
                </linearGradient>
                <linearGradient id="hilo-vw" x1="20" y1="76" x2="80" y2="64" gradientUnits="userSpaceOnUse">
                  <stop offset="0" stop-color="#8B5CF6"></stop>
                  <stop offset="1" stop-color="#F4F3EF"></stop>
                </linearGradient>
                <linearGradient id="hilo-wl" x1="80" y1="64" x2="55" y2="20" gradientUnits="userSpaceOnUse">
                  <stop offset="0" stop-color="#F4F3EF"></stop>
                  <stop offset="1" stop-color="#C6FF34"></stop>
                </linearGradient>
              </defs>
              <g fill="none" stroke-width="4.5" stroke-linecap="round">
                <line x1="55" y1="20" x2="20" y2="76" stroke="url(#hilo-lv)"></line>
                <line x1="20" y1="76" x2="80" y2="64" stroke="url(#hilo-vw)"></line>
                <line x1="80" y1="64" x2="55" y2="20" stroke="url(#hilo-wl)"></line>
              </g>
              <circle cx="55" cy="20" r="9" fill="#C6FF34"></circle>
              <circle cx="20" cy="76" r="10.5" fill="#8B5CF6"></circle>
              <circle cx="80" cy="64" r="8.5" fill="#F4F3EF"></circle>
            </svg>
            <span class="hilo-mark__word">hilo</span>
          </span>
        </span>
      </div>
    </div>
  </footer>

  <a href="https://wa.me/5491130124589" class="btn-whatsapp" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
    <i class="bi bi-whatsapp"></i>
  </a>

  <div class="offcanvas offcanvas-end cart-drawer text-light" tabindex="-1" id="cartDrawer" aria-labelledby="cartDrawerLabel" @if (session('agregado')) data-show="1" @endif>
    <div class="offcanvas-header">
      <h2 class="offcanvas-title h5" id="cartDrawerLabel">Lo sumaste al carrito</h2>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
      @if (session('agregado'))
        <p class="cart-msg-title">{{ session('agregado') }}</p>
      @endif
      @forelse ($cartLineas as $linea)
        <div class="d-flex gap-3 mb-3">
          <img src="{{ $linea['product']->fotoPublica() }}" alt="" width="64" height="64" class="cart-thumb">
          <div>
            <p class="mb-1">{{ $linea['product']->nombreVisible() }}</p>
            <p class="mb-0 small">
              @if ($linea['talle']) Talle {{ $linea['talle'] }} @endif
              @if ($linea['marco']) Marco {{ $linea['marco'] }} @endif
              · {{ $linea['cantidad'] }} · ${{ number_format($linea['subtotal'], 0, ',', '.') }}
            </p>
          </div>
        </div>
      @empty
        <p>Todavía no sumaste nada.</p>
      @endforelse
      <p class="text-end fs-5 mt-auto">Total: ${{ number_format($cartTotal, 0, ',', '.') }}</p>
      <div class="d-flex flex-column gap-2">
        <button class="cta-fujeira-outline" type="button" data-bs-dismiss="offcanvas">Seguir comprando</button>
        <a class="cta-fujeira text-center" href="{{ route('carrito.show') }}">Ver carrito</a>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/tienda.js') }}?v=tienda8"></script>
</body>
</html>
