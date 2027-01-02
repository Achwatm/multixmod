@php($buyer = old('buyer', $invoice->buyer ?? []))
@php($lines = old('items', $invoice->items->map(fn ($item) => [
    'product_id' => $item->product_id,
    'name' => $item->name,
    'sku' => $item->sku,
    'quantity' => $item->quantityLabel(),
    'unit' => $item->unit,
    'unit_price' => $item->unit_price,
    'discount_percent' => (float) $item->discount_percent ? rtrim(rtrim((string) $item->discount_percent, '0'), '.') : '',
    'tax_rate' => rtrim(rtrim((string) $item->tax_rate, '0'), '.'),
])->all()) ?: [[]])
@php($clientId = old('client_id', $invoice->client_id))
@php($linkedClient = $clientsActive && $clientId ? \App\Models\Client::find($clientId) : null)
<form method="POST" action="{{ $action }}" class="card form-card invoice-form" data-invoice-form>
    @csrf
    @isset($method)
        @method($method)
    @endisset

    <h2>Bill to</h2>
    @if ($clientsActive)
        <div class="inv-client" data-client-picker>
            <input type="hidden" name="client_id" value="{{ $linkedClient?->id }}" data-client-input>
            <span class="inv-chip" data-client-chosen @unless ($linkedClient) hidden @endunless>
                <x-icon name="briefcase" class="i" /> <span data-client-label>{{ $linkedClient ? ($linkedClient->company_name ?: $linkedClient->name) : '' }}</span>
                <button type="button" class="inv-chip-clear" title="Unlink client" aria-label="Unlink client" data-client-clear><x-icon name="x" class="i" /></button>
            </span>
            <button type="button" class="inv-pick" data-client-open><x-icon name="briefcase" class="i" /> <span data-client-open-label>{{ $linkedClient ? 'Choose another client' : 'Choose a client' }}</span></button>
            <span class="field-hint">Fills in the details below. You can still change them for this invoice.</span>
        </div>
        @error('client_id') <div class="error">{{ $message }}</div> @enderror
    @endif

    @include('tenant.cart.partials.address', ['key' => 'buyer', 'address' => $invoice->buyer ?? [], 'required' => true])
    <div class="field-row">
        <div class="field">
            <label for="buyer-email">Email <span class="optional">optional</span></label>
            <input id="buyer-email" type="email" name="buyer[email]" value="{{ $buyer['email'] ?? '' }}" maxlength="255">
            @error('buyer.email') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label for="customer_id">Portal account <span class="optional">optional</span></label>
            <select id="customer_id" name="customer_id">
                <option value="">Nobody</option>
                @foreach ($portalClients as $portalClient)
                    <option value="{{ $portalClient->id }}" @selected((string) old('customer_id', $invoice->customer_id) === (string) $portalClient->id)>{{ $portalClient->name }} ({{ $portalClient->email }})</option>
                @endforeach
            </select>
            <div class="field-hint">This client user can see and download the invoice once it is issued.</div>
            @error('customer_id') <div class="error">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="section">
        <h2>Dates and payment</h2>
        <div class="field-row three">
            <div class="field">
                <label for="issue_date">Issue date</label>
                <input id="issue_date" type="date" name="issue_date" value="{{ old('issue_date', $invoice->issue_date?->format('Y-m-d')) }}" required>
                @error('issue_date') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="sale_date">Sale date</label>
                <input id="sale_date" type="date" name="sale_date" value="{{ old('sale_date', $invoice->sale_date?->format('Y-m-d')) }}">
                @error('sale_date') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="due_date">Due date</label>
                <input id="due_date" type="date" name="due_date" value="{{ old('due_date', $invoice->due_date?->format('Y-m-d')) }}">
                @error('due_date') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="field-row">
            <div class="field">
                <label for="currency">Currency</label>
                <select id="currency" name="currency" required data-currency>
                    @foreach (\App\Enums\Currency::cases() as $case)
                        <option value="{{ $case->value }}" @selected(old('currency', $invoice->currency?->value) === $case->value)>{{ $case->value }}</option>
                    @endforeach
                </select>
                @error('currency') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="payment_method">Payment method</label>
                <select id="payment_method" name="payment_method">
                    <option value="">Bank transfer (default)</option>
                    @foreach (\App\Enums\PaymentMethod::cases() as $case)
                        <option value="{{ $case->value }}" @selected(old('payment_method', $invoice->payment_method?->value) === $case->value)>{{ $case->label() }}</option>
                    @endforeach
                </select>
                @error('payment_method') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    <div class="section">
        <h2>Lines</h2>
        @error('items') <div class="error">{{ $message }}</div> @enderror
        <div class="inv-lines-head" aria-hidden="true">
            <span>Description</span><span>Qty</span><span>Unit</span><span>Net price</span><span>Discount %</span><span>VAT %</span><span>Gross</span><span></span>
        </div>
        <div class="inv-lines-body" data-lines>
            @foreach ($lines as $index => $line)
                @include('tenant.invoices.partials.line', ['index' => $index, 'line' => $line])
            @endforeach
        </div>
        <template data-line-template>
            @include('tenant.invoices.partials.line', ['index' => '__INDEX__', 'line' => []])
        </template>

        <div class="inv-lines-foot">
            <div class="inv-add">
                <button type="button" class="btn btn-sm btn-secondary" data-line-add><x-icon name="plus" class="i" /> Add line</button>
                @if ($productsActive)
                    <button type="button" class="btn btn-sm btn-secondary" data-product-open><x-icon name="package" class="i" /> Add product</button>
                @endif
            </div>
            <dl class="inv-sum" aria-live="polite">
                <dt>Net</dt><dd data-sum="net">—</dd>
                <dt>VAT</dt><dd data-sum="tax">—</dd>
                <dt>Total</dt><dd data-sum="gross">—</dd>
            </dl>
        </div>
    </div>

    <div class="section">
        <h2>Notes</h2>
        <div class="field">
            <label for="notes">Printed on the invoice <span class="optional">optional</span></label>
            <textarea id="notes" name="notes" rows="3" maxlength="5000" placeholder="Like: Thank you for your order.">{{ old('notes', $invoice->notes) }}</textarea>
            @error('notes') <div class="error">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="form-actions" style="margin-top: 8px">
        <button type="submit" name="action" value="save" class="btn btn-secondary">Save draft</button>
        <button type="submit" name="action" value="issue" class="btn"><x-icon name="send" class="i" /> Save and issue</button>
        <a href="{{ $cancel }}" class="btn-link">Cancel</a>
    </div>
</form>

@if ($clientsActive)
    @include('tenant.invoices.partials.search-dialog', ['id' => 'client-dialog', 'icon' => 'briefcase', 'title' => 'Choose a client', 'text' => 'Their name, address and tax number are copied to the invoice.', 'placeholder' => 'Search by name, company, email or tax number', 'url' => route('tenant.invoices.clients')])
@endif
@if ($productsActive)
    @include('tenant.invoices.partials.search-dialog', ['id' => 'product-dialog', 'icon' => 'package', 'title' => 'Add a product', 'text' => 'Adds a line with the product name, net price and VAT rate. You can change them afterwards.', 'placeholder' => 'Search by name, SKU or barcode', 'url' => route('tenant.invoices.products')])
@endif
