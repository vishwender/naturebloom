<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_repeated_failed_logins_are_blocked_until_the_limit_resets(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $wrong = ['email' => $admin->email, 'password' => 'wrong-password'];
        $correct = ['email' => $admin->email, 'password' => 'password'];

        for ($attempt = 1; $attempt <= 6; $attempt++) {
            $this->post(route('admin.login.submit'), $wrong)->assertSessionHasErrors('email');
        }

        $this->post(route('admin.login.submit'), $correct)->assertTooManyRequests();
        $this->assertGuest();

        $this->travel(61)->seconds();
        $this->post(route('admin.login.submit'), $correct)->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }
}
