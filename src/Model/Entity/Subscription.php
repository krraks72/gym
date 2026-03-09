<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\I18n\DateTime;
use Cake\ORM\Entity;

/**
 * Subscription Entity
 *
 * @property int $id
 * @property int $client_id
 * @property int $plan_billing_cycles_id
 * @property int $order_id
 * @property \Cake\I18n\FrozenDate|null $registerdate
 * @property string $status
 * @property \Cake\I18n\FrozenDate|null $nextduedate
 * @property \Cake\I18n\FrozenDate|null $nextinvoicedate
 * @property string|null $amount
 * @property int|null $autorenew
 * @property \Cake\I18n\FrozenDate|null $terminationdate
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 *
 * @property \App\Model\Entity\Client $client
 * @property \App\Model\Entity\PlanBillingCycle $planBillingCycle
 * @property \App\Model\Entity\Order $order
 */
class Subscription extends Entity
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
        'client_id' => true,
        'plan_billing_cycles_id' => true,
        'order_id' => true,
        'registerdate' => true,
        'status' => true,
        'nextduedate' => true,
        'nextinvoicedate' => true,
        'amount' => true,
        'autorenew' => true,
        'terminationdate' => true,
        'created' => true,
        'modified' => true,
        'client' => true,
        'plan_billing_cycle' => true,
        'order' => true,
    ];

    protected function _getRegisterdate($registerdate)
    {
        return (!$registerdate)
            ? '-'
            : DateTime::parse($registerdate)->i18nFormat('yyyy-MM-dd');
    }

    protected function _getNextduedate($nextduedate)
    {
        return (!$nextduedate)
            ? '-'
            : DateTime::parse($nextduedate)->i18nFormat('yyyy-MM-dd');
    }
}
