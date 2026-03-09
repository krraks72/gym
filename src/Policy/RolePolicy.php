<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\Role;
use Authorization\IdentityInterface;
use Authorization\Policy\Result;

/**
 * Role policy
 */
class RolePolicy
{
    public function canIndex(IdentityInterface $user, Role $role)
    {
        if ($user->permissionTo('read_role'))
        {
            return true;
        }

        return false;
    }

    /**
     * Check if $user can add Role
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Role $role
     * @return Result
     */
    public function canAdd(IdentityInterface $user, Role $role)
    {
        if ($user->permissionTo('create_role'))
        {
            return new Result(true);
        }

        return new Result(false);
    }

    /**
     * Check if $user can edit Role
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Role $role
     * @return Result
     */
    public function canEdit(IdentityInterface $user, Role $role)
    {
        if ($user->permissionTo('update_role') && $role->name == 'admin')
        {
            return new Result(false);
        }

        if ($user->getRole('name') == $role->name)
        {
            return new Result(false, __(POLICY_MESSAGE_ACTION_DENIED));
        }

        if (!$user->permissionTo('update_role'))
        {
            return new Result(false, __(POLICY_MESSAGE_ACTION_DENIED));
        }

        return new Result(true);
    }

    /**
     * Check if $user can delete Role
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Role $role
     * @return Result
     */
    public function canDelete(IdentityInterface $user, Role $role)
    {
        if ($user->permissionTo('delete_role') && $role->name == 'admin')
        {
            return new Result(
                false,
                __(POLICY_MESSAGE_DELETE_ADMIN_ROLE)
            );
        }

        if (!$user->permissionTo('delete_role'))
        {
            return new Result(
                false,
                __(POLICY_MESSAGE_ACTION_DENIED)
            );
        }

        return new Result(true);
    }

    /**
     * Check if $user can view Role
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Role $role
     * @return bool
     */
    public function canView(IdentityInterface $user, Role $role)
    {
        return false;
    }
}
