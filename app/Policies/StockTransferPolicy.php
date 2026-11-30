<?php

namespace App\Policies;

use App\Models\Inventory\StockTransfer;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class StockTransferPolicy
{
    /**
     * Perform pre-authorization checks.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return null;
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission(\App\Constants\Permissions::TRANSFERS_VIEW);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, StockTransfer $stockTransfer): bool
    {
        return $user->hasPermission(\App\Constants\Permissions::TRANSFERS_VIEW);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission(\App\Constants\Permissions::TRANSFERS_VIEW);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, StockTransfer $stockTransfer): bool
    {
        return $user->hasPermission(\App\Constants\Permissions::TRANSFERS_VIEW) && $stockTransfer->status === StockTransfer::STATUS_DRAFT;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, StockTransfer $stockTransfer): bool
    {
        return $user->hasPermission(\App\Constants\Permissions::TRANSFERS_VIEW) && $stockTransfer->status === StockTransfer::STATUS_DRAFT;
    }

    /**
     * Determine whether the user can approve the transfer.
     * Must be manager of the SOURCE warehouse.
     */
    public function approve(User $user, StockTransfer $stockTransfer): bool
    {
        return $user->hasPermission(\App\Constants\Permissions::TRANSFERS_VIEW) &&
               $stockTransfer->sourceWarehouse->manager_id === $user->id;
    }

    /**
     * Determine whether the user can ship the transfer.
     * Must be manager of the SOURCE warehouse.
     */
    public function ship(User $user, StockTransfer $stockTransfer): bool
    {
        return $user->hasPermission(\App\Constants\Permissions::TRANSFERS_VIEW) &&
               $stockTransfer->sourceWarehouse->manager_id === $user->id;
    }

    /**
     * Determine whether the user can receive the transfer.
     * Must be manager of the DESTINATION warehouse.
     */
    public function receive(User $user, StockTransfer $stockTransfer): bool
    {
        return $user->hasPermission(\App\Constants\Permissions::TRANSFERS_VIEW) &&
               $stockTransfer->destinationWarehouse->manager_id === $user->id;
    }

    /**
     * Determine whether the user can cancel the model.
     */
    public function cancel(User $user, StockTransfer $stockTransfer): bool
    {
        if (!$user->hasPermission(\App\Constants\Permissions::TRANSFERS_VIEW)) {
            return false;
        }

        // Creator can cancel if draft
        if ($stockTransfer->created_by === $user->id && $stockTransfer->status === StockTransfer::STATUS_DRAFT) {
            return true;
        }

        // Source manager can cancel until it is shipped
        if ($stockTransfer->sourceWarehouse->manager_id === $user->id &&
            in_array($stockTransfer->status, [StockTransfer::STATUS_DRAFT, StockTransfer::STATUS_PENDING])) {
            return true;
        }

        return false;
    }
}
