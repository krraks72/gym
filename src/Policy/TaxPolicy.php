<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\Tax;
use Authorization\IdentityInterface;
use Authorization\Policy\Result;

/**
 * Tax policy
 */
class TaxPolicy
{
    public function canIndex(IdentityInterface $user, Tax $tax)
    {
        if ($user->permissionTo('read_tax'))
        {
            return true;
        }

        return false;
    }

    /**
     * Check if $user can add Tax
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Tax $tax
     * @return bool
     */
    public function canAdd(IdentityInterface $user, Tax $tax)
    {
        if ($user->permissionTo('create_tax'))
        {
            return true;
        }

        return false;
    }

    /**
     * Check if $user can edit Tax
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Tax $tax
     * @return Result
     */
    public function canEdit(IdentityInterface $user, Tax $tax)
    {
        if ($user->permissionTo('update_tax'))
        {
            return new Result(true);
        }

        return new Result(false, POLICY_MESSAGE_ACTION_DENIED);
    }

    /**
     * Check if $user can delete Tax
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Tax $tax
     * @return Result
     */
    public function canDelete(IdentityInterface $user, Tax $tax)
    {
        if ($user->permissionTo('delete_tax'))
        {
            return new Result(true);
        }

        return new Result(false, POLICY_MESSAGE_ACTION_DENIED);
    }

    /**
     * Check if $user can view Tax
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Tax $tax
     * @return bool
     */
    public function canView(IdentityInterface $user, Tax $tax)
    {
        return false;
    }
}
