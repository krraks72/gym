<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\ORM\Entity;

/**
 * Client Entity
 *
 * @property int $id
 * @property string $firstname
 * @property string $lastname
 * @property string $email
 * @property string $password
 * @property string|null $phonenumber
 * @property int $document_type_id
 * @property string $document
 * @property string|null $country
 * @property string|null $state
 * @property string|null $city
 * @property string|null $address1
 * @property string|null $address2
 * @property \Cake\I18n\FrozenDate|null $birthday
 * @property string|null $status
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 */
class Client extends Entity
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
        'password' => true,
        'phonenumber' => true,
        'document_type_id' => true,
        'document' => true,
        'country' => true,
        'state' => true,
        'city' => true,
        'address1' => true,
        'address2' => true,
        'birthday' => true,
        'status' => true,
        'email_verified' => true,
        'created' => true,
        'modified' => true,
    ];

    /**
     * Fields that are excluded from JSON versions of the entity.
     *
     * @var array<string>
     */
    protected array $_hidden = [
        'password',
    ];

    protected function _setPassword(string $password) : ?string
    {
        if (strlen($password) > 0) {
            return (new DefaultPasswordHasher())->hash($password);
        }
    }

    protected function _setEmail(string $email) : string
    {
        return strtolower($email);
    }

    protected function _setStatus($status) : string
    {
        return ($status || $status == 1) ? 'Active' : 'Pending';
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
}
