<?php

namespace App\Policies\Sales;

use App\Constants\Permissions;
use App\Models\Sales\SalesInvoice;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SalesInvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission(Permissions::SALES_INVOICES_VIEW);
    }

    public function view(User $user, SalesInvoice $salesInvoice): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if (!$user->hasPermission(Permissions::SALES_INVOICES_VIEW)) {
            return false;
        }

        // LBA Check: Manager can only view if invoice belongs to their warehouse
        // Ensure salesOrder is loaded to check warehouse_id
        $salesInvoice->loadMissing('salesOrder');

        // If invoice is linked to an order, check if user manages that order's warehouse
        if ($salesInvoice->salesOrder && !$user->isManagerOf($salesInvoice->salesOrder->warehouse_id)) {
            return false;
        }

        return true;
    }

    public function create(User $user): bool
    {
        return false; // Currently read-only for managers? Or check CREATE permission if exists
    }

    public function update(User $user, SalesInvoice $salesInvoice): bool
    {
        return false;
    }

    public function delete(User $user, SalesInvoice $salesInvoice): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, SalesInvoice $salesInvoice): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, SalesInvoice $salesInvoice): bool
    {
        return false;
    }
}
