<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Plan Entity
 *
 * @property int $id
 * @property string $name
 * @property int $item_type_id
 * @property string|null $description
 * @property string|null $short_description
 * @property bool $hidden
 * @property int $qty
 * @property int $tax_id
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\ItemType $item_type
 * @property \App\Model\Entity\PlanBillingCycle[] $plan_billing_cycles
 * @property \App\Model\Entity\Tax $tax
 */
class Plan extends Entity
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
        'description' => true,
        'short_description' => true,
        'hidden' => true,
        'qty' => true,
        'tax_id' => true,
        'created' => true,
        'modified' => true,
        'item_type' => true,
        'plan_billing_cycles' => true,
        'tax' => true,
    ];
}
