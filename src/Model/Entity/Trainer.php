<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Trainer Entity
 *
 * @property int $id
 * @property string $firstname
 * @property string $lastname
 * @property string $email
 * @property string|null $phonenumber
 * @property int $document_type_id
 * @property string $document
 * @property string|null $country
 * @property string|null $state
 * @property string|null $city
 * @property string|null $address1
 * @property string|null $address2
 * @property \Cake\I18n\FrozenDate|null $birthday
 * @property string $social_networks
 * @property bool $hidden
 * @property string|null $avatars
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 *
 * @property \App\Model\Entity\DocumentType $document_type
 * @property \App\Model\Entity\Course[] $courses
 */
class Trainer extends Entity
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
        'firstname' => true,
        'lastname' => true,
        'email' => true,
        'phonenumber' => true,
        'document_type_id' => true,
        'document' => true,
        'country' => true,
        'state' => true,
        'city' => true,
        'address1' => true,
        'address2' => true,
        'birthday' => true,
        'hidden' => true,
        'picture' => true,
        'social_networks' => true,
        'created' => true,
        'modified' => true,
        'document_type' => true,
        'courses' => true,
    ];

    protected function _setEmail(string $email) : string
    {
        return strtolower($email);
    }

    protected function _setStatus($status) : int
    {
        return ($status || $status == 1) ? 1 : 0;
    }

    protected function _getBirthday($birthday)
    {
        return $birthday == '' || $birthday == null
            ? null
            : \Cake\I18n\FrozenTime::parse($birthday)->i18nFormat('yyyy-MM-dd');
    }

    protected function _getFullname()
    {
        return sprintf('%s %s', $this->firstname, $this->lastname);
    }

    protected function _getSocialNetworksLinks()
    {
        $social_networks = json_decode($this->social_networks);
        foreach ($social_networks as $key => $value)
        {
            if (!strlen($value))
            {
                $social_networks->{$key} = null;
            }
        }
        return $social_networks;
    }
}
