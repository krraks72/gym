<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\Subscription;
use Authorization\IdentityInterface;
use Authorization\Policy\Result;

/**
 * Subscription policy
 */
class SubscriptionPolicy
{
    public function canIndex(IdentityInterface $user, Subscription $subscription)
    {
        if ($user->permissionTo('read_subscription'))
        {
            return true;
        }

        return false;
    }

    /**
     * Check if $user can add Subscription
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Subscription $subscription
     * @return bool
     */
    public function canAdd(IdentityInterface $user, Subscription $subscription)
    {
        return false;
    }

    /**
     * Check if $user can edit Subscription
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Subscription $subscription
     * @return bool
     */
    public function canEdit(IdentityInterface $user, Subscription $subscription)
    {
        return false;
    }

    /**
     * Check if $user can delete Subscription
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Subscription $subscription
     * @return Result
     */
    public function canDelete(IdentityInterface $user, Subscription $subscription)
    {
        if ($user->permissionTo('delete_subscription'))
        {
            return new Result(true);
        }

        return new Result(false, __(POLICY_MESSAGE_ACTION_DENIED));
    }

    /**
     * Check if $user can view Subscription
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Subscription $subscription
     * @return Result
     */
    public function canView(IdentityInterface $user, Subscription $subscription)
    {
        if ($user->permissionTo('read_subscription'))
        {
            return new Result(true);
        }

        return new Result(false, __(POLICY_MESSAGE_ACTION_DENIED));
    }
}
