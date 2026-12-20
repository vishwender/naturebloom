<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $settings = Storage::disk('local')->json('nursery.json') ?? [];
        if (isset($settings['number'])) {
            config(['services.whatsapp.enquiry_number' => $settings['number'], 'services.whatsapp.catalog' => 'https://wa.me/c/'.$settings['number']]);
        }
        config(['services.nursery' => array_replace(config('services.nursery'), $settings)]);
        View::composer('layouts.store', function (\Illuminate\View\View $view): void {
            $categories = $view->getData()['catalogue'] ?? $view->getData()['categories'] ?? Category::where('status', true)->orderBy('sort_order')->orderBy('name')->get();
            $groups = $categories->whereNull('parent_id')->where('slug', '!=', 'garden-services')
                ->sortBy('sort_order')
                ->groupBy(fn (Category $category): string => match ($category->slug) {
                    'flowering-plants' => 'Flowering Plants',
                    'pots', 'pots-planters', 'pots-and-planters', 'pot-stands' => 'Pots & Planters',
                    'garden-essentials', 'seeds', 'miniature-garden-pebbles' => 'Garden Essentials',
                    default => 'Plants',
                });

            $view->with('navigation', $categories);
            $view->with('menuGroups', $groups);
            $view->with('menuChildren', $categories->whereNotNull('parent_id')->sortBy('sort_order')->groupBy('parent_id'));
        });
    }
}
