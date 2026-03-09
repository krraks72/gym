<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\Invoice;
use Authorization\IdentityInterface;
use Authorization\Policy\Result;

/**
 * Invoice policy
 */
class InvoicePolicy
{
    public function canIndex(IdentityInterface $user, Invoice $invoice)
    {
        return $user->permissionTo('read_invoice');
    }

    /**
     * Check if $user can add Invoice
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Invoice $invoice
     * @return bool
     */
    public function canAdd(IdentityInterface $user, Invoice $invoice)
    {
        return false;
    }

    /**
     * Check if $user can edit Invoice
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Invoice $invoice
     * @return Result
     */
    public function canEdit(IdentityInterface $user, Invoice $invoice)
    {
        if ($user->id == 1 || $user->getRole()->name == 'admin' || $user->permissionTo('UpdateInvoice'))
        {
            return new Result(true);
        }

        return new Result(false);
    }

    /**
     * Check if $user can delete Invoice
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Invoice $invoice
     * @return Result
     */
    public function canDelete(IdentityInterface $user, Invoice $invoice)
    {
        if ($user->permissionTo('delete_invoice'))
        {
            return new Result(true);
        }

        return new Result(false, __(POLICY_MESSAGE_ACTION_DENIED));
    }

    /**
     * Check if $user can view Invoice
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Invoice $invoice
     * @return Result
     */
    public function canView(IdentityInterface $user, Invoice $invoice)
    {
        if ($user->permissionTo('read_invoice'))
        {
            return new Result(true);
        }

        return new Result(false, __(POLICY_MESSAGE_ACTION_DENIED));
    }

    public function canUpdateToPaid(IdentityInterface $user, Invoice $invoice)
    {
        if ($user->permissionTo('update_invoice'))
        {
            return new Result(true);
        }

        return new Result(false, __(POLICY_MESSAGE_ACTION_DENIED));
    }
}
