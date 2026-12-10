# Nursery project reference

Reviewed on 6 October 2026 at the user's request to understand and remember the project. This file preserves context for future sessions; recheck source files before making changes.

## Purpose and stack

- Nature Bloom Flower Nursery: a local nursery storefront with Indian rupee prices and Dharamshala, Himachal Pradesh footer copy.
- Installed Laravel 13.34.0, CLI PHP 8.5.0, Composer 2.8.12, PHPUnit 12.5.38. Composer requires PHP ^8.3 and Laravel ^13.17.
- Server-rendered Blade, Eloquent, plain JavaScript, custom CSS, Vite. Package declarations include Vite ^8, Tailwind ^4 and Lucide ^1.52; Tailwind is not wired into the current CSS or Vite plugins.
- DDEV configuration uses PHP 8.4, nginx-fpm, MariaDB 11.8, and public as document root. The example environment defaults to SQLite and database-backed sessions, cache, and queues. Actual deployed database and data were not inspected.
- No Git repository was detected at the project root during review. README.md remains the Laravel skeleton README.

## Routes and controllers

| Route | Name | Handler |
| --- | --- | --- |
| / | home | HomeController@index |
| /shop | shop.index | ShopController@index |
| /category/{category:slug} | shop.category | ShopController@category |
| /product/{product:slug} | products.show | ProductController@show |

- Home loads up to six active featured categories in sort order, four active best sellers, and four active new arrivals. Product lists eager-load category and primaryImage.
- Shop accepts q (name and descriptions), category (slug), and sort (price_low, price_high, name). Default ordering is newest. Pagination is 12 products with query strings retained.
- Category pages reject inactive categories and list active products with the same sorting and pagination.
- Product pages reject inactive products, load category, ordered images and active variants, and show up to four active related products from the same category.
- bootstrap/app.php adds the /up health route and renders JSON exceptions for API paths or requests expecting JSON. No custom middleware is configured. AppServiceProvider is empty.

## Data model and seeders

- Category: optional parent, children ordered by sort_order, products; slug, description, image, featured/status, sort_order. Parent deletion sets parent_id to null.
- Product belongs to a category; has images, primaryImage filtered by is_primary, and variants. Includes unique slug and optional unique SKU, descriptions, base/sale prices, stock quantity and manage_stock, merchandising flags, status, plant-care attributes, and SEO fields.
- Product current_price chooses sale_price when truthy, otherwise price. in_stock returns true when stock management is off, otherwise checks stock_quantity > 0.
- ProductImage stores a storage-relative image path, primary flag, and sort order. ProductVariant stores name, optional unique SKU, optional base/sale prices, stock, and status.
- Category deletion cascades to products; product deletion cascades to images and variants.
- User is the standard authenticatable model. Only User has a factory.
- DatabaseSeeder calls CategorySeeder then ProductSeeder, both using updateOrCreate by slug.
- Six seeded categories: Indoor Plants, Outdoor Plants, Flowering Plants, Fruit Plants, Pots & Planters, Seeds.
- Eight seeded products: Areca Palm, Monstera Deliciosa, Snake Plant, Peace Lily (best sellers); ZZ Plant, Red Aglaonema, Jade Plant, Hibiscus (new arrivals). Prices span ₹299–₹499. Seeders do not add images or variants.

## Presentation and interactions

- resources/views/layouts/store.blade.php wraps all store pages with reusable header/footer and Vite entries; supports page title and description.
- resources/views/components/store/product-card.blade.php is shared by home, shop, category, and related products. Images use storage paths, with Lucide placeholders when missing.
- Home sections: hero, categories, best sellers and promotion, benefits, new arrivals, story, services, and Instagram-style gallery. Marketing imagery comes from Unsplash.
- Product page: breadcrumbs, gallery/thumbnails, price, stock state, variant radios, quantity controls, cart button, inquiry link, trust points, plant care, escaped multiline description, and related products.
- resources/js/app.js initializes Lucide icons, toggles the mobile menu, swaps gallery images, and increments/decrements quantity with a minimum of one.
- CSS lives under resources/css/store and is imported by resources/css/app.css: variables, base, header, home, shop, footer, responsive. Palette is green/sage/cream; Google Fonts supply DM Sans and DM Serif Display.
- No React, Vue, Livewire, API routes, admin panel, checkout, payments, order models, or custom authentication flows are present in the reviewed application.

## Known gaps observed; not fixed during review

- Cart, wishlist, account/search header buttons, WhatsApp-style inquiry, many navigation/footer links, social links, and directions are placeholders without corresponding workflows.
- Home's plants-under-₹499 promotion sends max_price=499, but ShopController does not filter by max_price.
- Unknown nonempty sort values skip the default ordering. Price sorting uses base price rather than sale/current price.
- Quantity increment does not enforce the input's max=99 or available stock. Variant selection does not update product price or stock.
- The main gallery selects the primary image, while the first thumbnail always receives the active class.
- In responsive.css, several mobile shop/product rules are nested inside .instagram-grid, which scopes them to that element. Desktop navigation disappears at 1200px, but the menu button appears only at 900px.
- Plant-care section condition omits plant_height even though a height card exists inside it.
- Footer has placeholder contact/address details and a greenleafnursery.in email inconsistent with Nature Bloom branding.
- Only two example tests exist. Baseline php artisan test --compact: one unit test passed, homepage feature test failed with missing categories table. Tests use an in-memory SQLite database and the feature test has RefreshDatabase commented out. This is a test setup failure, not proof of a production outage.

## Commands and agent setup

- User preference: run npm commands through DDEV (`ddev npm ...`), including `ddev npm run build` and `ddev npm run dev`.
- composer run dev starts the Laravel development command; npm run dev starts Vite; npm run build builds assets; composer test clears config and runs Artisan tests.
- composer run setup installs dependencies, creates environment/key, migrates, installs npm dependencies and builds. DatabaseSeeder seeds the catalog when explicitly invoked.
- Required bootstrap completed: installed Laravel Boost 2.10.2 as a dev dependency and ran php artisan boost:install. This updated composer.json/composer.lock and generated agent guidelines, skills, Boost settings, and MCP configuration for Codex and Claude Code.
- Read AGENTS.md before future work. Relevant skills are under .agents/skills. Boost MCP tools were not exposed to this running session; configuration is available for later sessions.
- No application behavior was changed during this review. No real environment credentials are recorded here.
