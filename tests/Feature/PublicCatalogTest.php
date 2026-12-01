<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Umkm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders(): void
    {
        $this->get('/')->assertOk()->assertSee('Katalog');
    }

    public function test_draft_umkm_is_hidden_from_catalog_and_detail(): void
    {
        $draft = Umkm::factory()->create(['status' => 'draft']);

        $this->get('/umkm')->assertOk()->assertDontSee($draft->name);
        $this->get(route('umkm.show', $draft))->assertNotFound();
    }

    public function test_published_umkm_is_visible_with_seo_and_whatsapp(): void
    {
        $umkm = Umkm::factory()->published()->create([
            'name' => 'Keripik Pisang United',
            'whatsapp' => '081234567890',
            'show_whatsapp' => true,
        ]);

        $this->get('/umkm')->assertOk()->assertSee('Keripik Pisang United');

        $this->get(route('umkm.show', $umkm))
            ->assertOk()
            ->assertSee('Keripik Pisang United')
            ->assertSee('LocalBusiness', false)
            ->assertSee('https://wa.me/6281234567890', false)
            ->assertSee('rel="canonical"', false);
    }

    public function test_whatsapp_button_hidden_when_disabled(): void
    {
        $umkm = Umkm::factory()->published()->create(['whatsapp' => '081234567890', 'show_whatsapp' => false]);

        $this->get(route('umkm.show', $umkm))->assertOk()->assertDontSee('wa.me', false);
    }

    public function test_draft_product_hidden_and_published_product_visible(): void
    {
        $draft = Product::factory()->create(['status' => 'draft']);
        $published = Product::factory()->published()->create(['name' => 'Sambal Botol']);

        $this->get('/produk')->assertOk()->assertSee('Sambal Botol')->assertDontSee($draft->name);
        $this->get(route('produk.show', $draft))->assertNotFound();
        $this->get(route('produk.show', $published))->assertOk()->assertSee('"@type":"Product"', false);
    }

    public function test_sitemap_and_robots_are_served(): void
    {
        Umkm::factory()->published()->create();
        Umkm::factory()->create();

        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml')
            ->assertSee('<urlset', false);

        $this->assertFileExists(public_path('robots.txt'));
        $this->assertStringContainsString('Disallow: /admin', file_get_contents(public_path('robots.txt')));
    }
}
