<?php

namespace App\Models;

use App\Enums\Currency;
use App\Enums\InvoiceStatus;
use App\Enums\PaymentMethod;
use App\Enums\TenantRole;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Number;
use Illuminate\Validation\ValidationException;
use Locale;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

/**
 * An invoice. Drafts can be changed; issuing gives it a number, copies the seller details and locks it.
 */
#[Fillable([
    'order_id', 'client_id', 'customer_id', 'currency', 'payment_method',
    'issue_date', 'sale_date', 'due_date', 'buyer', 'notes',
])]
class Invoice extends Model
{
    use UsesTenantConnection;

    protected function casts(): array
    {
        return [
            'status' => InvoiceStatus::class,
            'currency' => Currency::class,
            'payment_method' => PaymentMethod::class,
            'issue_date' => 'date',
            'sale_date' => 'date',
            'due_date' => 'date',
            'seller' => 'array',
            'buyer' => 'array',
            'subtotal' => 'decimal:2',
            'discount_total' => 'decimal:2',
            'tax_total' => 'decimal:2',
            'total' => 'decimal:2',
            'issued_at' => 'datetime',
            'paid_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Invoice $invoice) {
            $invoice->status ??= InvoiceStatus::Draft;
            $invoice->created_by ??= auth()->id();
        });
    }

    /**
     * The next number of the year in the PREFIX-2027-0001 sequence. Call it inside a transaction.
     */
    public static function nextNumber(string $prefix, int $year): string
    {
        $start = "{$prefix}-{$year}-";
        $last = static::query()->where('invoice_number', 'like', addcslashes($start, '%_').'%')->lockForUpdate()->pluck('invoice_number')
            ->map(fn (string $number) => (int) substr($number, strlen($start)))
            ->max();

        return $start.str_pad((string) ($last + 1), 4, '0', STR_PAD_LEFT);
    }

    /**
     * Admins and employees see every invoice; other users only the issued ones made out to them.
     *
     * @param  Builder<Invoice>  $query
     */
    #[Scope]
    protected function visibleTo(Builder $query, User $user): void
    {
        if (! $user->hasRole(TenantRole::Admin, TenantRole::Employee)) {
            $query->where('customer_id', $user->id)->where('status', '!=', InvoiceStatus::Draft);
        }
    }

    /**
     * Gives the invoice its number and locks it. The seller details are copied so later changes don't alter it.
     */
    public function issue(): void
    {
        $settings = InvoiceSetting::current();

        if (! $settings->isComplete()) {
            throw ValidationException::withMessages(['issue' => 'Fill in your company name and address in the invoice settings before issuing.']);
        }

        $issued = $this->issue_date ?? now()->startOfDay();

        $this->forceFill([
            'invoice_number' => static::nextNumber($settings->number_prefix, $issued->year),
            'status' => InvoiceStatus::Issued,
            'seller' => $settings->sellerDetails(),
            'issue_date' => $issued,
            'sale_date' => $this->sale_date ?? $issued,
            'due_date' => $this->due_date ?? $issued->copy()->addDays($settings->payment_days),
            'issued_at' => now(),
        ])->save();
    }

    public function recalculate(): void
    {
        $items = $this->items()->get();

        $this->forceFill([
            'subtotal' => $items->sum(fn (InvoiceItem $item) => round((float) $item->quantity * (float) $item->unit_price, 2)),
            'discount_total' => $items->sum('discount_amount'),
            'tax_total' => $items->sum('tax_total'),
            'total' => $items->sum('gross_total'),
        ])->save();
    }

    /**
     * Net, VAT and gross per VAT rate, as invoices list them.
     *
     * @return Collection<int, array{rate: string, net: float, tax: float, gross: float}>
     */
    public function taxSummary(): Collection
    {
        return $this->items->groupBy(fn (InvoiceItem $item) => $item->rateLabel())
            ->map(fn (Collection $items, string $rate) => [
                'rate' => $rate,
                'net' => (float) $items->sum('net_total'),
                'tax' => (float) $items->sum('tax_total'),
                'gross' => (float) $items->sum('gross_total'),
            ])
            ->sortByDesc('rate')
            ->values();
    }

    public function isDraft(): bool
    {
        return $this->status === InvoiceStatus::Draft;
    }

    public function isOverdue(): bool
    {
        return $this->status === InvoiceStatus::Issued && $this->due_date?->isPast() && ! $this->due_date->isToday();
    }

    /**
     * The number, or "Draft" before it is issued.
     */
    public function title(): string
    {
        return $this->invoice_number ?? 'Draft invoice';
    }

    /**
     * Used by the shared delete modal.
     */
    protected function name(): Attribute
    {
        return Attribute::get(fn () => $this->title());
    }

    public function buyerName(): string
    {
        return $this->buyer['company'] ?? $this->buyer['name'] ?? '—';
    }

    /**
     * The seller details: the copy on an issued invoice, or the current settings on a draft.
     *
     * @return array<string, string>
     */
    public function sellerDetails(): array
    {
        return $this->seller ?? InvoiceSetting::current()->sellerDetails();
    }

    /**
     * Address lines of the seller or buyer, for the document.
     *
     * @param  array<string, string>  $party
     * @return list<string>
     */
    public static function addressLines(array $party): array
    {
        $street = trim(($party['street'] ?? '').' '.($party['building_number'] ?? '').(isset($party['apartment_number']) ? '/'.$party['apartment_number'] : ''));
        $country = isset($party['country_code']) ? Locale::getDisplayRegion('-'.$party['country_code'], 'en') : null;

        return array_values(array_filter([$street, trim(($party['postal_code'] ?? '').' '.($party['city'] ?? '')), $country]));
    }

    public function money(float|string|null $amount): ?string
    {
        return $amount === null ? null : Number::currency((float) $amount, in: $this->currency->value, locale: 'en');
    }

    /**
     * @return HasMany<InvoiceItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class)->orderBy('position')->orderBy('id');
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * @return BelongsTo<Client, $this>
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * The portal user the invoice is for, who can see and download it.
     *
     * @return BelongsTo<User, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
