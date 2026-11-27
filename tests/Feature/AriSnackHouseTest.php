<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AriSnackHouseTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_seeded_products(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertStatus(200)->assertSee('Keripik Pisang');
        $this->get('/produk')->assertStatus(200)->assertSee('Basreng Pedas');
        $this->get('/tentang-kami')->assertStatus(200)->assertSee('Ari Snack House');

        $product = Product::where('name', 'Makaroni Balado')->firstOrFail();
        $this->get("/produk/{$product->id}")
            ->assertStatus(200)
            ->assertSee('Makaroni Balado')
            ->assertSee('Rp10.000');
    }

    public function test_catalog_search_and_category_filter_work(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/produk?search=Basreng')
            ->assertStatus(200)
            ->assertSee('Basreng Pedas')
            ->assertDontSee('Stik Cokelat');

        $manis = Category::where('name', 'Camilan Manis')->firstOrFail();
        $this->get('/produk?category=' . $manis->id)
            ->assertStatus(200)
            ->assertSee('Stik Cokelat')
            ->assertDontSee('Basreng Pedas');
    }

    public function test_admin_routes_require_admin_authentication(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/products')->assertRedirect('/login');
        $this->get('/admin/categories')->assertRedirect('/login');

        $regularUser = User::factory()->create(['is_admin' => false]);
        $this->actingAs($regularUser)
            ->get('/admin')
            ->assertRedirect('/login');
    }

    public function test_admin_can_login_and_perform_product_crud_with_image_upload(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@arisnackhouse.com')->firstOrFail();
        $category = Category::where('name', 'Camilan')->firstOrFail();

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'admin123',
        ])->assertRedirect('/admin');

        // Create product with image (valid 1x1 PNG binary, no GD extension required)
        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $file = UploadedFile::fake()->createWithContent('kripik-tempe.png', $tinyPng);
        $this->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'Keripik Tempe Gurih',
            'description' => 'Keripik tempe renyah berbumbu bawang.',
            'price' => 11000,
            'image' => $file,
        ])->assertRedirect('/admin/products');

        $product = Product::where('name', 'Keripik Tempe Gurih')->firstOrFail();
        Storage::disk('public')->assertExists($product->image);
        $oldImage = $product->image;

        // Update product and replace image
        $newFile = UploadedFile::fake()->createWithContent('kripik-tempe-baru.png', $tinyPng);
        $this->put("/admin/products/{$product->id}", [
            'category_id' => $category->id,
            'name' => 'Keripik Tempe Pedas',
            'description' => 'Varian pedas daun jeruk.',
            'price' => 12500,
            'image' => $newFile,
        ])->assertRedirect('/admin/products');

        $product->refresh();
        $this->assertSame('Keripik Tempe Pedas', $product->name);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($product->image);
        $updatedImage = $product->image;

        // Delete product and ensure image is removed
        $this->delete("/admin/products/{$product->id}")
            ->assertRedirect('/admin/products');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($updatedImage);
    }

    public function test_admin_can_manage_categories_and_prevent_deleting_non_empty_category(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@arisnackhouse.com')->firstOrFail();

        $this->actingAs($admin);

        // Cannot delete category that still has products
        $camilan = Category::where('name', 'Camilan')->firstOrFail();
        $this->delete("/admin/categories/{$camilan->id}")
            ->assertRedirect('/admin/categories')
            ->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $camilan->id]);

        // Create and delete empty category
        $this->post('/admin/categories', [
            'name' => 'Minuman Ringan',
            'description' => 'Aneka minuman segar.',
        ])->assertRedirect('/admin/categories');

        $newCategory = Category::where('name', 'Minuman Ringan')->firstOrFail();
        $this->delete("/admin/categories/{$newCategory->id}")
            ->assertRedirect('/admin/categories')
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['id' => $newCategory->id]);
    }
}
