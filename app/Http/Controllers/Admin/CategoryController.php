<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'boolean'],
            'featured' => ['nullable', 'boolean'],
            'parent' => ['nullable', 'string', 'regex:/^(root|children|[1-9][0-9]*)$/'],
        ]);

        $query = Category::query()->with('parent.parent')->withCount('products');

        if (isset($filters['parent'])) {
            match ($filters['parent']) {
                'root' => $query->whereNull('parent_id'),
                'children' => $query->whereNotNull('parent_id'),
                default => $query->where('parent_id', $filters['parent']),
            };
        }

        if (isset($filters['q'])) {
            $query->whereAny(['name', 'slug'], 'like', '%'.$filters['q'].'%');
        }

        foreach (['status', 'featured'] as $flag) {
            if (isset($filters[$flag])) {
                $query->where($flag, $filters[$flag]);
            }
        }

        $showTree = ! $request->anyFilled(['parent', 'q', 'status', 'featured']);
        if ($showTree) {
            $branch = fn ($children) => $children->withCount('products')->with('parent.parent')->orderBy('name')->orderBy('id');
            $query->whereNull('parent_id')->with(['children' => $branch, 'children.children' => $branch]);
        }

        $categories = $query->orderBy('sort_order')->orderBy('name')->orderBy('id')->paginate(20)->withQueryString();
        $rows = $categories->getCollection();
        if ($showTree) {
            $rows = $rows->flatMap(fn (Category $root): array => [
                $root,
                ...$root->children->flatMap(fn (Category $child): array => [$child, ...$child->children]),
            ]);
        }
        $parents = Category::adminOptions($this->parentOptions());

        $featuredCategories = Category::query()
            ->where('status', true)
            ->where('featured', true)
            ->orderBy('sort_order')->orderBy('name')->orderBy('id')
            ->get(['id', 'name', 'sort_order']);

        return view('admin.categories.index', compact('categories', 'rows', 'parents', 'featuredCategories'));
    }

    public function updateFeaturedOrder(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'positions' => ['required', 'array'],
            'positions.*' => ['required', 'integer', 'between:0,4294967295'],
        ], [
            'positions.*.between' => 'Enter a position between 0 and 4294967295.',
        ]);

        DB::transaction(function () use ($data): void {
            $categories = Category::query()->where('status', true)->where('featured', true)
                ->lockForUpdate()->get(['id', 'sort_order']);

            foreach ($categories as $category) {
                if (isset($data['positions'][$category->id])) {
                    $category->sort_order = (int) $data['positions'][$category->id];
                    if ($category->isDirty('sort_order')) {
                        $category->save();
                    }
                }
            }
        });

        return back()->with('success', 'Featured category order saved.');
    }

    public function create(Request $request): View
    {
        $parents = $this->parentOptions();

        $selectedParent = $parents->firstWhere('id', $request->integer('parent_id'));

        $parents = Category::adminOptions($parents);

        return view(
            'admin.categories.create',
            compact('parents', 'selectedParent')
        );
    }

    public function store(Request $request)
    {
        $data = $this->validateCategory(
            $request
        );

        $data['featured'] =
            $request->boolean('featured');

        $data['status'] =
            $request->boolean('status');

        if ($request->hasFile('image')) {

            $data['image'] =
                $request
                    ->file('image')
                    ->store(
                        'categories',
                        'public'
                    );
        }

        Category::create($data);

        return redirect()
            ->route('admin.categories.index')
            ->with(
                'success',
                'Category created successfully.'
            );
    }

    public function edit(Category $category)
    {
        $parents = Category::adminOptions($this->parentOptions($category));

        return view(
            'admin.categories.edit',
            compact(
                'category',
                'parents'
            )
        );
    }

    public function update(
        Request $request,
        Category $category
    ) {

        $data = $this->validateCategory(
            $request,
            $category
        );

        $data['featured'] =
            $request->boolean('featured');

        $data['status'] =
            $request->boolean('status');

        if ($request->hasFile('image')) {

            if ($category->image) {

                Storage::disk('public')
                    ->delete(
                        $category->image
                    );
            }

            $data['image'] =
                $request
                    ->file('image')
                    ->store(
                        'categories',
                        'public'
                    );
        }

        $category->update($data);

        return redirect()
            ->route('admin.categories.index')
            ->with(
                'success',
                'Category updated successfully.'
            );
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {

            return back()
                ->withErrors([
                    'category' => 'This category contains products and cannot be deleted.',
                ]);
        }

        if ($category->children()->exists()) {

            return back()
                ->withErrors([
                    'category' => 'This category has subcategories. Move or delete them first.',
                ]);
        }

        if ($category->image) {

            Storage::disk('public')
                ->delete(
                    $category->image
                );
        }

        $category->delete();

        return back()
            ->with(
                'success',
                'Category deleted.'
            );
    }

    /** @return Collection<int, Category> */
    private function parentOptions(?Category $category = null): Collection
    {
        $hasChildren = $category?->children()->exists();
        if ($hasChildren && $category->children()->has('children')->exists()) {
            return collect();
        }

        $maxParentDepth = $hasChildren ? 1 : 2;

        return Category::with('parent.parent')->get()
            ->filter(fn (Category $parent): bool => count($parent->ancestors()) < $maxParentDepth
                && ! $parent->is($category)
                && (! $category || $parent->parent_id !== $category->id));
    }

    private function validateCategory(
        Request $request,
        ?Category $category = null
    ): array {

        if ($request->isNotFilled('slug') && is_string($request->input('name'))) {
            $request->merge(['slug' => Str::slug($request->input('name'))]);
        }

        $data = $request->validate([

            'parent_id' => [
                'nullable',
                'integer',
                Rule::in($this->parentOptions($category)->pluck('id')->all()),
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'slug' => [
                'required_with:name',
                'string',
                'max:255',
                'unique:categories,slug,'
                    .($category?->id ?? 'NULL'),
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'image' => [
                'nullable',
                'image',
                'max:4096',
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'meta_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'meta_description' => [
                'nullable',
                'string',
            ],

        ], [
            'parent_id.in' => 'Choose an available parent. A category cannot sit under itself or its descendants, and the entire branch must fit within three levels.',
            'slug.required_with' => 'Enter a slug. One could not be generated from this name.',
            'slug.unique' => 'Another category already uses this slug. Enter a different slug.',
        ]);

        if (array_key_exists('sort_order', $data)) {
            $data['sort_order'] ??= 0;
        }

        return $data;
    }
}
