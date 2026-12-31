<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.debug' => false]);
    }

    public function test_missing_pages_and_hidden_plants_offer_a_way_back_to_the_shop(): void
    {
        $hidden = Product::factory()->create(['status' => false]);

        foreach (['/no-such-page', route('products.show', $hidden->slug)] as $url) {
            $this->get($url)->assertNotFound()
                ->assertSeeText('We couldn’t find that page')
                ->assertSee('name="q"', false)
                ->assertSee('href="'.route('shop.index').'"', false)
                ->assertSee('href="'.route('home').'"', false);
        }
    }

    public function test_missing_admin_pages_link_to_the_dashboard(): void
    {
        $this->get('/admin/no-such-page')->assertNotFound()
            ->assertSee('href="'.route('admin.dashboard').'"', false)
            ->assertDontSee('name="q"', false)
            ->assertDontSeeText('Browse all plants');
    }

    public function test_customers_opening_the_admin_see_the_no_access_page(): void
    {
        $this->actingAs(User::factory()->create())->get(route('admin.dashboard'))
            ->assertForbidden()->assertSeeText('You can’t open this page');
    }

    public function test_expired_forms_link_back_to_the_form(): void
    {
        Route::post('/expired', fn () => throw new TokenMismatchException);

        $this->from(route('contact.index'))->post('/expired')->assertStatus(419)
            ->assertSeeText('This page was open too long')
            ->assertSee('href="'.route('contact.index').'">Open the form again', false);
        $this->from('https://example.com/form')->post('/expired')->assertStatus(419)
            ->assertDontSee('example.com')->assertDontSeeText('Open the form again');
    }

    public function test_too_many_contact_messages_show_the_wait_page(): void
    {
        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post(route('contact.store'));
        }

        $this->from(route('contact.index'))->post(route('contact.store'))->assertTooManyRequests()
            ->assertSeeText('Please wait a minute')
            ->assertSee('href="'.route('contact.index').'">Go back', false);
    }

    public function test_server_faults_show_a_page_without_details_or_database_access(): void
    {
        Route::get('/broken', fn () => throw new RuntimeException('secret detail'));
        DB::enableQueryLog();

        $this->get('/broken')->assertInternalServerError()
            ->assertSeeText('Something went wrong')->assertDontSee('secret detail');
        $this->assertSame([], DB::getQueryLog());
    }

    /** @return array<string, array{int, string, bool}> */
    public static function otherErrors(): array
    {
        return [
            'maintenance has no shop links' => [503, 'We’ll be back soon', false],
            'other request errors' => [405, 'That didn’t work', true],
        ];
    }

    #[DataProvider('otherErrors')]
    public function test_other_errors_use_a_branded_page(int $status, string $title, bool $hasShopLink): void
    {
        Route::get('/failing', fn () => abort($status));

        $response = $this->get('/failing')->assertStatus($status)->assertSeeText($title);
        $this->assertSame($hasShopLink, str_contains($response->getContent(), 'Browse all plants'));
    }
}
