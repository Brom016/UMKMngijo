<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminUmkmTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_can_create_umkm_with_auto_slug(): void
    {
        Storage::fake('public');
        $cat = Category::factory()->create(['name' => 'Makanan']);

        $data = [
            'name' => 'Keripik Pisang Ngijo',
            'description' => 'Keripik pisang lokal.',
            'category_id' => $cat->id,
            'whatsapp' => '081234567890',
            'status' => 'published',
            'logo' => UploadedFile::fake()->image('keripik-pisang-umkm-ngijo.jpg', 800, 800)->size(500),
        ];

        $this->actingAs($this->admin())->post(route('admin.umkm.store'), $data)->assertRedirect();

        $umkm = Umkm::where('slug', 'keripik-pisang-ngijo')->firstOrFail();
        $this->assertSame('published', $umkm->status);
        $this->assertDatabaseHas('activity_logs', ['action' => 'umkm.created']);
        Storage::disk('public')->assertExists($umkm->logo);
    }

    public function test_whatsapp_number_is_normalised_into_wa_link(): void
    {
        $this->assertSame('https://wa.me/6281234567890', \App\Models\WhatsAppLink::url('0812-3456 7890'));
        $this->assertNull(\App\Models\WhatsAppLink::url(''));
    }

    public function test_validation_rejects_bad_whatsapp_and_oversized_image(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.umkm.store'), [
                'name' => 'Test',
                'whatsapp' => 'abc',
                'status' => 'draft',
                'logo' => UploadedFile::fake()->create('evil.exe', 1024),
            ])
            ->assertSessionHasErrors(['whatsapp', 'logo']);
    }

    public function test_duplicate_slug_gets_suffix(): void
    {
        Umkm::factory()->create(['slug' => 'aa']);
        $this->actingAs($this->admin())->post(route('admin.umkm.store'), [
            'name' => 'AA', 'status' => 'draft',
        ]);
        $this->assertDatabaseHas('umkms', ['slug' => 'aa-2']);
    }
}
