<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::query()
            ->with('parent')
            ->withCount('products')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(20);

        return view(
            'admin.categories.index',
            compact('categories')
        );
    }

    public function create(Request $request): View
    {
        $parents = Category::query()
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get();

        $selectedParent = $parents->firstWhere('id', $request->integer('parent_id'));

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

        $data['slug'] =
            $request->slug
            ?: Str::slug($data['name']);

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
        $parents = Category::query()
            ->whereNull('parent_id')
            ->where(
                'id',
                '!=',
                $category->id
            )
            ->orderBy('name')
            ->get();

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

        $data['slug'] =
            $request->slug
            ?: Str::slug($data['name']);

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

    private function validateCategory(
        Request $request,
        ?Category $category = null
    ): array {

        return $request->validate([

            'parent_id' => [
                'nullable',
                'exists:categories,id',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'slug' => [
                'nullable',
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

        ]);
    }
}
