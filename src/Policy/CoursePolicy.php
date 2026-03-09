<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\Course;
use Authorization\IdentityInterface;
use Authorization\Policy\Result;

/**
 * Course policy
 */
class CoursePolicy
{
    public function canIndex(IdentityInterface $user, Course $course)
    {
        if ($user->permissionTo('read_course'))
        {
            return true;
        }

        return false;
    }

    /**
     * Check if $user can add Course
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Course $course
     * @return bool
     */
    public function canAdd(IdentityInterface $user, Course $course)
    {
        if ($user->permissionTo('create_course'))
        {
            return true;
        }

        return false;
    }

    /**
     * Check if $user can edit Course
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Course $course
     * @return Result
     */
    public function canEdit(IdentityInterface $user, Course $course)
    {
        if ($user->permissionTo('update_course'))
        {
            return new Result(true);
        }

        return new Result(false, POLICY_MESSAGE_ACTION_DENIED);
    }

    /**
     * Check if $user can delete Course
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Course $course
     * @return Result
     */
    public function canDelete(IdentityInterface $user, Course $course)
    {
        if ($user->permissionTo('delete_course'))
        {
            return new Result(true);
        }

        return new Result(false, POLICY_MESSAGE_ACTION_DENIED);
    }

    /**
     * Check if $user can view Course
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Course $course
     * @return bool
     */
    public function canView(IdentityInterface $user, Course $course)
    {
        if ($user->permissionTo('read_inscription'))
        {
            return true;
        }

        return false;
    }
}
