<?php

namespace App\Http\Controllers\Tenant;

use App\Enums\Currency;
use App\Enums\InvoiceStatus;
use App\Enums\TenantRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\DeleteInvoiceRequest;
use App\Http\Requests\Tenant\InvoiceRequest;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceSetting;
use App\Models\Product;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        Gate::authorize('viewAny', Invoice::class);

        $status = InvoiceStatus::tryFrom((string) $request->query('status'));

        $invoices = Invoice::query()
            ->visibleTo($request->user())
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderByRaw("case when status = 'draft' then 0 else 1 end")
            ->orderByDesc('issue_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        if ($invoices->isEmpty() && $invoices->currentPage() > 1) {
            return redirect($invoices->url($invoices->lastPage()));
        }

        return view('tenant.invoices.index', [
            'invoices' => $invoices,
            'status' => $status,
            'counts' => Invoice::query()->visibleTo($request->user())->selectRaw('status, count(*) as invoices_count')->groupBy('status')->pluck('invoices_count', 'status'),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Invoice::class);

        $settings = InvoiceSetting::current();

        return view('tenant.invoices.create', [
            'invoice' => new Invoice([
                'currency' => Currency::PLN,
                'issue_date' => today(),
                'sale_date' => today(),
                'due_date' => today()->addDays($settings->payment_days),
                'buyer' => [],
            ]),
            ...$this->formOptions(),
        ]);
    }

    public function store(InvoiceRequest $request): RedirectResponse
    {
        $invoice = DB::connection('tenant')->transaction(function () use ($request) {
            $invoice = Invoice::create($request->invoiceAttributes());
            $invoice->items()->createMany($request->items());
            $invoice->recalculate();

            return $invoice;
        });

        return $this->afterSave($invoice, $request->wantsIssue(), 'The draft invoice was saved.');
    }

    public function show(Invoice $invoice): View
    {
        Gate::authorize('view', $invoice);

        return view('tenant.invoices.show', [
            'invoice' => $invoice->load(['items', 'order', 'client', 'customer']),
            'settingsComplete' => InvoiceSetting::current()->isComplete(),
        ]);
    }

    public function edit(Invoice $invoice): View
    {
        Gate::authorize('update', $invoice);

        return view('tenant.invoices.edit', ['invoice' => $invoice->load(['items', 'client']), ...$this->formOptions()]);
    }

    public function update(InvoiceRequest $request, Invoice $invoice): RedirectResponse
    {
        DB::connection('tenant')->transaction(function () use ($request, $invoice) {
            $invoice->update($request->invoiceAttributes());
            $invoice->items()->delete();
            $invoice->items()->createMany($request->items());
            $invoice->recalculate();
        });

        return $this->afterSave($invoice, $request->wantsIssue(), 'The draft invoice was saved.');
    }

    public function destroy(DeleteInvoiceRequest $request, Invoice $invoice): RedirectResponse
    {
        $invoice->delete();

        return redirect()->route('tenant.invoices.index')->with('status', 'The draft invoice was deleted.');
    }

    public function issue(Invoice $invoice): RedirectResponse
    {
        Gate::authorize('issue', $invoice);

        return $this->afterSave($invoice, true);
    }

    public function markPaid(Invoice $invoice): RedirectResponse
    {
        Gate::authorize('markPaid', $invoice);

        $invoice->forceFill(['status' => InvoiceStatus::Paid, 'paid_at' => now()])->save();

        return back()->with('status', "{$invoice->invoice_number} is marked as paid.");
    }

    public function markUnpaid(Invoice $invoice): RedirectResponse
    {
        Gate::authorize('markUnpaid', $invoice);

        $invoice->forceFill(['status' => InvoiceStatus::Issued, 'paid_at' => null])->save();

        return back()->with('status', "{$invoice->invoice_number} is marked as unpaid.");
    }

    public function cancel(Invoice $invoice): RedirectResponse
    {
        Gate::authorize('cancel', $invoice);

        $invoice->forceFill(['status' => InvoiceStatus::Cancelled, 'cancelled_at' => now()])->save();

        return back()->with('status', "{$invoice->invoice_number} was cancelled. It keeps its number.");
    }

    public function pdf(Invoice $invoice): Response
    {
        Gate::authorize('download', $invoice);

        return Pdf::loadView('tenant.invoices.pdf', ['invoice' => $invoice->load('items')])
            ->setOption('isFontSubsettingEnabled', true)
            ->setPaper('a4')
            ->download("{$invoice->invoice_number}.pdf");
    }

    /**
     * Clients for the "Choose a client" dialog, loaded as the user types.
     */
    public function searchClients(Request $request): JsonResponse
    {
        Gate::authorize('create', Invoice::class);
        abort_unless(InvoiceRequest::clientsActive(), 404);

        $like = '%'.addcslashes(trim((string) $request->query('q')), '\\%_').'%';

        $clients = Client::query()
            ->where('is_active', true)
            ->where(fn ($query) => $query->where('first_name', 'like', $like)->orWhere('last_name', 'like', $like)
                ->orWhere('company_name', 'like', $like)->orWhere('email', 'like', $like)->orWhere('tax_number', 'like', $like))
            ->orderBy('company_name')->orderBy('last_name')
            ->limit(10)
            ->get();

        return response()->json(['data' => $clients->map(fn (Client $client) => [
            'id' => $client->id,
            'title' => $client->company_name ?: $client->name,
            'text' => implode(', ', array_filter([$client->company_name ? $client->name : null, ...$client->addressLines()])),
            'meta' => $client->tax_number ? "Tax number {$client->tax_number}" : ($client->email ?? ''),
            'buyer' => array_filter([
                'name' => $client->name,
                'company' => $client->company_name,
                'tax_number' => $client->tax_number,
                'street' => $client->street,
                'building_number' => $client->building_number,
                'apartment_number' => $client->apartment_number,
                'postal_code' => $client->postal_code,
                'city' => $client->city,
                'country_code' => $client->country_code,
                'phone' => $client->phone,
                'email' => $client->email,
            ], fn ($value) => filled($value)),
        ])]);
    }

    /**
     * Products for the "Add product" dialog, loaded as the user types.
     */
    public function searchProducts(Request $request): JsonResponse
    {
        Gate::authorize('create', Invoice::class);
        abort_unless(InvoiceRequest::productsActive(), 404);

        $like = '%'.addcslashes(trim((string) $request->query('q')), '\\%_').'%';

        $products = Product::query()
            ->where(fn ($query) => $query->where('name', 'like', $like)->orWhere('sku', 'like', $like)->orWhere('barcode', 'like', $like))
            ->orderBy('name')
            ->limit(10)
            ->get();

        return response()->json(['data' => $products->map(fn (Product $product) => [
            'id' => $product->id,
            'title' => $product->name,
            'text' => implode(', ', array_filter([$product->sku, $product->type->label()])),
            'meta' => $product->money($product->price).' net',
            'item' => [
                'product_id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'unit_price' => $product->price,
                'tax_rate' => rtrim(rtrim((string) $product->tax_rate, '0'), '.'),
                'unit' => 'pcs',
            ],
        ])]);
    }

    /**
     * Issues the invoice when asked. A draft that can't be issued yet stays saved, with the reason shown.
     */
    private function afterSave(Invoice $invoice, bool $issue, ?string $saved = null): RedirectResponse
    {
        if (! $issue) {
            return redirect()->route('tenant.invoices.show', $invoice)->with('status', $saved);
        }

        try {
            DB::connection('tenant')->transaction(fn () => $invoice->issue());
        } catch (ValidationException $exception) {
            return redirect()->route('tenant.invoices.show', $invoice)->withErrors($exception->errors());
        }

        return redirect()->route('tenant.invoices.show', $invoice)->with('status', "{$invoice->invoice_number} was issued.");
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'clientsActive' => InvoiceRequest::clientsActive(),
            'productsActive' => InvoiceRequest::productsActive(),
            'portalClients' => User::query()->where('role', TenantRole::Client->value)->where('is_active', true)->orderBy('name')->get(),
        ];
    }
}
