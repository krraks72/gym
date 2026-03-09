<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\Trainer;
use Authorization\IdentityInterface;
use Authorization\Policy\Result;

/**
 * Trainer policy
 */
class TrainerPolicy
{
    public function canIndex(IdentityInterface $user, Trainer $trainer)
    {
        if ($user->id == 1 || $user->getRole()->name == 'admin' || $user->permissionTo('read_trainer'))
        {
            return true;
        }

        return false;
    }

    /**
     * Check if $user can add Trainer
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Trainer $trainer
     * @return bool
     */
    public function canAdd(IdentityInterface $user, Trainer $trainer)
    {
        if ($user->id == 1 || $user->getRole()->name == 'admin' || $user->permissionTo('create_trainer'))
        {
            return true;
        }

        return false;
    }

    /**
     * Check if $user can edit Trainer
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Trainer $trainer
     * @return bool|Result
     */
    public function canEdit(IdentityInterface $user, Trainer $trainer)
    {
        if ($user->permissionTo('update_trainer'))
        {
            return new Result(true);
        }

        return new Result(false, POLICY_MESSAGE_ACTION_DENIED);
    }

    /**
     * Check if $user can delete Trainer
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Trainer $trainer
     * @return bool|Result
     */
    public function canDelete(IdentityInterface $user, Trainer $trainer)
    {
        if ($user->permissionTo('delete_trainer'))
        {
            return new Result(true);
        }

        return new Result(false, POLICY_MESSAGE_ACTION_DENIED);
    }

    /**
     * Check if $user can view Trainer
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Trainer $trainer
     * @return bool
     */
    public function canView(IdentityInterface $user, Trainer $trainer)
    {
        return false;
    }
}
