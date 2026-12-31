<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_photos_can_be_retried_after_creation_without_recreating_the_product(): void
    {
        $disk = Storage::fake('public');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $created = $this->postJson(route('admin.products.store'), [
            'category_id' => Category::factory()->create()->id,
            'name' => 'Yellow Rose',
            'price' => 200,
        ])->assertCreated();

        $product = Product::sole();
        $created->assertJsonPath('edit', route('admin.products.edit', $product));
        $upload = $created->json('upload');
        $this->postJson($upload, ['images' => [UploadedFile::fake()->image('large.jpg')->size(5121)]])
            ->assertUnprocessable()->assertJsonValidationErrors('images.0');
        $this->assertDatabaseCount('product_images', 0);

        $photo = UploadedFile::fake()->image('rose.jpg');
        $this->postJson($upload, ['images' => [$photo]])->assertCreated();
        $this->postJson($upload, ['images' => [UploadedFile::fake()->image('side.png')]])->assertCreated();
        $this->assertDatabaseCount('products', 1);
        $this->assertCount(2, $product->images);
        $this->assertSame($photo->hashName('products'), $product->primaryImage->image);
        $disk->assertExists($photo->hashName('products'));

        $this->actingAs(User::factory()->create())->postJson($upload, [])->assertForbidden();
    }

    public function test_a_failed_photo_write_does_not_leave_broken_images_or_a_partial_product(): void
    {
        $disk = Storage::fake('public');
        $failed = $this->createMock(UploadedFile::class);
        $failed->method('isValid')->willReturn(true);
        $failed->method('guessExtension')->willReturn('jpg');
        $failed->method('getClientOriginalExtension')->willReturn('jpg');
        $failed->method('getPath')->willReturn(sys_get_temp_dir());
        $failed->method('store')->willReturn(false);
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->post(route('admin.products.store'), [
                'category_id' => Category::factory()->create()->id,
                'name' => 'Red Rose',
                'price' => 120,
                'images' => [UploadedFile::fake()->image('rose.jpg'), $failed],
            ])->assertSessionHasErrors(['images.1' => 'The server could not save the photo. Check available storage and write permissions, then select the photos again.']);

        $this->assertDatabaseCount('products', 0);
        $this->assertDatabaseCount('product_images', 0);
        $this->assertSame([], $disk->allFiles());
    }

    public function test_admin_can_create_a_product_with_photos_and_add_another_later(): void
    {
        $disk = Storage::fake('public');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get(route('admin.products.create'))->assertOk()->assertSee('enctype="multipart/form-data"', false);
        $fields = [
            'category_id' => Category::factory()->create()->id,
            'name' => 'Pink Hibiscus',
            'price' => '250',
            'status' => '1',
            'stock_quantity' => '0',
            'sku' => '',
            'slug' => '',
        ];
        $first = UploadedFile::fake()->image('front.jpg');
        $second = UploadedFile::fake()->image('side.png');
        $this->post(route('admin.products.store'), $fields + ['images' => [$first, $second]])
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.products.index'));

        $product = Product::where('slug', 'pink-hibiscus')->sole();
        $this->assertSame($first->hashName('products'), $product->primaryImage->image);
        $disk->assertExists([$first->hashName('products'), $second->hashName('products')]);

        $third = UploadedFile::fake()->image('back.jpg');
        $this->post(route('admin.products.update', $product), $fields + ['_method' => 'PUT', 'images' => [$third]])
            ->assertSessionHasNoErrors();
        $this->assertCount(3, $product->refresh()->images);
        $this->assertSame($first->hashName('products'), $product->primaryImage->image);
        $disk->assertExists($third->hashName('products'));
    }

    public function test_colour_photos_stay_with_their_option_across_edits(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $fields = ['category_id' => Category::factory()->create()->id, 'name' => 'Rose', 'price' => 100, 'status' => 1];
        $red = ['name' => 'Red', 'colour' => '#cc0022', 'stock_quantity' => 3, 'price' => 125];
        $pink = ['name' => 'Pink', 'colour' => '#ffaaee', 'stock_quantity' => 2];
        $response = $this->postJson(route('admin.products.store'), $fields + ['variants' => [0 => $red, 2 => $pink]])->assertCreated();
        $product = Product::sole();
        $id = $response->json('variantIds.0');
        $pinkId = $response->json('variantIds.2');
        $this->assertNotNull($id);
        foreach (['front.jpg', 'side.jpg'] as $name) {
            $this->postJson($response->json('upload'), ['variant_id' => $id, 'images' => [UploadedFile::fake()->image($name)]])->assertCreated();
        }
        $this->get(route('admin.products.edit', $product))->assertOk()->assertSee('#cc0022')
            ->assertDontSee('stock_quantity')->assertDontSeeText('Track inventory');
        $this->put(route('admin.products.update', $product), $fields + ['variants' => [
            ['id' => $pinkId, 'images' => [UploadedFile::fake()->image('pink.jpg')]] + $pink,
            ['id' => $id, 'name' => 'Ruby'] + $red,
        ]])->assertSessionHasNoErrors();
        $this->assertSame('Ruby', $product->variants()->findOrFail($id)->name);
        $this->assertSame(2, $product->images()->where('product_variant_id', $id)->count());
        $this->assertSame(1, $product->images()->where('product_variant_id', $pinkId)->count());
        $this->get(route('products.show', $product->slug))->assertOk()->assertSee('#cc0022')->assertSee('data-gallery-option="'.$pinkId.'"', false);
        $this->put(route('admin.products.update', $product), $fields + ['variants' => [['id' => $pinkId] + $pink]])->assertSessionHasNoErrors();
        $this->assertSame(2, $product->images()->whereNull('product_variant_id')->count());
    }

    public function test_colour_and_upload_must_be_valid_for_the_product(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $product = Product::factory()->create();
        $other = Product::factory()->create()->variants()->create(['name' => 'White']);
        $this->postJson(route('admin.products.images.store', $product), [
            'variant_id' => $other->id, 'images' => [UploadedFile::fake()->image('white.jpg')],
        ])->assertJsonValidationErrors('variant_id');
        $this->putJson(route('admin.products.update', $product), [
            'category_id' => $product->category_id, 'name' => 'Rose', 'price' => 100,
            'variants' => [['name' => 'Red', 'id' => $other->id, 'colour' => 'bad', 'images' => [UploadedFile::fake()->create('bad.txt')]]],
        ])->assertJsonValidationErrors(['variants.0.id', 'variants.0.colour', 'variants.0.images.0']);
    }
}
