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
            ->assertSee('El Rey de Copas en clave vintage.')
            ->assertSee('100% algodón')
            ->assertSee('Guía de talles')
            ->assertSee('Calce oversize · Disponible en talles L y XL')
            ->assertSee('54 cm ancho × 76 cm largo')
            ->assertSee('56 cm ancho × 79 cm largo')
            ->assertDontSee('Calce clásico')
            ->assertDontSee('S — sin stock')
            ->assertDontSee('48 cm ancho × 70 cm largo')
            ->assertSee('¿Tenés una duda con el talle?')
            ->assertSee('$40.000')
            ->assertSee('$30.000')
            ->assertSee('25% OFF')
            ->assertSee('3 cuotas sin interés de $10.000')
            ->assertSee('transferencia bancaria')
            ->assertSee('También te puede interesar')
            ->assertSee('catalog-product-card', false)
            ->assertSee('3 cuotas sin interés de $10.000')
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

    public function test_catalog_search_filters_on_the_server(): void
    {
        $this->get('/catalogo?q=Dinho')
            ->assertOk()
            ->assertSee('Dinho')
            ->assertDontSee('Román');
    }

    public function test_faqs_expose_faqpage_schema(): void
    {
        $this->get('/faqs')
            ->assertOk()
            ->assertSee('FAQPage', false)
            ->assertSee('¿Qué voy a encontrar en FUJEIRA?')
            ->assertSee('¿Puedo cambiar una remera?')
            ->assertDontSee('camiseta');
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
            ->assertSee('El envío se coordina por WhatsApp después del pago')
            ->assertDontSee('El precio lo define el catálogo del servidor');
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

    public function test_home_nosotros_and_catalog_show_promo_copy_and_current_instagram(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Elegís la remera')
            ->assertDontSee('Elegís la camiseta')
            ->assertSee('3 cuotas sin interés')
            ->assertSee('Con cualquier tarjeta.')
            ->assertDontSee('Con cualquier tarjeta, en pesos.')
            ->assertSee('Mercado Pago')
            ->assertSee('Transferencia bancaria')
            ->assertSee('La coordinamos por WhatsApp.')
            ->assertSee('Abonás en 3 cuotas sin interés por Mercado Pago, o por transferencia bancaria.')
            ->assertSee('$40.000')
            ->assertSee('$30.000')
            ->assertSee('25% OFF')
            ->assertSee('Rebajado')
            ->assertSee('El Fortín Retro Series en un bar de Vélez')
            ->assertSee('remera Cuervos en la calle')
            ->assertSee('insta-item__overlay', false);

        $this->get('/nosotros')
            ->assertOk()
            ->assertSee('Diseños que nacen de nosotros.')
            ->assertSee('«FUJEIRA. Como lo dijo el Diego. Si así lo dijo, así queda.»')
            ->assertSee('nosotros-hero__lead', false)
            ->assertSee('nosotros-copy', false)
            ->assertSee('League+Spartan', false)
            ->assertSee('Fujeira nació entre partidos viejos, charlas de sobremesa y ganas de ponerse algo que diga de qué cuadro sos sin caer en la camiseta de siempre.')
            ->assertSee('En Retro Series agarramos un apodo, una fecha y la mística de cada tribuna para ilustrarlos desde cero en serigrafía vintage sobre remeras oversize 100% algodón.');

        foreach (['/', '/catalogo', '/nosotros', '/faqs', '/contacto', '/carrito', '/producto/FU-01'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('promo-banner', false)
                ->assertSee('25% OFF en toda la tienda');
        }

        $this->get('/producto/FU-PREV-02')->assertOk()->assertSee('La mitad más uno, versión tribuna retro.');
        $this->get('/producto/FU-PREV-03')->assertOk()->assertSee('El Ciclón de Boedo con estética de póster clásico.');
        $this->get('/producto/FU-PREV-04')->assertOk()->assertSee('Orgullo de Liniers en edición limitada.');
        $this->get('/producto/DEC-CUA-01')
            ->assertOk()
            ->assertSee('$40.000')
            ->assertSee('$30.000')
            ->assertSee('25% OFF');
    }
}
