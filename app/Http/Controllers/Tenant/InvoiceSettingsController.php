<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\InvoiceSettingsRequest;
use App\Models\Invoice;
use App\Models\InvoiceSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class InvoiceSettingsController extends Controller
{
    public function edit(): View
    {
        Gate::authorize('manageSettings', Invoice::class);

        return view('tenant.invoices.settings', ['settings' => InvoiceSetting::current()]);
    }

    public function update(InvoiceSettingsRequest $request): RedirectResponse
    {
        InvoiceSetting::current()->fill($request->settings())->save();

        return redirect()->route('tenant.invoices.settings')->with('status', 'The invoice settings were saved. New invoices use them; issued ones keep their details.');
    }
}
