<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\User;
use Authorization\IdentityInterface;
use Authorization\Policy\Result;

/**
 * User policy
 */
class UserPolicy
{
    public function canIndex(IdentityInterface $user, User $resource)
    {
        if ($user->id == 1 || $user->getRole()->name == 'admin' || $user->permissionTo('read_user'))
        {
            return true;
        }

        return false;
    }

    /**
     * Check if $user can add User
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\User $resource
     * @return bool
     */
    public function canAdd(IdentityInterface $user, User $resource)
    {
        if ($user->permissionTo('create_user'))
        {
            return true;
        }

        return false;
    }

    /**
     * Check if $user can edit User
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\User $admin
     * @return Result
     */
    public function canEdit(IdentityInterface $user, User $admin): Result
    {
        if ($user->permissionTo('update_user') && $admin->id == 1 && $user->id != 1)
        {
            return new Result(false, __(POLICY_MESSAGE_UPDATE_SUPER_ADMIN));
        }

        if (!$user->permissionTo('update_user'))
        {
            return new Result(false, __(POLICY_MESSAGE_ACTION_DENIED));
        }

        return new Result(true);
    }

    /**
     * Check if $user can delete User Admin
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\User $admin The administrator logged.
     * @return Result
     */
    public function canDelete(IdentityInterface $user, User $admin): Result
    {
        if ($user->permissionTo('delete_user') && $admin->id == 1)
        {
            return new Result(false, __(POLICY_MESSAGE_DELETE_SUPER_ADMIN));
        }

        if ($user->permissionTo('delete_user') && $user->id == $admin->id)
        {
            return new Result(false, __(POLICY_MESSAGE_DELETE_ONESELF));
        }

        if (!$user->permissionTo('delete_user'))
        {
            return new Result(false, __(POLICY_MESSAGE_ACTION_DENIED));
        }

        return new Result(true);
    }

    /**
     * Check if $user can view User
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\User $resource
     * @return bool
     */
    public function canView(IdentityInterface $user, User $resource)
    {
        return true;
    }

    public function canEditProfile(IdentityInterface $user, User $admin): Result
    {
        if ($user->permissionTo('update_profile'))
        {
            return new Result(true);
        }

        return new Result(false, POLICY_MESSAGE_ACTION_DENIED);
    }
}
