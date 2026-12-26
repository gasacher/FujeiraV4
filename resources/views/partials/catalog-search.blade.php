<form class="catalog-search catalog-search--bar d-flex justify-content-center" action="{{ route('catalogo') }}" method="get" role="search">
  @if (! empty($categoria))
    <input type="hidden" name="categoria" value="{{ $categoria }}">
  @endif
  <p class="catalog-search__hint">Buscá en todo el catálogo</p>
  <div class="search-field">
    <label class="visually-hidden" for="searchInput">Buscar en todo el catálogo</label>
    <div class="catalog-search__row">
      <input type="search" id="searchInput" name="q" value="{{ $q ?? '' }}" placeholder="Remera, cuadro o diseño" autocomplete="off">
      <button class="catalog-search__submit" type="submit">Buscar</button>
    </div>
    @if (! empty($live))
      <div id="searchLive" class="search-live" hidden></div>
    @endif
  </div>
</form>
