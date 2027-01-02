<?php

namespace App\Http\Controllers\Tenant;

use App\Enums\CustomFieldSet;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\DeleteOrderRequest;
use App\Http\Requests\Tenant\OrderRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        Gate::authorize('viewAny', Order::class);

        $status = OrderStatus::tryFrom((string) $request->query('status'));
        $status = $status === OrderStatus::Open ? null : $status;

        $orders = Order::query()
            ->visibleTo($request->user())
            ->with(['client', 'creator'])
            ->withCount('items')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderByDesc('ordered_at')
            ->paginate(10)
            ->withQueryString();

        if ($orders->isEmpty() && $orders->currentPage() > 1) {
            return redirect($orders->url($orders->lastPage()));
        }

        return view('tenant.orders.index', [
            'orders' => $orders,
            'status' => $status,
            'counts' => Order::query()->visibleTo($request->user())->selectRaw('status, count(*) as orders_count')->groupBy('status')->pluck('orders_count', 'status'),
        ]);
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        return view('tenant.orders.show', [
            'order' => $order->load(['items', 'client', 'creator', 'updater', 'orderFields']),
            'customFields' => CustomFieldSet::Orders->fields(),
        ]);
    }

    public function edit(Order $order): View
    {
        Gate::authorize('update', $order);

        return view('tenant.orders.edit', [
            'order' => $order->load(['items', 'orderFields']),
            'customFields' => CustomFieldSet::Orders->fields(),
        ]);
    }

    public function update(OrderRequest $request, Order $order): RedirectResponse
    {
        DB::connection('tenant')->transaction(function () use ($request, $order) {
            $wasCancelled = $order->status === OrderStatus::Cancelled;
            $order->fill($request->orderAttributes());

            if (! $wasCancelled && $order->status === OrderStatus::Cancelled) {
                $order->restock();
            }

            $order->save();
            $request->syncCustomFields($order);
            $order->recalculate();
        });

        return redirect()->route('tenant.orders.show', $order)->with('status', "{$order->order_number} was updated.");
    }

    public function destroy(DeleteOrderRequest $request, Order $order): RedirectResponse
    {
        DB::connection('tenant')->transaction(function () use ($order) {
            if (! $order->status->isFinal()) {
                $order->restock();
            }

            $order->delete();
        });

        return redirect()->route('tenant.orders.index')->with('status', "{$order->order_number} was deleted.");
    }
}
