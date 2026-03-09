<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Tax Entity
 *
 * @property int $id
 * @property string $name
 * @property string $country
 * @property bool $status
 * @property string $rate
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 *
 */
class Tax extends Entity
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
        'abbreviation' => true,
        'country' => true,
        'status' => true,
        'fee' => true,
        'plans' => true,
        'courses' => true,
        'created' => true,
        'modified' => true,
    ];

    public function _setName($name): string
    {
        return strtoupper($name);
    }

    public function _setCountry($country): string
    {
        return strtoupper($country);
    }

    public function _setAbbreviation($abbreviation): string
    {
        return strtoupper($abbreviation);
    }
}
