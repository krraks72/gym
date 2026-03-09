<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\Plan;
use Authorization\IdentityInterface;
use Authorization\Policy\Result;

/**
 * Plan policy
 */
class PlanPolicy
{
    public function canIndex(IdentityInterface $user, Plan $plan)
    {
        if ($user->permissionTo('read_plan'))
        {
            return true;
        }

        return false;
    }

    /**
     * Check if $user can add Plan
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Plan $plan
     * @return bool
     */
    public function canAdd(IdentityInterface $user, Plan $plan)
    {
        if ($user->permissionTo('create_plan'))
        {
            return true;
        }

        return false;
    }

    /**
     * Check if $user can edit Plan
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Plan $plan
     * @return Result
     */
    public function canEdit(IdentityInterface $user, Plan $plan)
    {
        if ($user->permissionTo('update_plan'))
        {
            return new Result(true);
        }

        return new Result(false, POLICY_MESSAGE_ACTION_DENIED);
    }

    /**
     * Check if $user can delete Plan
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Plan $plan
     * @return Result
     */
    public function canDelete(IdentityInterface $user, Plan $plan)
    {
        if ($user->permissionTo('delete_plan'))
        {
            return new Result(true);
        }

        return new Result(false, __(POLICY_MESSAGE_ACTION_DENIED));
    }

    /**
     * Check if $user can view Plan
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Plan $plan
     * @return bool
     */
    public function canView(IdentityInterface $user, Plan $plan)
    {
        if ($user->permissionTo('read_plan'))
        {
            return true;
        }

        return false;
    }

    public function canEditCourses(IdentityInterface $user, Plan $plan)
    {
        if ($user->permissionTo('update_plan'))
        {
            return new Result(true);
        }

        return new Result(false, __(POLICY_MESSAGE_ACTION_DENIED));
    }

    /**
     * Check if $user can view Plan
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Plan $plan
     * @return Result
     */
    public function editStatus(IdentityInterface $user, Plan $plan)
    {
        if ($user->permissionTo('update_plan'))
        {
            return new Result(true);
        }

        return new Result(false, __(POLICY_MESSAGE_ACTION_DENIED));
    }
}
