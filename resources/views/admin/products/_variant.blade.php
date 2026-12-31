<div class="variant-admin-row">
    <div class="variant-header">
        <strong>Variant</strong>
        <button type="button" class="remove-variant"><i data-lucide="trash-2"></i> Remove</button>
    </div>
    @if(!empty($variant['id']))
        <input type="hidden" name="variants[{{ $index }}][id]" value="{{ $variant['id'] }}">
    @endif
    <div class="admin-field">
        <label for="option-{{ $index }}">Colour or size</label>
        <input id="option-{{ $index }}" type="text" name="variants[{{ $index }}][name]" required
               value="{{ $variant['name'] ?? '' }}" placeholder="Red or Medium">
    </div>
    <div class="admin-field">
        <label for="price-{{ $index }}">Price (₹)</label>
        <input id="price-{{ $index }}" type="number" min="0" step="0.01" name="variants[{{ $index }}][price]"
               value="{{ $variant['price'] ?? '' }}" placeholder="Base price">
    </div>
    @unless(config('services.quote_only'))
        <div class="admin-field">
            <label for="stock-{{ $index }}">Stock</label>
            <input id="stock-{{ $index }}" type="number" min="0" name="variants[{{ $index }}][stock_quantity]"
                   value="{{ $variant['stock_quantity'] ?? 0 }}">
        </div>
    @endunless
    <div class="variant-gallery">
        <div class="variant-swatch">
            <label><input type="checkbox" data-use-colour @checked(!empty($variant['colour']))> Colour swatch</label>
            <input type="color" aria-label="Choose swatch colour" name="variants[{{ $index }}][colour]"
               value="{{ $variant['colour'] ?? '#d33854' }}" @disabled(empty($variant['colour']))>
        </div>
        <div class="admin-field">
            <label for="photos-{{ $index }}">Variant photos <small>Optional · 5 MB each</small></label>
            <input type="file" multiple accept="image/jpeg,image/png,image/webp" data-option="{{ $index }}"
                   id="photos-{{ $index }}" name="variants[{{ $index }}][images][]">
        </div>
    </div>
    <div class="variant-previews" aria-label="Selected variant photos"></div>
</div>
