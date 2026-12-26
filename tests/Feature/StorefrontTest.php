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
            ->assertSee('https://fujeiraretrostore.com/producto/FU-PREV-02', false)
            ->assertSee('https://fujeiraretrostore.com/producto/DEC-CUA-01', false)
            ->assertSee('https://fujeiraretrostore.com/catalogo', false)
            ->assertDontSee('FU-NOV-', false)
            ->assertDontSee('github.io', false)
            ->assertDontSee('.html', false);
    }

    public function test_product_page_restores_the_shop_details(): void
    {
        $this->get('/producto/FU-01')
            ->assertOk()
            ->assertSee('El Rey de Copas en clave vintage.')
            ->assertSee('100% algodón')
            ->assertSee('Guía de talles')
            ->assertSee('54 cm ancho × 76 cm largo')
            ->assertSee('Calce oversize · Disponible en talles L y XL')
            ->assertSee('¿Tenés una duda con el talle?')
            ->assertSee('3 cuotas sin interés')
            ->assertSee('transferencia bancaria')
            ->assertSee('También te puede interesar')
            ->assertSee('catalog-product-card', false)
            ->assertSee('catalog-card-cta', false)
            ->assertSee('Comprar')
            ->assertDontSee('related-card', false)
            ->assertSee('mainProductImg', false)
            ->assertSee('data-full', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('https://fujeiraretrostore.com/', false)
            ->assertSee('"priceCurrency":"ARS"', false)
            ->assertSee('BreadcrumbList', false)
            ->assertSee('InStock', false)
            ->assertSee('CABA, Gran Buenos Aires y Provincia de Buenos Aires');
    }

    public function test_store_sells_retro_series_and_cuadros(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="destacados"', false)
            ->assertSee('id="buscador"', false)
            ->assertSee('Buscá en todo el catálogo')
            ->assertSee('>Buscar<', false)
            ->assertSee('Los diablos rojos')
            ->assertSee('catalog-card-cta', false)
            ->assertSee('Comprar')
            ->assertSee('Los Xeneizes')
            ->assertSee('Cuervos')
            ->assertSee('El Fortín')
            ->assertSee('LOS')
            ->assertSee('DIABLOS')
            ->assertSee('XENEIZES')
            ->assertSee('CUERVOS')
            ->assertSee('diablos_rojos02', false)
            ->assertSee('Design by')
            ->assertSee('hilo')
            ->assertSee('Cuadros destacados')
            ->assertSee('Román')
            ->assertDontSee('Novedades')
            ->assertDontSee('Manchester City');

        $inicio = $this->get('/')->getContent();
        $this->assertLessThan(strpos($inicio, 'id="destacados"'), strpos($inicio, 'id="buscador"'));

        $this->get('/catalogo')
            ->assertOk()
            ->assertSee('Los diablos rojos')
            ->assertSee('Román')
            ->assertSee('catalog-card-cta', false)
            ->assertSee('Comprar')
            ->assertSee('Cuadros')
            ->assertDontSee('Manchester City')
            ->assertDontSee('Novedades');

        $this->get('/catalogo?categoria=cuadros')
            ->assertOk()
            ->assertSee('Román')
            ->assertSee('Diego')
            ->assertDontSee('Los diablos rojos');

        $this->get('/catalogo?categoria=Fujeira%20Retro%20Series')
            ->assertOk()
            ->assertSee('Los diablos rojos')
            ->assertDontSee('Román');

        $this->get('/catalogo?categoria=novedades')
            ->assertOk()
            ->assertDontSee('Manchester City')
            ->assertDontSee('Los diablos rojos');

        $this->get('/producto/FU-NOV-01')->assertNotFound();
        $this->get('/producto/FU-PREV-SP1')->assertNotFound();

        $this->get('/producto/FU-01')
            ->assertOk()
            ->assertSee('Rebajado')
            ->assertSee('$30.000')
            ->assertSee('$40.000')
            ->assertSee('25% OFF')
            ->assertSee('Calce oversize · Disponible en talles L y XL');

        $this->get('/producto/DEC-CUA-01')
            ->assertOk()
            ->assertSee('Diego')
            ->assertSee('Rebajado')
            ->assertSee('$30.000')
            ->assertSee('$40.000')
            ->assertSee('25% OFF')
            ->assertSee('3 cuotas sin interés de $10.000')
            ->assertSee('Medidas')
            ->assertSee('30×40 cm')
            ->assertSee('Elegí un marco')
            ->assertDontSee('Calce oversize · Disponible en talles L y XL')
            ->assertDontSee('100% algodón')
            ->assertDontSee('Guía de talles');

        $this->get('/')
            ->assertOk()
            ->assertSee('Descuento del 25% en toda la web')
            ->assertSee('3 cuotas sin interés')
            ->assertSee('Con cualquier tarjeta.')
            ->assertSee('Transferencia bancaria')
            ->assertSee('Elegís la remera')
            ->assertSee('El Fortín Retro Series en un bar de Vélez')
            ->assertSee('insta-item__overlay', false);

        $this->get('/nosotros')
            ->assertOk()
            ->assertSee('Fujeira nació entre partidos viejos')
            ->assertSee('nosotros-copy', false);
    }

    public function test_catalog_search_filters_on_the_server(): void
    {
        $this->get('/catalogo?q=Xeneizes')
            ->assertOk()
            ->assertSee('Los Xeneizes')
            ->assertDontSee('Los diablos rojos');

        $this->get('/catalogo?q=Manchester')
            ->assertOk()
            ->assertDontSee('Manchester City')
            ->assertDontSee('Los diablos rojos');

        $this->get('/catalogo?q=Román')
            ->assertOk()
            ->assertSee('Román')
            ->assertDontSee('Los diablos rojos');
    }

    public function test_faqs_expose_faqpage_schema(): void
    {
        $this->get('/faqs')
            ->assertOk()
            ->assertSee('FAQPage', false)
            ->assertSee('¿Qué voy a encontrar en FUJEIRA?')
            ->assertDontSee('cuadros de arte');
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
            ->assertSee('Talle: L')
            ->assertSee('Quitar')
            ->assertSee('CABA, GBA y Provincia de Buenos Aires');

        $this->get('/checkout')
            ->assertOk()
            ->assertSee('Talle L')
            ->assertSee('CABA, GBA y Provincia de Buenos Aires')
            ->assertDontSee('El precio lo define el catálogo del servidor');
    }

    public function test_cuadro_can_be_added_to_the_cart_at_the_sale_price(): void
    {
        $this->from('/producto/DEC-CUA-01')->post('/carrito', [
            'codigo' => 'DEC-CUA-01',
            'marco' => 'Negro',
            'cantidad' => 1,
        ])->assertRedirect('/producto/DEC-CUA-01');

        $this->get('/carrito')
            ->assertOk()
            ->assertSee('Diego')
            ->assertSee('Marco: Negro')
            ->assertSee('$30.000')
            ->assertDontSee('$40.000');
    }

    public function test_expired_form_returns_to_the_product_with_a_message(): void
    {
        $this->app['env'] = 'local';

        $this->from('/producto/FU-01')->post('/carrito', [
            'codigo' => 'FU-01',
            'talle' => 'L',
            'cantidad' => 1,
            '_token' => 'vencido',
        ])->assertRedirect('/producto/FU-01')
            ->assertSessionHasErrors('carrito');
    }

    public function test_www_host_redirects_to_the_canonical_domain(): void
    {
        $this->get('https://www.fujeiraretrostore.com/catalogo')
            ->assertStatus(301)
            ->assertRedirect('https://fujeiraretrostore.com/catalogo');
    }
}
