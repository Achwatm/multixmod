{{-- One invoice line. Expects $index and $line (an array of the values); the template uses __INDEX__. --}}
@php($name = fn (string $field) => "items[{$index}][{$field}]")
@php($lineError = fn (string $field) => $errors->first("items.{$index}.{$field}"))
<div class="inv-line" data-line>
    <input type="hidden" name="{{ $name('product_id') }}" value="{{ $line['product_id'] ?? '' }}" data-f="product_id">
    <div class="inv-cell inv-cell-desc">
        <span class="inv-cell-label">Description</span>
        <input type="text" name="{{ $name('name') }}" value="{{ $line['name'] ?? '' }}" required maxlength="255" placeholder="Product or service" aria-label="Description" data-f="name">
        <input type="text" name="{{ $name('sku') }}" value="{{ $line['sku'] ?? '' }}" maxlength="100" placeholder="SKU, optional" aria-label="SKU" class="inv-sku" data-f="sku">
    </div>
    <label class="inv-cell">
        <span class="inv-cell-label">Qty</span>
        <input type="number" name="{{ $name('quantity') }}" value="{{ $line['quantity'] ?? 1 }}" required min="0.001" step="0.001" aria-label="Quantity" data-f="quantity">
    </label>
    <label class="inv-cell">
        <span class="inv-cell-label">Unit</span>
        <input type="text" name="{{ $name('unit') }}" value="{{ $line['unit'] ?? 'pcs' }}" required maxlength="20" aria-label="Unit" data-f="unit">
    </label>
    <label class="inv-cell">
        <span class="inv-cell-label">Net price</span>
        <input type="number" name="{{ $name('unit_price') }}" value="{{ $line['unit_price'] ?? '' }}" required min="0" step="0.01" placeholder="0.00" aria-label="Net unit price" data-f="unit_price">
    </label>
    <label class="inv-cell">
        <span class="inv-cell-label">Discount %</span>
        <input type="number" name="{{ $name('discount_percent') }}" value="{{ $line['discount_percent'] ?? '' }}" min="0" max="100" step="0.01" placeholder="0" aria-label="Discount percent" data-f="discount_percent">
    </label>
    <label class="inv-cell">
        <span class="inv-cell-label">VAT %</span>
        <input type="number" name="{{ $name('tax_rate') }}" value="{{ $line['tax_rate'] ?? 23 }}" required min="0" max="100" step="0.01" aria-label="VAT percent" data-f="tax_rate">
    </label>
    <div class="inv-cell inv-cell-total">
        <span class="inv-cell-label">Gross</span>
        <output data-line-total>—</output>
    </div>
    <button type="button" class="inv-remove" title="Remove line" aria-label="Remove line" data-line-remove><x-icon name="trash" class="i" /></button>
    @if (is_int($index) || ctype_digit((string) $index))
        @foreach (['name', 'quantity', 'unit', 'unit_price', 'discount_percent', 'tax_rate', 'product_id'] as $field)
            @if ($message = $lineError($field))
                <div class="error inv-line-error">{{ $message }}</div>
            @endif
        @endforeach
    @endif
</div>
