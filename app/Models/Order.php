<?php

namespace App\Models;

use App\Enums\Currency;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\ProductType;
use App\Enums\TenantRole;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Number;
use Illuminate\Validation\ValidationException;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

/**
 * An order. While its status is open it is the user's cart; placing it turns it into a real order.
 */
#[Fillable([
    'client_id', 'status', 'payment_status', 'payment_method', 'currency', 'shipping_total',
    'notes', 'customer_notes', 'billing_address', 'shipping_address', 'metadata',
])]
class Order extends Model
{
    use SoftDeletes, UsesTenantConnection;

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'payment_status' => PaymentStatus::class,
            'payment_method' => PaymentMethod::class,
            'currency' => Currency::class,
            'subtotal' => 'decimal:2',
            'discount_total' => 'decimal:2',
            'tax_total' => 'decimal:2',
            'shipping_total' => 'decimal:2',
            'total' => 'decimal:2',
            'ordered_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'billing_address' => 'array',
            'shipping_address' => 'array',
            'metadata' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            $order->order_number ??= static::nextNumber();
            $order->status ??= OrderStatus::Open;
            $order->payment_status ??= PaymentStatus::Unpaid;
            $order->created_by ??= auth()->id();
        });

        static::saving(function (Order $order) {
            $order->updated_by = auth()->id() ?? $order->updated_by;

            if ($order->isDirty('status')) {
                $reached = fn (OrderStatus ...$statuses) => in_array($order->status, $statuses, true);
                $order->confirmed_at ??= $reached(OrderStatus::Confirmed, OrderStatus::Processing, OrderStatus::Shipped, OrderStatus::Completed) ? now() : null;
                $order->completed_at = $reached(OrderStatus::Completed) ? ($order->completed_at ?? now()) : null;
                $order->cancelled_at = $reached(OrderStatus::Cancelled) ? ($order->cancelled_at ?? now()) : null;
            }
        });
    }

    public static function nextNumber(): string
    {
        $last = static::withTrashed()->orderByDesc('id')->value('order_number');

        return 'ORD-'.str_pad((string) ((int) substr((string) $last, 4) + 1), 5, '0', STR_PAD_LEFT);
    }

    public function getRouteKeyName(): string
    {
        return 'order_number';
    }

    /**
     * The user's cart, created on first use.
     */
    public static function cartFor(User $user, bool $create = false): ?self
    {
        $cart = static::query()->where('created_by', $user->id)->where('status', OrderStatus::Open)->latest('id')->first();

        if ($cart || ! $create) {
            return $cart;
        }

        return tap((new static(['currency' => Currency::PLN]))->forceFill(['created_by' => $user->id]))->save();
    }

    public static function cartCount(User $user): int
    {
        return (int) OrderItem::query()
            ->whereHas('order', fn ($query) => $query->where('created_by', $user->id)->where('status', OrderStatus::Open))
            ->sum('quantity');
    }

    /**
     * Placed orders (not carts). Admins and employees see all of them, others only their own.
     *
     * @param  Builder<Order>  $query
     */
    #[Scope]
    protected function visibleTo(Builder $query, User $user): void
    {
        $query->where('status', '!=', OrderStatus::Open)
            ->when(! $user->hasRole(TenantRole::Admin, TenantRole::Employee), fn ($query) => $query->where('created_by', $user->id));
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class)->orderBy('position')->orderBy('id');
    }

    /**
     * @return BelongsTo<Client, $this>
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * @return BelongsToMany<OrderField, $this>
     */
    public function orderFields(): BelongsToMany
    {
        return $this->belongsToMany(OrderField::class, 'order_field_values')->withPivot('value')->withTimestamps();
    }

    public function isCart(): bool
    {
        return $this->status === OrderStatus::Open;
    }

    /**
     * Sums the lines into the order totals. Shipping is added as a gross amount.
     */
    public function recalculate(): void
    {
        $items = $this->items()->get();
        $subtotal = $items->sum(fn (OrderItem $item) => round((float) $item->quantity * (float) $item->unit_price, 2));

        $this->forceFill([
            'subtotal' => $subtotal,
            'discount_total' => $items->sum('discount_amount'),
            'tax_total' => $items->sum('tax_total'),
            'total' => round((float) $items->sum('gross_total') + (float) $this->shipping_total, 2),
        ])->save();
    }

    /**
     * Takes the ordered physical products out of stock, or fails when there is not enough left.
     */
    public function takeStock(): void
    {
        foreach ($this->stockedItems() as [$item, $product]) {
            if ($product->stock_quantity < (float) $item->quantity) {
                throw ValidationException::withMessages([
                    'stock' => $product->stock_quantity > 0
                        ? "Only {$product->stock_quantity} of {$product->name} left in stock."
                        : "{$product->name} is out of stock.",
                ]);
            }

            $product->decrement('stock_quantity', (int) ceil((float) $item->quantity));
        }
    }

    public function restock(): void
    {
        foreach ($this->stockedItems() as [$item, $product]) {
            $product->increment('stock_quantity', (int) ceil((float) $item->quantity));
        }
    }

    /**
     * Lines of physical products that still exist, with the product locked for the stock change.
     *
     * @return list<array{0: OrderItem, 1: Product}>
     */
    private function stockedItems(): array
    {
        $items = $this->items()->whereNotNull('product_id')->get();
        $products = Product::query()->whereKey($items->pluck('product_id'))->where('type', ProductType::Physical)->lockForUpdate()->get()->keyBy('id');

        return $items->filter(fn (OrderItem $item) => $products->has($item->product_id))
            ->map(fn (OrderItem $item) => [$item, $products[$item->product_id]])
            ->values()
            ->all();
    }

    public function money(float|string|null $amount): ?string
    {
        return $amount === null ? null : Number::currency((float) $amount, in: $this->currency->value, locale: 'en');
    }

    public function customerName(): string
    {
        return $this->client?->name ?? $this->billing_address['name'] ?? $this->creator?->name ?? '—';
    }
}
