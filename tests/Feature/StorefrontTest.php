<?php

namespace Tests\Feature;

use Tests\TestCase;

class StorefrontTest extends TestCase
{
    public function test_legacy_html_redirects_and_the_old_preference_endpoint_is_gone(): void
    {
        $this->get('/index.html')->assertStatus(301)->assertRedirect('/');
        $this->get('/catalogo.html')->assertStatus(301)->assertRedirect('/catalogo');
        $this->get('/nosotros.html')->assertStatus(301)->assertRedirect('/nosotros');
        $this->get('/faqs.html')->assertStatus(301)->assertRedirect('/faqs');
        $this->get('/contacto.html')->assertStatus(301)->assertRedirect('/contacto');
        $this->get('/producto.html?id=FU-01')->assertStatus(301)->assertRedirect('/producto/FU-01');
        $this->get('/producto.html?id=NO-EXISTE')->assertStatus(301)->assertRedirect('/catalogo');
        $this->get('/producto.html')->assertStatus(301)->assertRedirect('/catalogo');
        $this->post('/api/crear-preferencia.php')->assertStatus(410);
    }

    public function test_sitemap_lists_live_product_urls(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('https://fujeiraretrostore.com/producto/FU-01', false)
            ->assertSee('https://fujeiraretrostore.com/producto/DEC-CUA-01', false)
            ->assertSee('https://fujeiraretrostore.com/producto/DEC-CUA-16', false)
            ->assertSee('https://fujeiraretrostore.com/catalogo', false)
            ->assertDontSee('github.io', false)
            ->assertDontSee('.html', false);
    }

