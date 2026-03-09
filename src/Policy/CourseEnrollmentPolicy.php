<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\CourseEnrollment;
use Authorization\IdentityInterface;
use Authorization\Policy\Result;

/**
 * CourseEnrollment policy
 */
class CourseEnrollmentPolicy
{
    public function canIndex(IdentityInterface $user, CourseEnrollment $inscription)
    {
        return $user->permissionTo('read_inscription');
    }

    /**
     * Check if $user can add CourseEnrollment
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\CourseEnrollment $courseEnrollment
     * @return bool
     */
    public function canAdd(IdentityInterface $user, CourseEnrollment $courseEnrollment)
    {
        return false;
    }

    /**
     * Check if $user can edit CourseEnrollment
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\CourseEnrollment $courseEnrollment
     * @return bool
     */
    public function canEdit(IdentityInterface $user, CourseEnrollment $courseEnrollment)
    {
        return false;
    }

    /**
     * Check if $user can delete CourseEnrollment
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\CourseEnrollment $courseEnrollment
     * @return Result
     */
    public function canDelete(IdentityInterface $user, CourseEnrollment $courseEnrollment)
    {
        if ($user->permissionTo('delete_course_enrollment'))
        {
            return new Result(true);
        }

        return new Result(false, __(POLICY_MESSAGE_ACTION_DENIED));
    }

    /**
     * Check if $user can view CourseEnrollment
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\CourseEnrollment $courseEnrollment
     * @return Result
     */
    public function canView(IdentityInterface $user, CourseEnrollment $courseEnrollment)
    {
        return ($user->permissionTo('read_inscription'))
            ? new Result(true)
            : new Result(false, __(POLICY_MESSAGE_ACTION_DENIED));
    }
}
