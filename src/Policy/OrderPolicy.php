<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\Order;
use Authorization\IdentityInterface;
use Authorization\Policy\Result;

/**
 * Order policy
 */
class OrderPolicy
{
    public function canIndex(IdentityInterface $user, Order $order)
    {
        return $user->permissionTo('read_order');
    }

    /**
     * Check if $user can add Order
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Order $order
     * @return Result
     */
    public function canAdd(IdentityInterface $user, Order $order)
    {
        return ($user->permissionTo('create_order'))
            ? new Result(true)
            : new Result(false, __(POLICY_MESSAGE_ACTION_DENIED));
    }

    /**
     * Check if $user can edit Order
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Order $order
     * @return bool
     */
    public function canEdit(IdentityInterface $user, Order $order)
    {
    }

    /**
     * Check if $user can delete Order
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Order $order
     * @return Result
     */
    public function canDelete(IdentityInterface $user, Order $order)
    {
        if ($user->permissionTo('delete_order'))
        {
            return new Result(true);
        }

        return new Result(false, __(POLICY_MESSAGE_ACTION_DENIED));
    }

    /**
     * Check if $user can view Order
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Order $order
     * @return bool
     */
    public function canView(IdentityInterface $user, Order $order)
    {
    }
}
