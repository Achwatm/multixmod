<form method="POST" action="{{ $action }}" class="card form-card product-form">
    @csrf
    @isset($method)
        @method($method)
    @endisset

    <h2>Product</h2>
    <div class="field-row">
        <div class="field">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required maxlength="255" autocomplete="off" data-slug-source>
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label for="slug">Slug</label>
            <input id="slug" type="text" name="slug" value="{{ old('slug', $product->slug) }}" maxlength="255" autocomplete="off" spellcheck="false" placeholder="made-from-the-name" data-placeholder="made-from-the-name" data-slug>
            <div class="field-hint">Used in the address. Leave empty to make it from the name.</div>
            @error('slug') <div class="error">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="field-row">
        <div class="field">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id">
                <option value="">No category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <div class="field-hint"><a href="{{ route('tenant.products.categories.index') }}">Manage categories</a></div>
            @error('category_id') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label for="type">Type</label>
            <select id="type" name="type" required>
                @foreach (\App\Enums\ProductType::cases() as $type)
                    <option value="{{ $type->value }}" @selected(old('type', $product->type?->value) === $type->value)>{{ $type->label() }}</option>
                @endforeach
            </select>
            @error('type') <div class="error">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="field">
        <label for="description">Description</label>
        <textarea id="description" name="description" maxlength="5000" rows="4">{{ old('description', $product->description) }}</textarea>
        @error('description') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="section">
        <h2>Identification</h2>
        <div class="field-row">
            <div class="field">
                <label for="sku">SKU</label>
                <input id="sku" type="text" name="sku" value="{{ old('sku', $product->sku) }}" maxlength="64" autocomplete="off" spellcheck="false">
                <div class="field-hint">Your internal product number.</div>
                @error('sku') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="barcode">Barcode</label>
                <input id="barcode" type="text" name="barcode" value="{{ old('barcode', $product->barcode) }}" maxlength="20" inputmode="numeric" autocomplete="off">
                <div class="field-hint">EAN / GTIN, 8 to 14 digits.</div>
                @error('barcode') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    <div class="section">
        <h2>Pricing and stock</h2>
        <div class="field-row prices">
            <div class="field">
                <label for="price">Price</label>
                <input id="price" type="number" name="price" value="{{ old('price', $product->price) }}" required min="0" step="0.01" inputmode="decimal">
                <div class="field-hint">Net selling price.</div>
                @error('price') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="purchase_price">Purchase price</label>
                <input id="purchase_price" type="number" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price) }}" min="0" step="0.01" inputmode="decimal">
                @error('purchase_price') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="tax_rate">VAT %</label>
                <input id="tax_rate" type="number" name="tax_rate" value="{{ old('tax_rate', $product->tax_rate) }}" required min="0" max="100" step="0.01" inputmode="decimal">
                @error('tax_rate') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="currency">Currency</label>
                <select id="currency" name="currency" required>
                    @foreach (\App\Enums\Currency::cases() as $currency)
                        <option value="{{ $currency->value }}" @selected(old('currency', $product->currency?->value) === $currency->value)>{{ $currency->value }}</option>
                    @endforeach
                </select>
                @error('currency') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="field-row">
            <div class="field">
                <label for="stock_quantity">Stock</label>
                <input id="stock_quantity" type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" required min="0" step="1" inputmode="numeric">
                <div class="field-hint">Units in stock right now.</div>
                @error('stock_quantity') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    @include('partials.manage.custom-fields-form', ['owner' => $product, 'relation' => 'productAttributes'])

    <div class="form-actions" style="margin-top: 8px">
        <button type="submit" class="btn">{{ $submit }}</button>
        <a href="{{ $cancel }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>
