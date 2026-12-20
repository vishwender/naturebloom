<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ValidationErrorsTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_edit_explains_the_limit_and_keeps_the_submitted_text(): void
    {
        $product = Product::factory()->create();
        $edit = route('admin.products.edit', $product);
        $description = str_repeat('a', 501);

        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->from($edit)->put(route('admin.products.update', $product), [
                'short_description' => $description,
                'name' => '',
            ])->assertRedirect($edit)->assertSessionHasErrors(['short_description', 'name']);

        $this->withCookie(config('session.cookie'), session()->getId())->get($edit)->assertOk()
            ->assertSee('role="alert"', false)
            ->assertSee('data-error-field="name"', false)
            ->assertSeeText('Keep the short description to 500 characters or fewer. Move extra details to Full Description.')
            ->assertSee('aria-invalid="true"', false)
            ->assertSeeText($description);
    }

    public function test_cart_shows_one_alert_for_a_rejected_quantity(): void
    {
        $this->from('/cart')->post('/cart', [
            'product_id' => Product::factory()->create()->id,
            'quantity' => 100,
        ])->assertSessionHasErrors('quantity');

        $html = $this->withCookie(config('session.cookie'), session()->getId())->get('/cart')->assertOk()->assertSee('data-error-field="quantity"', false)->getContent();
        $this->assertSame(1, substr_count($html, 'role="alert"'));
    }
}
