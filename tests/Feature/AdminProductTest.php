<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_product_with_gallery(): void
    {
        Storage::fake('public');
        $umkm = Umkm::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('admin.produk.store'), [
            'umkm_id' => $umkm->id,
            'name' => 'Sambal Bawang',
            'price' => 25000,
            'status' => 'published',
            'gallery' => [
                UploadedFile::fake()->image('sambal-1.jpg', 600, 600)->size(400),
                UploadedFile::fake()->image('sambal-2.jpg', 600, 600)->size(400),
            ],
        ])->assertRedirect();

        $product = Product::where('slug', 'sambal-bawang')->firstOrFail();
        $this->assertCount(2, $product->images);
    }

    public function test_price_must_be_numeric_and_non_negative(): void
    {
        $umkm = Umkm::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('admin.produk.store'), [
            'umkm_id' => $umkm->id,
            'name' => 'Test',
            'price' => -5,
            'status' => 'draft',
        ])->assertSessionHasErrors('price');
    }
}
