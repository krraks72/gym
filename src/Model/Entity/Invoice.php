<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Invoice Entity
 *
 * @property int $id
 * @property int $client_id
 * @property string $invoicenum
 * @property \Cake\I18n\Date|null $date
 * @property \Cake\I18n\Date|null $duedate
 * @property \Cake\I18n\Date|null $datepaid
 * @property string|null $subtotal
 * @property string|null $taxtotal
 * @property string|null $total
 * @property int $currency_id
 * @property string|null $taxrate
 * @property string $status
 * @property string $paymentmethod
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Client $client
 * @property \App\Model\Entity\Currency $currency
 * @property \App\Model\Entity\Order[] $orders
 * @property \App\Model\Entity\InvoiceItem[] $invoice_items
 */
class Invoice extends Entity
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
        'invoicenum' => true,
        'date' => true,
        'duedate' => true,
        'datepaid' => true,
        'subtotal' => true,
        'taxtotal' => true,
        'total' => true,
        'currency_id' => true,
        'taxrate' => true,
        'status' => true,
        'paymentmethod' => true,
        'created' => true,
        'modified' => true,
        'client' => true,
        'currency' => true,
        'orders' => true,
        'invoice_items' => true,
    ];

    protected function _getDate($date)
    {
        return $date == '' || $date == null
            ? null
            : \Cake\I18n\FrozenTime::parse($date)->i18nFormat('yyyy-MM-dd');
    }
}
