<form class="catalog-search mb-0 d-flex justify-content-center" action="{{ route('catalogo') }}" method="get" role="search">
  <div class="search-field">
    <label class="visually-hidden" for="searchInput">Buscar en todo el catálogo</label>
    <div class="input-group">
      <span class="input-group-text bg-dark text-light border-secondary"><i class="bi bi-search"></i></span>
      <input type="search" id="searchInput" name="q" value="{{ $q ?? '' }}" class="form-control bg-dark text-light border-secondary" placeholder="Buscar en todo el catálogo..." autocomplete="off">
    </div>
  </div>
</form>
