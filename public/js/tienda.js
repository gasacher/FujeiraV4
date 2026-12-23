(function () {
  function normalizar(valor) {
    return String(valor || "")
      .toLowerCase()
      .normalize("NFD")
      .replace(/[\u0300-\u036f]/g, "");
  }

  const input = document.getElementById("searchInput");
  const cards = Array.from(document.querySelectorAll("[data-search]"));
  const live = document.getElementById("searchLive");
  const empty = document.getElementById("catalogEmpty");
  const indexNode = document.getElementById("catalogIndex");
  let catalogo = [];

  if (indexNode) {
    try {
      catalogo = JSON.parse(indexNode.textContent || "[]");
    } catch (error) {
      catalogo = [];
    }
  }

  function filtrar() {
    if (!input) return;
    const consulta = normalizar(input.value.trim());
    let visibles = 0;

    cards.forEach((card) => {
      const columna = card.closest(".js-product-col") || card.parentElement;
      const coincide = consulta === "" || normalizar(card.dataset.search).includes(consulta);
      if (columna) columna.classList.toggle("d-none", !coincide);
      if (coincide) visibles += 1;
    });

    if (empty) empty.classList.toggle("d-none", consulta === "" || visibles > 0);

    if (!live) return;

    if (consulta.length < 1 || !catalogo.length) {
      live.hidden = true;
      live.innerHTML = "";
      return;
    }

    const coincidencias = catalogo
      .filter((item) => normalizar(item.nombre + " " + item.codigo + " " + item.categoria).includes(consulta))
      .slice(0, 6);

    live.hidden = false;
    live.replaceChildren();

    if (!coincidencias.length) {
      const vacio = document.createElement("p");
      vacio.className = "search-live__empty";
      vacio.textContent = "No hay coincidencias. ";
      const enlace = document.createElement("a");
      enlace.href = "/catalogo";
      enlace.textContent = "Ver el catálogo";
      vacio.append(enlace);
      live.append(vacio);
      return;
    }

    coincidencias.forEach((item) => {
      const enlace = document.createElement("a");
      enlace.className = "search-live__item";
      enlace.href = String(item.url || "/catalogo");
      const nombre = document.createElement("span");
      nombre.textContent = String(item.nombre || "");
      const codigo = document.createElement("small");
      codigo.textContent = String(item.codigo || "");
      enlace.append(nombre, codigo);
      live.append(enlace);
    });
  }

  input?.addEventListener("input", filtrar);
  if (input && input.value) filtrar();

  document.querySelectorAll(".product-thumb-btn").forEach((boton) => {
    boton.addEventListener("click", () => {
      const principal = document.getElementById("mainProductImg");
      if (principal && boton.dataset.full) principal.src = boton.dataset.full;
      document.querySelectorAll(".product-thumb-btn").forEach((otro) => otro.classList.remove("is-active"));
      boton.classList.add("is-active");
    });
  });

  const heroPhoto = document.querySelector(".hero-photo");
  const photoSlides = heroPhoto ? Array.from(heroPhoto.querySelectorAll(".hero-slide")) : [];
  if (heroPhoto && photoSlides.length > 1) {
    let indiceFoto = 0;
    const mostrarFoto = (siguiente) => {
      heroPhoto.classList.add("is-manual");
      indiceFoto = (siguiente + photoSlides.length) % photoSlides.length;
      photoSlides.forEach((slide, posicion) => slide.classList.toggle("is-active", posicion === indiceFoto));
    };
    heroPhoto.querySelector(".hero-nav--prev")?.addEventListener("click", () => mostrarFoto(indiceFoto - 1));
    heroPhoto.querySelector(".hero-nav--next")?.addEventListener("click", () => mostrarFoto(indiceFoto + 1));
  }

  const hero = document.querySelector("[data-hero-series]");
  if (hero) {
    const slides = Array.from(hero.querySelectorAll("[data-hero-slide]"));
    const medias = Array.from(hero.querySelectorAll("[data-hero-media]"));
    const names = Array.from(hero.querySelectorAll("[data-hero-goto]"));
    const current = hero.querySelector("[data-hero-current]");
    const progress = hero.querySelector("[data-hero-progress]");
    const total = slides.length;
    let indice = 0;
    let timer = null;
    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    const mostrar = (siguiente) => {
      if (!total) return;
      indice = (siguiente + total) % total;
      slides.forEach((slide, posicion) => {
        const activo = posicion === indice;
        slide.classList.toggle("is-active", activo);
        slide.hidden = !activo;
      });
      medias.forEach((media, posicion) => {
        const activo = posicion === indice;
        media.classList.toggle("is-active", activo);
        media.hidden = !activo;
      });
      names.forEach((boton, posicion) => boton.classList.toggle("is-active", posicion === indice));
      if (current) current.textContent = String(indice + 1).padStart(2, "0");
      if (progress) progress.style.width = ((indice + 1) / total) * 100 + "%";
    };

    const detener = () => {
      if (timer) window.clearInterval(timer);
      timer = null;
    };

    const arrancar = () => {
      if (reduceMotion || total < 2) return;
      detener();
      timer = window.setInterval(() => mostrar(indice + 1), 6500);
    };

    names.forEach((boton) => {
      boton.addEventListener("click", () => {
        mostrar(Number(boton.dataset.heroGoto || 0));
        arrancar();
      });
    });

    hero.addEventListener("mouseenter", detener);
    hero.addEventListener("mouseleave", arrancar);
    hero.addEventListener("focusin", detener);
    hero.addEventListener("focusout", arrancar);
    mostrar(0);
    arrancar();
  }

  const drawer = document.getElementById("cartDrawer");
  if (drawer?.dataset.show && window.bootstrap?.Offcanvas) {
    window.bootstrap.Offcanvas.getOrCreateInstance(drawer).show();
  }
})();
