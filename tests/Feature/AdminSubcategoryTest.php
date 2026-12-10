<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSubcategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_start_and_save_a_subcategory_under_a_parent(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $parent = Category::factory()->create(['name' => 'Indoor Plants']);
        $createUrl = route('admin.categories.create', ['parent_id' => $parent->id]);

        $this->actingAs($admin)->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee($createUrl);

        $this->get($createUrl)
            ->assertOk()
            ->assertSee('Add a subcategory under Indoor Plants.')
            ->assertSee('value="'.$parent->id.'"', false)
            ->assertSee('selected', false);

        $this->post(route('admin.categories.store'), [
            'name' => 'Ferns',
            'parent_id' => $parent->id,
            'status' => true,
            'sort_order' => 0,
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'name' => 'Ferns',
            'slug' => 'ferns',
            'parent_id' => $parent->id,
        ]);
    }
}
