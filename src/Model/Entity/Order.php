<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Order Entity
 *
 * @property int $id
 * @property int $client_id
 * @property int|null $userid
 * @property \Cake\I18n\DateTime $date
 * @property int $payment_method_id
 * @property string $payment_status
 * @property string $status
 * @property string|null $amount
 * @property string|null $priceoverride
 * @property int $currency_id
 * @property string|null $promocode
 * @property int|null $invoiceid
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Client $client
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\PaymentMethod $payment_method
 * @property \App\Model\Entity\Currency $currency
 * @property \App\Model\Entity\Invoice $invoice
 * @property \App\Model\Entity\CourseEnrollment[] $course_enrollments
 * @property \App\Model\Entity\Subscription[] $subscriptions
 */
class Order extends Entity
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
        'userid' => true,
        'date' => true,
        'payment_method_id' => true,
        'payment_status' => true,
        'status' => true,
        'amount' => true,
        'priceoverride' => true,
        'currency_id' => true,
        'promocode' => true,
        'invoiceid' => true,
        'created' => true,
        'modified' => true,
        'client' => true,
        'user' => true,
        'payment_method' => true,
        'currency' => true,
        'invoice' => true,
        'course_enrollments' => true,
        'subscriptions' => true,
    ];
}
