<?php

namespace App\Policies;

use App\Enums\InvoiceStatus;
use App\Enums\TenantRole;
use App\Models\Invoice;
use App\Models\Tenant;
use App\Models\User;

/**
 * Admins and employees make and handle invoices; clients see and download the issued ones made out to them.
 */
class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return (bool) Tenant::current()?->hasModule(Invoice::class);
    }

    public function view(User $user, Invoice $invoice): bool
    {
        return $this->viewAny($user) && ($this->isAgent($user) || ($invoice->customer_id === $user->id && ! $invoice->isDraft()));
    }

    public function download(User $user, Invoice $invoice): bool
    {
        return $this->view($user, $invoice) && ! $invoice->isDraft();
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user) && $this->isAgent($user);
    }

    public function update(User $user, Invoice $invoice): bool
    {
        return $this->create($user) && $invoice->isDraft();
    }

    public function delete(User $user, Invoice $invoice): bool
    {
        return $this->update($user, $invoice);
    }

    public function issue(User $user, Invoice $invoice): bool
    {
        return $this->update($user, $invoice);
    }

    public function markPaid(User $user, Invoice $invoice): bool
    {
        return $this->create($user) && $invoice->status === InvoiceStatus::Issued;
    }

    public function markUnpaid(User $user, Invoice $invoice): bool
    {
        return $this->create($user) && $invoice->status === InvoiceStatus::Paid;
    }

    public function cancel(User $user, Invoice $invoice): bool
    {
        return $this->create($user) && in_array($invoice->status, [InvoiceStatus::Issued, InvoiceStatus::Paid], true);
    }

    /**
     * Only tenant admins change the company details printed on every invoice.
     */
    public function manageSettings(User $user): bool
    {
        return $this->viewAny($user) && $user->isAdmin();
    }

    private function isAgent(User $user): bool
    {
        return $user->hasRole(TenantRole::Admin, TenantRole::Employee);
    }
}
