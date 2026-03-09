<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * PlanBillingCycleCourse Entity
 *
 * @property int $id
 * @property int $plan_billing_cycle_id
 * @property int $course_id
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 *
 * @property \App\Model\Entity\PlanBillingCycle $plan_billing_cycle
 * @property \App\Model\Entity\Course $course
 */
class PlanBillingCycleCourse extends Entity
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
        'plan_billing_cycle_id' => true,
        'course_id' => true,
        'created' => true,
        'modified' => true,
        'plan_billing_cycle' => true,
        'course' => true,
    ];
}