    public function test_product_page_restores_the_shop_details(): void
    {
        $this->get('/producto/FU-01')
            ->assertOk()
            ->assertSee('Diseños que nacen de nosotros.')
            ->assertSee('100% algodón')
            ->assertSee('Guía de talles')
            ->assertSee('48 cm ancho × 70 cm largo')
            ->assertSee('¿No ves tu talle disponible?')
            ->assertSee('También te puede interesar')
            ->assertSee('catalog-product-card', false)
            ->assertDontSee('related-card', false)
            ->assertSee('mainProductImg', false)
            ->assertSee('data-full', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('https://fujeiraretrostore.com/', false)
            ->assertSee('"priceCurrency":"ARS"', false)
            ->assertSee('BreadcrumbList', false)
            ->assertSee('InStock', false);

        $this->get('/producto/DEC-CUA-16')
            ->assertOk()
            ->assertSee('Dinho')
            ->assertDontSee('Dinhno')
            ->assertSee('30×40 cm')
            ->assertDontSee('100% algodón');
    }

    public function test_duplicate_cuadro_names_keep_their_code(): void
    {
        $this->get('/catalogo?categoria=cuadros')
            ->assertOk()
            ->assertSee('Román · DEC-CUA-02')
            ->assertSee('Román · DEC-CUA-17')
            ->assertSee('Messi · DEC-CUA-04')
            ->assertSee('Messi · DEC-CUA-15')
            ->assertSee('id="searchInput"', false);
    }

    public function test_novedades_is_its_own_shelf_in_the_catalog(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="novedades"', false)
            ->assertSee('id="buscador"', false)
            ->assertSee('Buscá en todo el catálogo')
            ->assertSee('>Buscar<', false)
            ->assertSee('Manchester City – Retro 90s Brother')
            ->assertSee('Ver novedades');

        $inicio = $this->get('/')->getContent();
        $this->assertLessThan(strpos($inicio, 'id="novedades"'), strpos($inicio, 'id="buscador"'));
        $this->assertLessThan(strpos($inicio, 'Ver novedades'), strpos($inicio, 'id="buscador"'));

        $this->get('/catalogo?categoria=Fujeira%20Retro%20Series')
            ->assertOk()
            ->assertDontSee('Manchester City')
            ->assertDontSee('Sin permiso');

        $this->get('/producto/FU-PREV-SP1')->assertNotFound();

        $this->get('/catalogo?categoria=novedades')
            ->assertOk()
            ->assertSee('Manchester City – Retro 90s Brother')
            ->assertSee('Palmeiras – Retro 90s Parmalat')
            ->assertSee('FC St. Pauli – Brown & White')
            ->assertSee('Argentina – Tres Estrellas')
            ->assertSee('Nigeria – Retro 90s Super Eagles')
            ->assertSee('Manchester United – Retro Paint')
            ->assertDontSee('Todavía no hay novedades.')
            ->assertDontSee('Los diablos rojos')
            ->assertDontSee('Román');

        $this->get('/producto/FU-NOV-01')
            ->assertOk()
            ->assertSee('Novedad')
            ->assertSee('Una joya de los noventa')
            ->assertSee('cultura de Manchester en una sola prenda')
            ->assertSee('$60.000')
            ->assertDontSee('$52.500')
            ->assertSee('Rebajado')
            ->assertSee('Novedad')
            ->assertSee('value="L"', false)
            ->assertDontSee('value="S"', false)
            ->assertDontSee('value="XL"', false)
            ->assertDontSee('100% algodón');

        $this->get('/producto/FU-01')
            ->assertOk()
            ->assertSee('Rebajado')
            ->assertSee('$30.000')
            ->assertDontSee('$40.000');

        $this->get('/producto/FU-NOV-04')
            ->assertOk()
            ->assertSee('$70.000')
            ->assertSee('Composición')
            ->assertSee('Calidad G5')
            ->assertDontSee('100% algodón');

        $this->get('/producto/FU-NOV-03')
            ->assertOk()
            ->assertSee('$70.000')
            ->assertSee('Calidad G5')
            ->assertDontSee('100% algodón');

        $this->get('/')
            ->assertOk()
            ->assertSee('Descuento del 25% en toda la web')
            ->assertSee('MANCHESTER')
            ->assertSee('PALMEIRAS')
            ->assertSee('NIGERIA')
            ->assertSee('manchester_city01', false);
    }

    public function test_catalog_search_filters_on_the_server(): void
    {
        $this->get('/catalogo?q=Dinho')
            ->assertOk()
            ->assertSee('Dinho')
            ->assertDontSee('Román');

        $this->get('/catalogo?categoria=cuadros&q=Manchester')
            ->assertOk()
            ->assertSee('Manchester City – Retro 90s Brother')
            ->assertDontSee('Román · DEC-CUA-02');
    }

    public function test_faqs_expose_faqpage_schema(): void
    {
        $this->get('/faqs')
            ->assertOk()
            ->assertSee('FAQPage', false)
            ->assertSee('¿Qué voy a encontrar en FUJEIRA?');
    }

    public function test_cart_keeps_a_way_back_and_checkout_shows_the_variant(): void
    {
        $this->from('/producto/FU-01')->post('/carrito', [
            'codigo' => 'FU-01',
            'talle' => 'L',
            'cantidad' => 1,
        ])->assertRedirect('/producto/FU-01');

        $this->get('/producto/FU-01')
            ->assertOk()
            ->assertSee('Seguir comprando')
            ->assertSee('data-show="1"', false);

        $this->get('/carrito')
            ->assertOk()
            ->assertSee('Seguir comprando')
            ->assertSee('Talle: L');

        $this->get('/checkout')
            ->assertOk()
            ->assertSee('Talle L')
            ->assertSee('El envío se confirma por WhatsApp después del pago');
    }

    public function test_checkout_summary_shows_the_frame(): void
    {
        $this->post('/carrito', [
            'codigo' => 'DEC-CUA-01',
            'marco' => 'Negro',
            'cantidad' => 1,
        ]);

        $this->get('/checkout')->assertOk()->assertSee('Marco Negro');
    }
}
