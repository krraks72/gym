<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Course Entity
 *
 * @property int $id
 * @property string $name
 * @property int $item_type_id
 * @property int $trainer_id
 * @property string|null $description
 * @property string|null $short_description
 * @property string $total
 * @property bool $hidden
 * @property int $qty
 * @property \Cake\I18n\Date $start_date
 * @property \Cake\I18n\Date $end_date
 * @property \Cake\I18n\Time $start_time
 * @property int $duration_minutes
 * @property string|null $days
 * @property int $tax_id
 * @property string|null $images
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\ItemType $item_type
 * @property \App\Model\Entity\Trainer $trainer
 * @property \App\Model\Entity\CourseEnrollment[] $course_enrollments
 * @property \App\Model\Entity\PlanBillingCycleCourse[] $plan_billing_cycle_courses
 */
class Course extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'name' => true,
        'item_type_id' => true,
        'trainer_id' => true,
        'description' => true,
        'short_description' => true,
        'total' => true,
        'hidden' => true,
        'qty' => true,
        'start_date' => true,
        'end_date' => true,
        'start_time' => true,
        'duration_minutes' => true,
        'days' => true,
        'tax_id' => true,
        'picture' => true,
        'created' => true,
        'modified' => true,
        'item_type' => true,
        'trainer' => true,
        'course_enrollments' => true,
        'plan_billing_cycle_courses' => true,
    ];

    protected function _getStartTime($start_time)
    {
        return \Cake\I18n\FrozenTime::parse($start_time)
            ->i18nFormat('HH:mm');
    }

    protected function _getStartDate($start_date)
    {
        return \Cake\I18n\FrozenTime::parse($start_date)
            ->i18nFormat('yyyy-MM-dd');
    }

    protected function _getEndDate($end_date)
    {
        return \Cake\I18n\FrozenTime::parse($end_date)
            ->i18nFormat('yyyy-MM-dd');
    }

    protected function _getEndTime()
    {
        $this->duration_minutes = $this->duration_minutes ?? 0;
        return \Cake\I18n\FrozenTime::parse($this->start_time)
            ->addMinutes($this->duration_minutes)
            ->i18nFormat('HH:mm');
    }
}
