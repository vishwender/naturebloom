<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\AquaticPlantSeeder;
use Database\Seeders\ExoticPlantSeeder;
use Database\Seeders\FloweringPlantSeeder;
use Database\Seeders\HerbPlantSeeder;
use Database\Seeders\NurseryCatalogSeeder;
use Database\Seeders\OutdoorPlantSeeder;
use Database\Seeders\PerennialFloweringPlantSeeder;
use Database\Seeders\StoreCategorySeeder;
use Database\Seeders\SucculentPlantSeeder;
use Database\Seeders\SummerSeasonalPlantSeeder;
use Database\Seeders\WinterSeasonalPlantSeeder;
use Dom\HTMLDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class NurseryCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_category_tiles_only_show_active_featured_categories(): void
    {
        Category::factory()->create(['featured' => false]);
        Category::factory()->create(['featured' => true, 'status' => false]);
        $this->get('/')->assertOk()->assertDontSee('class="nb-categories"', false);

        $featured = Category::factory()->create(['featured' => true]);
        $html = $this->get('/')->assertOk()->getContent();
        $tiles = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelectorAll('.nb-categories a');

        $this->assertCount(1, $tiles);
        $this->assertSame(route('shop.category', $featured->slug), $tiles->item(0)->getAttribute('href'));
    }

    public function test_all_categories_lists_active_categories_before_showing_the_selected_plants(): void
    {
        $featured = Category::factory()->create(['featured' => true, 'sort_order' => 2]);
        $other = Category::factory()->create(['featured' => false, 'sort_order' => 1]);
        Category::factory()->create(['status' => false]);
        Product::factory()->for($featured)->create(['name' => 'Pink Rose']);
        Product::factory()->for($other)->create(['name' => 'Boston Fern']);

        $this->get('/')->assertOk()->assertSee(route('shop.categories'));
        $html = $this->get(route('shop.categories'))->assertOk()
            ->assertDontSeeText('Pink Rose')->assertDontSeeText('Boston Fern')->getContent();
        $tiles = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelectorAll('.nb-categories a');

        $this->assertCount(2, $tiles);
        $this->assertSame(route('shop.category', $other->slug), $tiles->item(0)->getAttribute('href'));
        $this->get($tiles->item(0)->getAttribute('href'))->assertOk()
            ->assertSeeText('Boston Fern')->assertDontSeeText('Pink Rose');
    }

    public function test_parent_categories_open_active_subcategories_before_products(): void
    {
        $parent = Category::factory()->create(['name' => 'Flowering Plants']);
        $roses = Category::factory()->for($parent, 'parent')->create(['name' => 'Roses', 'sort_order' => 2]);
        $lilies = Category::factory()->for($parent, 'parent')->create(['name' => 'Lilies', 'sort_order' => 1]);
        Category::factory()->for($parent, 'parent')->create(['status' => false]);
        Product::factory()->for($parent)->create(['name' => 'Petunia']);
        Product::factory()->for($roses)->create(['name' => 'Pink Rose']);

        $directory = $this->get(route('shop.categories'))->assertOk()->getContent();
        $roots = HTMLDocument::createFromString($directory, LIBXML_NOERROR)->querySelectorAll('.nb-categories a');
        $this->assertCount(1, $roots);
        $this->assertSame(route('shop.category', $parent->slug), $roots->item(0)->getAttribute('href'));

        $all = route('shop.index', ['category' => $parent->slug]);
        $html = $this->get($roots->item(0)->getAttribute('href'))->assertOk()
            ->assertSee($all)->assertDontSeeText('Petunia')->assertDontSeeText('Pink Rose')->getContent();
        $children = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelectorAll('.nb-categories a');
        $this->assertCount(2, $children);
        $this->assertSame(route('shop.category', $lilies->slug), $children->item(0)->getAttribute('href'));
        $this->get($children->item(1)->getAttribute('href'))->assertOk()->assertSeeText('Pink Rose')->assertDontSeeText('Petunia');
        $this->get($all)->assertOk()->assertSeeText('Petunia')->assertSeeText('Pink Rose');
    }

    public function test_header_groups_the_live_pot_and_stand_branches_separately_from_plants(): void
    {
        $pots = Category::factory()->create(['name' => 'Pots', 'slug' => 'pots']);
        $stands = Category::factory()->create(['name' => 'Pot Stands', 'slug' => 'pot-stands']);
        Category::factory()->for($pots, 'parent')->create(['name' => 'Clay Pots']);
        Category::factory()->for($stands, 'parent')->create(['name' => 'Steel Stands']);
        Category::factory()->for($pots, 'parent')->create(['name' => 'Hidden Pots', 'status' => false]);
        Category::factory()->create(['name' => 'Indoor Plants', 'slug' => 'indoor-plants']);
        Category::factory()->create(['name' => 'Seeds', 'slug' => 'seeds']);
        $flowers = Category::factory()->create(['name' => 'Flowering Plants', 'slug' => 'flowering-plants']);
        Category::factory()->for($flowers, 'parent')->create(['name' => 'Seasonal Flowers']);

        foreach (['/', '/shop', '/categories'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $menus = [];
            foreach (HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelectorAll('.nb-nav details') as $menu) {
                $label = trim($menu->querySelector('summary')->textContent);
                foreach ($menu->querySelectorAll('a') as $link) {
                    $menus[$label][] = trim($link->textContent);
                }
            }

            $this->assertSame(['All Plants', 'Indoor Plants'], $menus['Plants']);
            $this->assertEqualsCanonicalizing(['Pots', 'Clay Pots', 'Pot Stands', 'Steel Stands'], $menus['Pots & Planters']);
            $this->assertSame(['All Flowering Plants', 'Seasonal Flowers'], $menus['Flowering Plants']);
            $this->assertSame(['Seeds'], $menus['Garden Essentials']);
        }
    }

    public function test_footer_lists_only_active_parent_categories(): void
    {
        $parent = Category::factory()->create(['name' => 'Parent Plants', 'status' => true, 'sort_order' => 2]);
        Category::factory()->create(['name' => 'Child Plants', 'status' => true, 'sort_order' => 1, 'parent_id' => $parent->id]);
        Category::factory()->create(['name' => 'Hidden Plants', 'status' => false, 'sort_order' => 1]);

        foreach (['/', '/shop', '/contact'] as $page) {
            $html = $this->get($page)->assertOk()->getContent();
            $footer = substr($html, strpos($html, '<footer'));
            $this->assertStringContainsString('Parent Plants', $footer);
            $this->assertStringNotContainsString('Child Plants', $footer);
            $this->assertStringNotContainsString('Hidden Plants', $footer);
        }
    }

    public function test_hanging_plants_use_the_existing_succulents_category(): void
    {
        $disk = Storage::fake('public');
        $this->seed(NurseryCatalogSeeder::class);
        $category = Category::where('slug', 'succulents-cacti')->firstOrFail();
        $this->seed(SucculentPlantSeeder::class);
        $this->seed(SucculentPlantSeeder::class);

        $this->assertDatabaseMissing('categories', ['slug' => 'succulents-cactus']);
        $plants = $category->products()->whereHas('primaryImage')->get();
        $this->assertCount(35, $plants);
        $this->assertDatabaseCount('product_images', 35);
        $this->assertTrue($plants->contains('slug', 'spider-plant-hanging-basket'));
        $this->assertSame('indoor-plants', Product::where('slug', 'spider-plant')->firstOrFail()->category->slug);
        foreach ($plants as $plant) {
            $this->assertTrue($plant->enquiry_only);
            $this->assertNotEmpty($plant->short_description);
            $disk->assertExists($plant->primaryImage->image);
        }
    }

    public function test_aquatic_catalog_includes_both_bamboo_arrangements(): void
    {
        $disk = Storage::fake('public');
        $this->seed(AquaticPlantSeeder::class);
        $this->seed(AquaticPlantSeeder::class);

        $plants = Category::where('slug', 'aquatic-water-garden')->firstOrFail()->products;
        $this->assertEqualsCanonicalizing([
            'water-lettuce', 'water-hyacinth', 'water-lily', 'lotus',
            'lucky-bamboo-2-layer', 'lucky-bamboo-3-layer', 'hydrilla',
        ], $plants->pluck('slug')->all());

        foreach ($plants as $plant) {
            $this->assertTrue($plant->enquiry_only);
            $this->assertNotEmpty($plant->short_description);
            $disk->assertExists($plant->primaryImage->image);
        }
    }

    public function test_exotic_plants_have_enquiry_prices_descriptions_and_primary_images(): void
    {
        $disk = Storage::fake('public');
        $this->seed(ExoticPlantSeeder::class);
        $plants = Category::where('slug', 'exotic-rare-plants')->firstOrFail()->products;
        $this->assertCount(8, $plants);

        foreach ($plants as $plant) {
            $this->assertTrue($plant->enquiry_only);
            $this->assertNotEmpty($plant->short_description);
            $disk->assertExists($plant->primaryImage->image);
        }

        $plants->first()->update(['price' => 250]);
        $this->seed(ExoticPlantSeeder::class);
        $this->assertDatabaseCount('products', 8);
        $this->assertDatabaseCount('product_images', 8);
        $this->assertSame('250.00', $plants->first()->refresh()->price);
    }

    public function test_herb_import_completes_the_existing_catalog_and_preserves_edits(): void
    {
        $disk = Storage::fake('public');
        $this->seed(NurseryCatalogSeeder::class);
        $this->seed(HerbPlantSeeder::class);

        $plants = Category::where('slug', 'herbs-medicinal-plants')->firstOrFail()
            ->products()->whereNotIn('slug', ['drumstick', 'lemon-grass'])->get();
        $this->assertCount(20, $plants);
        foreach ($plants as $plant) {
            $this->assertTrue($plant->enquiry_only);
            $this->assertNotEmpty($plant->short_description);
            $disk->assertExists($plant->primaryImage->image);
        }

        $thyme = $plants->firstWhere('slug', 'thyme');
        $thyme->update(['price' => 125, 'short_description' => 'Nursery thyme']);
        $disk->put('products/custom.jpg', 'custom photo');
        $rosemary = $plants->firstWhere('slug', 'rosemary');
        $rosemary->primaryImage->update(['image' => 'products/missing.jpg']);
        $thyme->primaryImage->update(['image' => 'products/custom.jpg']);
        $this->seed(HerbPlantSeeder::class);
        $this->assertSame('125.00', $thyme->refresh()->price);
        $this->assertSame('Nursery thyme', $thyme->short_description);
        $this->assertSame('products/custom.jpg', $thyme->primaryImage->image);
        $disk->assertExists($rosemary->refresh()->primaryImage->image);
        $this->assertDatabaseCount('product_images', 20);
    }

    public function test_perennial_import_reuses_existing_flowers_and_preserves_summer_listings(): void
    {
        $disk = Storage::fake('public');
        $parent = Category::factory()->create(['slug' => 'flowering-plants']);
        $rose = Product::factory()->for($parent)->create(['slug' => 'rose', 'price' => 125]);
        $this->seed(WinterSeasonalPlantSeeder::class);
        $this->seed(SummerSeasonalPlantSeeder::class);

        $this->seed(PerennialFloweringPlantSeeder::class);
        $this->seed(PerennialFloweringPlantSeeder::class);

        $category = $parent->children()->where('slug', 'perennial-flowering-plants')->firstOrFail();
        $plants = $category->products()->with('primaryImage')->get();
        $this->assertCount(24, $plants);
        $this->assertTrue($plants->contains($rose));
        $this->assertSame('125.00', $rose->refresh()->price);
        $this->assertContains('lupin-perennial', $plants->pluck('slug')->all());
        $this->assertSame('winter-seasonal-flowering-plants-sep-march', Product::where('slug', 'lupin')->firstOrFail()->category->slug);
        $this->assertContains('Dahlia', $plants->pluck('name')->all());
        $this->assertSame(34, Category::where('slug', 'summer-seasonal-flowering-plants-march-june')->firstOrFail()->products()->count());
        foreach ($plants as $plant) {
            $disk->assertExists($plant->primaryImage->image);
        }
    }

    public function test_summer_import_reuses_existing_listings_and_preserves_winter_calendula(): void
    {
        $disk = Storage::fake('public');
        $parent = Category::factory()->create(['slug' => 'flowering-plants']);
        $summer = Category::factory()->for($parent, 'parent')->create(['slug' => 'summer-seasonal-flowering-plants-march-june']);
        $zinnia = Product::factory()->for($parent)->create(['slug' => 'zinnia', 'price' => 125]);
        $this->seed(WinterSeasonalPlantSeeder::class);

        $this->seed(SummerSeasonalPlantSeeder::class);
        $this->seed(SummerSeasonalPlantSeeder::class);

        $plants = $summer->products()->with('primaryImage')->get();
        $this->assertCount(34, $plants);
        foreach (['asiatic-lily', 'oriental-lily', 'gladiolus', 'dahlia-summer', 'canna-lily', 'tuberous-begonia', 'calla-lily', 'rain-lily'] as $slug) {
            $this->assertTrue($plants->contains('slug', $slug), $slug);
        }
        $this->assertTrue($plants->contains($zinnia));
        $this->assertSame('125.00', $zinnia->refresh()->price);
        $this->assertContains('calendula-early-summer', $plants->pluck('slug')->all());
        $this->assertSame('winter-seasonal-flowering-plants-sep-march', Product::where('slug', 'calendula')->firstOrFail()->category->slug);
        foreach ($plants as $plant) {
            $disk->assertExists($plant->primaryImage->image);
        }
    }

    public function test_winter_import_groups_all_plants_and_keeps_existing_prices(): void
    {
        $disk = Storage::fake('public');
        $parent = Category::factory()->create(['slug' => 'flowering-plants']);
        $pansy = Product::factory()->for($parent)->create(['slug' => 'pansy', 'name' => 'Pansy', 'price' => 150]);

        $this->seed(WinterSeasonalPlantSeeder::class);
        $this->seed(WinterSeasonalPlantSeeder::class);

        $winter = $parent->children()->where('slug', 'winter-seasonal-flowering-plants-sep-march')->firstOrFail();
        $plants = $winter->products()->with('primaryImage')->get();
        $this->assertCount(39, $plants);
        foreach (['tulip', 'hyacinth', 'daffodil', 'asiatic-lily-winter', 'ranunculus', 'anemone', 'freesia', 'dwarf-iris', 'gladiolus-winter', 'dahlia-winter', 'cyclamen', 'tuberous-begonia-winter'] as $slug) {
            $this->assertTrue($plants->contains('slug', $slug), $slug);
        }
        $this->assertTrue($plants->contains($pansy));
        $this->assertSame('150.00', $pansy->refresh()->price);
        $this->assertDatabaseCount('product_images', 39);
        foreach ($plants as $plant) {
            $this->assertNotEmpty($plant->short_description);
            $disk->assertExists($plant->primaryImage->image);
        }
    }

    public function test_winter_import_reuses_the_existing_category_and_moves_previous_listings(): void
    {
        Storage::fake('public');
        $parent = Category::factory()->create(['slug' => 'flowering-plants']);
        $winter = Category::factory()->for($parent, 'parent')->create(['slug' => 'winter-seasonal-flowering-plants-sep-march']);
        $previous = Category::factory()->for($parent, 'parent')->create(['slug' => 'winter-seasonal-plants']);
        $petunia = Product::factory()->for($previous)->create(['slug' => 'petunia']);
        $starPetunia = Product::factory()->for($parent)->create(['slug' => 'star-petunia']);

        $this->seed(WinterSeasonalPlantSeeder::class);

        $this->assertModelMissing($previous);
        $this->assertSame($winter->id, $petunia->refresh()->category_id);
        $this->assertSame($winter->id, $starPetunia->refresh()->category_id);
        $this->assertSame(40, $winter->products()->count());
    }

    public function test_flowering_import_reuses_existing_products_and_preserves_prices(): void
    {
        $disk = Storage::fake('public');
        $this->seed(NurseryCatalogSeeder::class);
        $rose = Product::where('slug', 'rose')->firstOrFail();
        $rose->update(['price' => 250]);
        $this->seed(FloweringPlantSeeder::class);
        $this->seed(FloweringPlantSeeder::class);

        $plants = Category::where('slug', 'flowering-plants')->firstOrFail()
            ->products()->with('primaryImage')->whereHas('primaryImage')->get();
        $this->assertCount(81, $plants);
        $this->assertSame('Dahlia', $plants->firstWhere('slug', 'dhalia')->name);
        $this->assertSame('250.00', $rose->refresh()->price);
        $this->assertDatabaseCount('product_images', 81);
        foreach ($plants as $plant) {
            $this->assertNotEmpty($plant->short_description);
            $disk->assertExists($plant->primaryImage->image);
            if (! $plant->is($rose)) {
                $this->assertTrue($plant->enquiry_only);
            }
        }
    }

    public function test_import_preserves_existing_prices_and_groups_seasonal_flowers(): void
    {
        $this->seed(NurseryCatalogSeeder::class);
        $rose = Product::where('slug', 'rose')->firstOrFail();
        $rose->update(['price' => 245, 'stock_quantity' => 7]);

        $this->seed(NurseryCatalogSeeder::class);
        $this->assertDatabaseCount('products', 56);
        $this->assertDatabaseCount('categories', 8);
        $this->assertDatabaseHas('products', ['id' => $rose->id, 'price' => 245, 'stock_quantity' => 7]);
        $this->get(route('shop.category', 'flowering-plants'))->assertOk()->assertSeeText('Daisy');
    }

    public function test_mixed_cart_can_be_sent_to_the_nursery_for_a_quote(): void
    {
        $this->seed(NurseryCatalogSeeder::class);
        $plant = Product::where('slug', 'thyme')->firstOrFail();
        $rose = Product::where('slug', 'rose')->firstOrFail();
        $rose->update(['price' => 245, 'stock_quantity' => 2]);

        $this->get(route('shop.category', 'herbs-medicinal-plants'))->assertOk()->assertSeeText('Add to Cart');
        $this->get(route('products.show', 'thyme'))->assertOk()->assertSeeText('Add to Cart');
        foreach ([$plant, $plant, $rose] as $product) {
            $this->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 1])
                ->assertRedirect(route('cart.index'));
        }
        $this->patch(route('cart.update', $plant->id.':0'), ['quantity' => 3])->assertSessionHasNoErrors();
        $this->get(route('cart.index'))->assertOk()
            ->assertSeeText('Send Cart on WhatsApp')
            ->assertSee(route('cart.enquire'))
            ->assertSeeText('On request')->assertDontSeeText('₹0')->assertDontSeeText('Proceed to Checkout');
        $redirect = $this->post(route('cart.enquire'), ['submission_id' => (string) Str::uuid()])->assertRedirect();
        $this->assertStringContainsString(rawurlencode("Thyme × 3\n- Rose × 1"), $redirect->headers->get('Location'));
        $this->get(route('checkout.index'))->assertRedirect(route('cart.index'));
        $this->post(route('checkout.store'))->assertRedirect(route('cart.index'));
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_category_pagination_keeps_the_selected_sort_order(): void
    {
        $this->seed(NurseryCatalogSeeder::class);
        $url = route('shop.category', 'succulents-cacti').'?sort=name';

        $this->get($url)->assertOk()
            ->assertSeeText('Showing 1–20 of 24 results')
            ->assertSee($url.'&page=2')
            ->assertSee('rel="next"', false);

        $this->get($url.'&page=2')->assertOk()
            ->assertSeeText('Showing 21–24 of 24 results')
            ->assertSee($url.'&page=1')
            ->assertSee('rel="prev"', false)
            ->assertDontSee('rel="next"', false);
    }

    public function test_outdoor_import_merges_the_duplicate_and_preserves_colour_galleries(): void
    {
        $disk = Storage::fake('public');
        $parent = Category::factory()->create(['slug' => 'outdoor-plants']);
        $child = Category::factory()->for($parent, 'parent')->create(['slug' => 'outdoor-landscaping-plants']);
        $gardenia = Product::factory()->for($child)->create(['name' => 'Gardenia', 'price' => 280]);
        $this->seed(OutdoorPlantSeeder::class);
        $this->seed(OutdoorPlantSeeder::class);

        $this->assertModelMissing($child);
        $this->assertSame($parent->id, $gardenia->refresh()->category_id);
        $this->assertSame('280.00', $gardenia->price);
        $this->get('/category/outdoor-landscaping-plants')->assertRedirect('/category/outdoor-plants');
        $plants = $parent->products()->with(['images', 'variants'])->get()->keyBy('name');
        $this->assertCount(15, $plants);
        $this->assertDatabaseCount('product_images', 21);
        $this->assertDatabaseCount('product_variants', 12);
        foreach ($plants as $plant) {
            $this->assertCount(1, $plant->images->where('is_primary', true));
            foreach ($plant->images as $image) {
                $disk->assertExists($image->image);
            }
        }
        foreach ([
            'Ixora' => ['Red', 'Yellow'], 'Bougainvillea' => ['Pink', 'White'],
            'Allamanda' => ['Yellow', 'Purple'], 'Lagerstroemia' => ['Pink', 'White'],
            'Tecoma' => ['Yellow', 'Orange'], 'Camellia' => ['Red', 'White'],
        ] as $name => $colours) {
            $plant = $plants[$name];
            $this->assertEqualsCanonicalizing($colours, $plant->variants->pluck('name')->all());
            foreach ($plant->variants as $variant) {
                $this->assertNotNull($variant->colour);
                $this->assertTrue($plant->images->contains('product_variant_id', $variant->id));
            }
        }
    }

    public function test_category_merge_keeps_existing_products_and_old_links(): void
    {
        $seasonal = Category::factory()->create(['slug' => 'seasonal-flowers']);
        $landscaping = Category::factory()->create(['slug' => 'landscaping']);
        $daisy = Product::factory()->for($seasonal)->create();
        $tree = Product::factory()->for($landscaping)->create();

        $this->seed(StoreCategorySeeder::class);
        $this->seed(StoreCategorySeeder::class);

        $this->assertSame('flowering-plants', $daisy->refresh()->category->slug);
        $this->assertSame('outdoor-plants', $tree->refresh()->category->slug);
        $this->get('/category/seasonal-flowers')->assertRedirect('/category/flowering-plants');
        $this->get('/category/landscaping')->assertRedirect('/category/outdoor-plants');
        $this->assertSame(6, Category::where('status', true)->count());
        $this->get('/')->assertOk()->assertSeeText('Bringing Nature Closer to You')
            ->assertSeeText('Exotic & Rare Plants')->assertSeeText('Miniature Garden & Pebbles')
            ->assertSeeText('Succulents & Cactus')->assertSeeText('Indoor & Ornamental Plants')
            ->assertSeeText('Outdoor & Landscaping Plants')->assertDontSeeText('Seasonal Flowers');
    }
}
