<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductController extends Controller
{
    private const PHOTO_MESSAGES = [
        'images.*.image' => 'Choose a valid image for photo :position, such as a JPG, PNG or WebP file.',
        'images.*.max' => 'Photo :position is too large. Choose an image of 5 MB or less.',
        'images.*.uploaded' => 'Photo :position could not be uploaded. Try a smaller image.',
    ];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'boolean'],
            'featured' => ['nullable', 'boolean'],
            'category_id' => ['nullable', 'integer', 'min:1'],
            'stock' => ['nullable', 'in:in,low,out,untracked'],
        ]);

        $query = Product::query()->with(['category.parent.parent', 'primaryImage']);

        if (isset($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        match ($filters['stock'] ?? null) {
            'in' => $query->where('manage_stock', true)->where('stock_quantity', '>', 0),
            'low' => $query->where('manage_stock', true)->whereBetween('stock_quantity', [1, 5]),
            'out' => $query->where('manage_stock', true)->where('stock_quantity', '<=', 0),
            'untracked' => $query->where('manage_stock', false),
            default => null,
        };

        if (isset($filters['q'])) {
            $query->whereAny(['name', 'slug', 'sku'], 'like', '%'.$filters['q'].'%');
        }

        foreach (['status', 'featured'] as $flag) {
            if (isset($filters[$flag])) {
                $query->where($flag, $filters[$flag]);
            }
        }

        $products = $query->latest()->orderByDesc('id')->paginate(20)->withQueryString();
        $categories = Category::adminOptions(Category::with('parent.parent')->get());

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::adminOptions(Category::with('parent.parent')->where('status', true)->get());

        return view(
            'admin.products.create',
            compact('categories')
        );
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $data = $this->validateProduct($request);

        [$product, $variantIds] = DB::transaction(function () use ($request, $data): array {
            $product = Product::create($this->prepareProductData($request, $data));
            $variantIds = $this->syncVariants($product, $data['variants'] ?? []);
            $this->storeImages($request, $product, $variantIds);

            return [$product, $variantIds];
        });

        if ($request->expectsJson()) {
            return response()->json([
                'variantIds' => $variantIds,
                'upload' => route('admin.products.images.store', $product),
                'edit' => route('admin.products.edit', $product),
                'index' => route('admin.products.index'),
            ], 201);
        }

        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                'Product created successfully.'
            );
    }

    public function uploadPhoto(Request $request, Product $product): JsonResponse
    {
        $request->validate([
            'variant_id' => ['nullable', 'integer', Rule::exists('product_variants', 'id')->where('product_id', $product->id)],
            'images' => ['required', 'array', 'size:1'],
            'images.*' => ['required', 'image', 'max:5120'],
        ], self::PHOTO_MESSAGES);

        DB::transaction(function () use ($request, $product): void {
            $this->storeImages($request, Product::lockForUpdate()->findOrFail($product->id), uploadVariantId: $request->integer('variant_id') ?: null);
        });

        return response()->json(['saved' => true], 201);
    }

    public function edit(Product $product)
    {
        $product->load([
            'images',
            'variants',
        ]);

        $categories = Category::adminOptions(
            Category::with('parent.parent')->where('status', true)->orWhere('id', $product->category_id)->get()
        );

        return view(
            'admin.products.edit',
            compact(
                'product',
                'categories'
            )
        );
    }

    public function update(
        Request $request,
        Product $product
    ) {

        $data =
            $this->validateProduct(
                $request,
                $product
            );

        DB::transaction(function () use ($request, $product, $data): void {
            $product->update($this->prepareProductData($request, $data));
            $variantIds = $this->syncVariants($product, $data['variants'] ?? []);
            $this->storeImages($request, $product, $variantIds);
        });

        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                'Product updated successfully.'
            );
    }

    public function destroy(Product $product)
    {
        foreach (
            $product->images as $image
        ) {

            Storage::disk('public')
                ->delete(
                    $image->image
                );
        }

        $product->delete();

        return back()
            ->with(
                'success',
                'Product deleted.'
            );
    }

    private function validateProduct(
        Request $request,
        ?Product $product = null
    ): array {

        if ($request->isNotFilled('slug') && is_string($request->input('name'))) {
            $request->merge(['slug' => Str::slug($request->input('name'))]);
        }

        return $request->validate([

            'category_id' => [
                'required',
                'exists:categories,id',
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
                'unique:products,slug,'
                    .($product?->id ?? 'NULL'),
            ],

            'sku' => [
                'nullable',
                'string',
                'max:100',
                'unique:products,sku,'
                    .($product?->id ?? 'NULL'),
            ],

            'short_description' => [
                'nullable',
                'string',
                'max:500',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'sale_price' => [
                'nullable',
                'numeric',
                'gt:0',
                'lt:price',
            ],

            'stock_quantity' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'plant_type' => [
                'nullable',
                'string',
            ],

            'sunlight' => [
                'nullable',
                'string',
            ],

            'watering' => [
                'nullable',
                'string',
            ],

            'difficulty' => [
                'nullable',
                'string',
            ],

            'plant_height' => [
                'nullable',
                'string',
            ],

            'images' => ['sometimes', 'array'],
            'images.*' => [
                'nullable',
                'image',
                'max:5120',
            ],

            'variants' => ['sometimes', 'array'],
            'variants.*' => ['array:id,name,price,stock_quantity,colour,images'],
            'variants.*.id' => ['nullable', 'integer', 'distinct', Rule::exists('product_variants', 'id')->where('product_id', $product?->id)],
            'variants.*.colour' => ['nullable', 'string', 'regex:/^#[a-fA-F0-9]{6}$/'],
            'variants.*.images' => ['sometimes', 'array'],
            'variants.*.images.*' => ['required', 'image', 'max:5120'],
            'variants.*.name' => [
                'required',
                'distinct:ignore_case',
                'string',
                'max:255',
            ],

            'variants.*.price' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'variants.*.stock_quantity' => [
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
            'short_description.max' => 'Keep the short description to :max characters or fewer. Move extra details to Full Description.',
            'slug.required_with' => 'Enter a slug. One could not be generated from this name.',
            'slug.unique' => 'Another product already uses this slug. Enter a different slug.',
            'sale_price.gt' => 'Enter a sale price above 0, or leave it blank.',
            'sale_price.lt' => 'The sale price must be lower than the regular price.',
            ...self::PHOTO_MESSAGES,
        ]);
    }

    private function prepareProductData(
        Request $request,
        array $data
    ): array {

        if (config('services.quote_only')) {
            unset($data['stock_quantity']);
        } else {
            $data['manage_stock'] = $request->boolean('manage_stock');
        }

        $data['featured'] =
            $request->boolean(
                'featured'
            );

        $data['best_seller'] =
            $request->boolean(
                'best_seller'
            );

        $data['new_arrival'] =
            $request->boolean(
                'new_arrival'
            );

        $data['status'] =
            $request->boolean(
                'status'
            );

        if ($request->has('pet_friendly')) {

            $data['pet_friendly'] =
                $request->boolean(
                    'pet_friendly'
                );
        } else {

            $data['pet_friendly'] =
                null;
        }

        unset(
            $data['images'],
            $data['variants']
        );

        return $data;
    }

    private function storeImages(
        Request $request,
        Product $product,
        array $variantIds = [],
        ?int $uploadVariantId = null
    ): void {
        $photos = [];
        foreach ($request->file('images', []) as $index => $file) {
            $photos["images.{$index}"] = [$file, $uploadVariantId];
        }
        foreach ($variantIds as $key => $id) {
            foreach ($request->file("variants.{$key}.images", []) as $index => $file) {
                $photos["variants.{$key}.images.{$index}"] = [$file, $id];
            }
        }
        if ($photos === []) {
            return;
        }

        $hasPrimary =
            $product
                ->images()
                ->where(
                    'is_primary',
                    true
                )
                ->exists();

        $sortOrder =
            (int) (
                $product
                    ->images()
                    ->max('sort_order')
                ?? 0
            );

        $storedPaths = [];

        try {
            foreach ($photos as $field => [$photo, $variantId]) {
                $path = $photo->store('products', 'public');

                if ($path === false) {
                    throw ValidationException::withMessages([
                        $field => 'The server could not save the photo. Check available storage and write permissions, then select the photos again.',
                    ]);
                }

                $storedPaths[] = $path;
                $product->images()->create([
                    'image' => $path,
                    'product_variant_id' => $variantId,
                    'is_primary' => ! $hasPrimary && count($storedPaths) === 1,
                    'sort_order' => ++$sortOrder,
                ]);
            }
        } catch (\Throwable $exception) {
            if ($storedPaths !== []) {
                Storage::disk('public')->delete($storedPaths);
            }

            throw $exception;
        }
    }

    /** @return array<int, int> */
    private function syncVariants(Product $product, array $rows): array
    {
        $existing = $product->variants()->lockForUpdate()->get()->keyBy('id');
        $ids = [];
        foreach ($rows as $index => $row) {
            $variant = isset($row['id'])
                ? $existing->get($row['id'])
                : $product->variants()->make(['status' => true]);

            if (! $variant) {
                throw ValidationException::withMessages(["variants.{$index}.id" => 'This option is no longer available. Reload the product.']);
            }

            $variant->fill([
                'name' => $row['name'],
                'colour' => $row['colour'] ?? null,
                'price' => $row['price'] ?? null,
                'stock_quantity' => $row['stock_quantity'] ?? $variant->stock_quantity ?? 0,
            ])->save();
            $ids[$index] = $variant->id;
        }

        $removed = array_diff($existing->modelKeys(), $ids);
        if ($removed !== []) {
            $product->images()->whereIn('product_variant_id', $removed)->update(['product_variant_id' => null]);
            $product->variants()->whereKey($removed)->delete();
        }

        return $ids;
    }

    public function setPrimaryImage(
        Product $product,
        ProductImage $image
    ) {
        abort_unless(
            $image->product_id === $product->id,
            404
        );

        DB::transaction(function () use ($product, $image) {

            $product
                ->images()
                ->update([
                    'is_primary' => false,
                ]);

            $image->update([
                'is_primary' => true,
            ]);
        });

        return back()->with(
            'success',
            'Primary image updated successfully.'
        );
    }

    public function deleteImage(
        Product $product,
        ProductImage $image
    ) {
        abort_unless(
            $image->product_id === $product->id,
            404
        );

        $wasPrimary =
            $image->is_primary;

        DB::transaction(function () use (
            $product,
            $image,
            $wasPrimary
        ) {

            Storage::disk('public')
                ->delete(
                    $image->image
                );

            $image->delete();

            if ($wasPrimary) {

                $nextImage =
                    $product
                        ->images()
                        ->orderBy('sort_order')
                        ->orderBy('id')
                        ->first();

                if ($nextImage) {

                    $nextImage->update([
                        'is_primary' => true,
                    ]);
                }
            }
        });

        return back()->with(
            'success',
            'Product image deleted.'
        );
    }

    public function sortImages(
        Request $request,
        Product $product
    ): JsonResponse {

        $data = $request->validate([
            'images' => [
                'required',
                'array',
            ],

            'images.*' => [
                'required',
                'integer',
            ],
        ]);

        $productImageIds = $product
            ->images()
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        foreach ($data['images'] as $imageId) {

            abort_unless(
                in_array(
                    (int) $imageId,
                    $productImageIds,
                    true
                ),
                403
            );
        }

        DB::transaction(function () use (
            $data,
            $product
        ) {

            foreach (
                $data['images'] as $index => $imageId
            ) {

                $product
                    ->images()
                    ->whereKey($imageId)
                    ->update([
                        'sort_order' => $index + 1,
                    ]);
            }
        });

        return response()->json([
            'success' => true,
        ]);
    }
}
