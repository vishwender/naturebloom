<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach (['home', 'shop.index', 'shop.categories', 'about', 'shipping', 'contact.index', 'terms', 'privacy'] as $page)
<url><loc>{{ route($page) }}</loc></url>
@endforeach
@foreach($categories as $category)<url><loc>{{ route('shop.category',$category->slug) }}</loc></url>@endforeach
@foreach($products as $product)<url><loc>{{ route('products.show',$product->slug) }}</loc></url>@endforeach
</urlset>
