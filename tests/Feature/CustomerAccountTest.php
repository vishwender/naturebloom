<?php

namespace Tests\Feature;

// use App\Models\Order;
use App\Models\Product;
use App\Models\User;
// use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
// use Illuminate\Support\Facades\Hash;
// use Illuminate\Support\Facades\Notification;
// use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class CustomerAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_accounts_are_unavailable(): void
    {
        $this->get(route('home'))->assertOk()->assertDontSee('aria-label="Account"', false);
        $this->get('/login')->assertNotFound();
        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
        $this->get('/forgot-password')->assertNotFound();
        $this->get('/account')->assertNotFound();
    }

    public function test_guest_admin_access_redirects_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    /* Restore with the customer account routes.
    public function test_guests_can_view_authentication_forms(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Sign in');
        $this->get(route('register'))->assertOk()->assertSee('Create account');
        $this->get(route('password.request'))->assertOk();
    }

    public function test_registration_hashes_password_and_cannot_grant_admin_access(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Plant Lover', 'email' => 'PLANT@example.com',
            'password' => 'secret-password', 'password_confirmation' => 'secret-password', 'is_admin' => true,
        ])->assertRedirect(route('account.index'));

        $user = User::where('email', 'plant@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertFalse($user->is_admin);
        $this->assertTrue(Hash::check('secret-password', $user->password));
        $this->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_registration_rejects_duplicate_email_and_weak_or_unconfirmed_password(): void
    {
        User::factory()->create(['email' => 'plant@example.com']);
        $this->post(route('register.store'), [
            'name' => 'Plant Lover', 'email' => 'plant@example.com',
            'password' => 'short', 'password_confirmation' => 'different',
        ])->assertSessionHasErrors(['email', 'password']);
        $this->assertDatabaseCount('users', 1);
        $this->assertGuest();
    }

    public function test_login_preserves_cart_and_logout_ends_session(): void
    {
        $user = User::factory()->create();
        $this->withSession(['cart' => ['test' => ['quantity' => 2]]])
            ->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('account.index'))->assertSessionHas('cart.test.quantity', 2);
        $this->assertAuthenticatedAs($user);
        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_bad_credentials_are_rejected(): void
    {
        $user = User::factory()->create();
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'incorrect'])
            ->assertSessionHasErrors(['email' => 'Invalid email or password.']);
        $this->assertGuest();
    }

    public function test_order_history_only_shows_orders_owned_by_the_signed_in_user(): void
    {
        $user = User::factory()->create();
        Order::factory()->create(['user_id' => $user->id, 'order_number' => 'MY-ORDER']);
        Order::factory()->create(['user_id' => User::factory()->create()->id, 'order_number' => 'OTHER-ORDER']);
        Order::factory()->create(['email' => $user->email, 'order_number' => 'GUEST-ORDER']);

        $this->actingAs($user)->get(route('account.index'))->assertOk()
            ->assertSee('MY-ORDER')->assertDontSee('OTHER-ORDER')->assertDontSee('GUEST-ORDER');
    }

    public function test_customer_can_save_address_without_changing_another_user_or_role(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($user)->patch(route('account.update'), [
            'name' => 'Garden Friend', 'phone' => '9876543210', 'address_line1' => '12 Garden Road',
            'city' => 'Dharamshala', 'state' => 'Himachal Pradesh', 'postal_code' => '176215',
            'user_id' => $other->id, 'is_admin' => true,
        ])->assertRedirect(route('account.index'))->assertSessionHas('success');
        $this->assertSame('12 Garden Road', $user->fresh()->delivery_address['address_line1']);
        $this->assertFalse($user->fresh()->is_admin);
        $this->assertNull($other->fresh()->delivery_address);
    }

    public function test_address_validation_prevents_incomplete_updates(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->patch(route('account.update'), [])->assertSessionHasErrors(['name', 'phone', 'address_line1', 'city', 'state', 'postal_code']);
        $this->assertNull($user->fresh()->delivery_address);
    }

    public function test_password_change_requires_current_password(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->put(route('account.password'), [
            'current_password' => 'wrong', 'password' => 'new-password', 'password_confirmation' => 'new-password',
        ])->assertSessionHasErrorsIn('password', ['current_password']);
        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_customer_can_change_password(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->put(route('account.password'), [
            'current_password' => 'password', 'password' => 'new-password', 'password_confirmation' => 'new-password',
        ])->assertRedirect(route('account.index'));
        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
    }

    public function test_password_recovery_sends_notification(): void
    {
        $user = User::factory()->create();
        Notification::fake();
        $this->post(route('password.email'), ['email' => $user->email])->assertSessionHas('success');
        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_valid_reset_token_changes_password_and_cannot_be_reused(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);
        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))->assertOk();
        $data = ['token' => $token, 'email' => $user->email, 'password' => 'recovered-password', 'password_confirmation' => 'recovered-password'];
        $this->post(route('password.update'), $data)->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('recovered-password', $user->fresh()->password));
        $this->post(route('password.update'), $data)->assertSessionHasErrors('email');
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 6; $attempt++) {
            $this->post(route('login.store'), ['email' => 'nobody@example.com', 'password' => 'wrong'])->assertStatus(302);
        }
        $this->post(route('login.store'), ['email' => 'nobody@example.com', 'password' => 'wrong'])->assertStatus(429);
    }
    */

    public function test_checkout_prefills_saved_address(): void
    {
        config(['services.quote_only' => false]);
        $user = User::factory()->create(['delivery_address' => ['phone' => '9876543210', 'address_line1' => '42 Green Lane', 'city' => 'Shimla', 'state' => 'Himachal Pradesh', 'postal_code' => '171001']]);
        $product = Product::factory()->create();
        $this->actingAs($user)->withSession(['cart' => ['item' => [
            'product_id' => $product->id, 'variant_id' => null, 'name' => $product->name,
            'variant_name' => null, 'image' => null, 'price' => 349, 'quantity' => 1,
        ]]])->get(route('checkout.index'))->assertOk()->assertSee('42 Green Lane')->assertSee('Shimla');
    }

    public function test_signed_in_checkout_links_order_to_user_and_deducts_stock(): void
    {
        config(['services.quote_only' => false]);
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $this->actingAs($user)->withSession(['cart' => ['item' => [
            'product_id' => $product->id, 'variant_id' => null, 'price' => 349, 'quantity' => 1,
        ]]])->post(route('checkout.store'), [
            'customer_name' => 'Garden Friend', 'phone' => '9876543210', 'email' => $user->email,
            'address_line1' => '12 Garden Road', 'city' => 'Dharamshala', 'state' => 'Himachal Pradesh',
            'postal_code' => '176215', 'payment_method' => 'cod', 'delivery_zone' => 'near', 'delivery_charge' => 1, 'user_id' => 999,
        ])->assertRedirect()->assertSessionMissing('cart');
        $this->assertDatabaseHas('orders', ['user_id' => $user->id, 'total' => 749, 'payment_method' => 'cod']);
        $this->assertSame(9, $product->fresh()->stock_quantity);
        $this->assertDatabaseHas('order_items', ['product_id' => $product->id, 'quantity' => 1]);
    }

    public function test_guest_checkout_cannot_assign_an_order_to_a_customer(): void
    {
        config(['services.quote_only' => false]);
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $this->withSession(['cart' => ['item' => [
            'product_id' => $product->id, 'variant_id' => null, 'price' => 349, 'quantity' => 1,
        ]]])->post(route('checkout.store'), [
            'customer_name' => 'Guest', 'phone' => '9876543210', 'email' => $user->email,
            'address_line1' => '12 Garden Road', 'city' => 'Dharamshala', 'state' => 'Himachal Pradesh',
            'postal_code' => '176215', 'payment_method' => 'cod', 'delivery_zone' => 'outer', 'user_id' => $user->id,
        ])->assertRedirect()->assertSessionMissing('cart');
        $this->assertDatabaseHas('orders', ['user_id' => null, 'total' => 1349]);
    }

    public function test_customer_cannot_access_admin_login_or_management_pages(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('admin.login'))->assertRedirect(route('home'));
        $this->get(route('admin.products.index'))->assertForbidden();
    }

    public function test_admin_can_still_sign_in(): void
    {
        $user = User::factory()->create(['is_admin' => true]);
        $this->post(route('admin.login.submit'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }
}
