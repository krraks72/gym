<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * PaymentMethod Entity
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property string|null $api_key_public_reference
 * @property string|null $api_key_secret_reference
 * @property int $payment_method_type_id
 * @property string|null $bank_account_number
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 *
 * @property \App\Model\Entity\PaymentMethodType $payment_method_type
 */
class PaymentMethod extends Entity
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
        'description' => true,
        'api_key_public_reference' => true,
        'api_key_secret_reference' => true,
        'payment_method_type_id' => true,
        'bank_account_number' => true,
        'created' => true,
        'modified' => true,
        'payment_method_type' => true,
    ];
}
