<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * PlanBillingCycle Entity
 *
 * @property int $id
 * @property int $plan_id
 * @property int $billing_cycle_id
 * @property string|null $price
 * @property bool $status
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 *
 * @property \App\Model\Entity\Plan $plan
 * @property \App\Model\Entity\BillingCycle $billing_cycle
 * @property \App\Model\Entity\PlanBillingCycleCourse[] $plan_billing_cycle_courses
 */
class PlanBillingCycle extends Entity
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
        'plan_id' => true,
        'billing_cycle_id' => true,
        'price' => true,
        'status' => true,
        'created' => true,
        'modified' => true,
        'plan' => true,
        'billing_cycle' => true,
        'plan_billing_cycle_courses' => true,
    ];
}
