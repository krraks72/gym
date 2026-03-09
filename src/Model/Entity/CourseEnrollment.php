<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\I18n\DateTime;
use Cake\ORM\Entity;

/**
 * CourseEnrollment Entity
 *
 * @property int $id
 * @property int $client_id
 * @property int $course_id
 * @property int $order_id
 * @property string $status
 * @property \Cake\I18n\FrozenDate|null $registerdate
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 *
 * @property \App\Model\Entity\Client $client
 * @property \App\Model\Entity\Course $course
 */
class CourseEnrollment extends Entity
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
        'course_id' => true,
        'order_id' => true,
        'status' => true,
        'registerdate' => true,
        'created' => true,
        'modified' => true,
        'client' => true,
        'course' => true,
    ];

    protected function _getRegisterdate($registerdate)
    {
        return (!$registerdate)
            ? '-'
            : DateTime::parse($registerdate)->i18nFormat('yyyy-MM-dd');
    }
}
