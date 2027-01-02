<?php

namespace App\Http\Controllers\Tenant;

use App\Enums\CustomFieldSet;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\ProductType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\AddToCartRequest;
use App\Http\Requests\Tenant\CheckoutRequest;
use App\Http\Requests\Tenant\UpdateCartItemRequest;
use App\Models\Client;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CartController extends Controller
{
    public function show(Request $request): View
    {
        Gate::authorize('buy', Order::class);

        return view('tenant.cart.show', ['cart' => Order::cartFor($request->user())?->load('items.product')]);
    }

    public function add(AddToCartRequest $request): RedirectResponse
    {
        $product = Product::findOrFail($request->validated('product_id'));
        $quantity = (int) ($request->validated('quantity') ?? 1);
        $cart = Order::cartFor($request->user(), create: true);
        $item = $cart->items()->where('product_id', $product->id)->first();

        if ($cart->items()->exists() && $cart->currency !== $product->currency) {
            return back()->withErrors(['cart' => "Your cart is in {$cart->currency->value}. Place or empty it before adding products priced in {$product->currency->value}."]);
        }

        if ($error = $this->stockError($product, (float) ($item?->quantity ?? 0) + $quantity)) {
            return back()->withErrors(['cart' => $error]);
        }

        DB::connection('tenant')->transaction(function () use ($cart, $product, $item, $quantity) {
            $cart->forceFill(['currency' => $product->currency])->save();

            if ($item) {
                $item->update(['quantity' => (float) $item->quantity + $quantity]);
            } else {
                $cart->items()->save(tap(OrderItem::fromProduct($product, $quantity))->fill(['position' => (int) $cart->items()->max('position') + 1]));
            }

            $cart->recalculate();
        });

        return back()->with('status', "{$product->name} was added to your cart.");
    }

    public function updateItem(UpdateCartItemRequest $request, OrderItem $item): RedirectResponse
    {
        if ($item->product && ($error = $this->stockError($item->product, (float) $request->validated('quantity')))) {
            return back()->withErrors(['cart' => $error]);
        }

        DB::connection('tenant')->transaction(function () use ($request, $item) {
            $item->update(['quantity' => $request->validated('quantity')]);
            $item->order->recalculate();
        });

        return redirect()->route('tenant.cart')->with('status', "{$item->name} was updated.");
    }

    public function removeItem(UpdateCartItemRequest $request, OrderItem $item): RedirectResponse
    {
        DB::connection('tenant')->transaction(function () use ($item) {
            $item->delete();
            $item->order->recalculate();
        });

        return redirect()->route('tenant.cart')->with('status', "{$item->name} was removed from your cart.");
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        Gate::authorize('buy', Order::class);

        $cart = Order::cartFor($request->user())?->load('items');

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('tenant.cart');
        }

        $choosesClient = $request->user()->can('chooseClient', Order::class) && Tenant::current()->hasModule(Client::class);

        return view('tenant.cart.checkout', [
            'cart' => $cart,
            'clients' => $choosesClient ? Client::query()->where('is_active', true)->orderBy('last_name')->orderBy('first_name')->get() : null,
            'paymentMethods' => PaymentMethod::cases(),
            'customFields' => CustomFieldSet::Orders->fields(),
        ]);
    }

    public function place(CheckoutRequest $request): RedirectResponse
    {
        $cart = Order::cartFor($request->user());

        if (! $cart || $cart->items()->doesntExist()) {
            return redirect()->route('tenant.cart');
        }

        DB::connection('tenant')->transaction(function () use ($request, $cart) {
            $cart->takeStock();
            $cart->fill($request->orderAttributes())->forceFill(['status' => OrderStatus::Placed, 'ordered_at' => now()])->save();
            $request->syncCustomFields($cart);
            $cart->recalculate();
        });

        return redirect()->route('tenant.orders.show', $cart)->with('status', "Thank you. {$cart->order_number} was placed.");
    }

    /**
     * Physical products can't be ordered beyond their stock.
     */
    private function stockError(Product $product, float $quantity): ?string
    {
        if ($product->type !== ProductType::Physical || $quantity <= $product->stock_quantity) {
            return null;
        }

        return $product->stock_quantity > 0 ? "Only {$product->stock_quantity} of {$product->name} left in stock." : "{$product->name} is out of stock.";
    }
}
