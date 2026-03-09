<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Currency Entity
 *
 * @property int $id
 * @property string $name
 * @property string $code
 * @property string $symbol
 * @property int|null $decimal_places
 * @property string $exchange_rate
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 *
 * @property \App\Model\Entity\Invoice[] $invoices
 * @property \App\Model\Entity\Order[] $orders
 */
class Currency extends Entity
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
        'code' => true,
        'symbol' => true,
        'decimal_places' => true,
        'exchange_rate' => true,
        'hidden' => true,
        'created' => true,
        'modified' => true,
        'invoices' => true,
        'orders' => true,
    ];

    public function _setName($name)
    {
        return strtoupper($name);
    }

    public function _setCode($code)
    {
        return strtoupper($code);
    }
}
