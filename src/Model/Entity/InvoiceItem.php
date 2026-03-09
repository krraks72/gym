<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * InvoiceItem Entity
 *
 * @property int $id
 * @property int $invoice_id
 * @property int $client_id
 * @property string|null $type
 * @property int $relid
 * @property string|null $description
 * @property string|null $subtotal
 * @property string|null $taxtotal
 * @property string|null $amount
 * @property bool|null $taxed
 * @property \Cake\I18n\DateTime|null $duedate
 * @property string|null $paymentmethod
 * @property string|null $notes
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Invoice $invoice
 * @property \App\Model\Entity\Client $client
 * @property \App\Model\Entity\InvoiceItemTax[] $invoice_item_taxes
 */
class InvoiceItem extends Entity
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
        'invoice_id' => true,
        'client_id' => true,
        'type' => true,
        'relid' => true,
        'description' => true,
        'subtotal' => true,
        'taxtotal' => true,
        'amount' => true,
        'taxed' => true,
        'duedate' => true,
        'paymentmethod' => true,
        'notes' => true,
        'created' => true,
        'modified' => true,
        'invoice' => true,
        'client' => true,
        'invoice_item_taxes' => true,
    ];
}
