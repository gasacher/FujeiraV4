@php
  $hiloUrl = trim((string) config('services.hilo.url'));
@endphp
<span class="hilo-credit">
  <span>Design by</span>
  @if ($hiloUrl !== '')
    <a class="hilo-mark" href="{{ $hiloUrl }}" target="_blank" rel="nofollow noopener" aria-label="Hilo">
      @include('partials.hilo-icon')
      <span class="hilo-mark__word">hilo</span>
    </a>
  @else
    <span class="hilo-mark" aria-label="Hilo">
      @include('partials.hilo-icon')
      <span class="hilo-mark__word">hilo</span>
    </span>
  @endif
</span>
