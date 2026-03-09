<?php
declare(strict_types=1);

namespace App\Model\Entity;

use App\Model\Table\RolePermissionsTable;
use App\Model\Table\UsersTable;
use Authentication\Identifier\IdentifierInterface;
use Authentication\IdentityInterface;
use Cake\ORM\Entity;
use Authentication\PasswordHasher\DefaultPasswordHasher;

/**
 * User Entity
 *
 * @property int $id
 * @property string $email
 * @property string $password
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 */
class User extends Entity implements IdentityInterface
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
        'active' => true,
        'created' => true,
        'modified' => true,
        'role_id' => true,
        'roles' => true,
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

    public function getIdentifier(): array|int|string|null
    {
        return $this->id;
    }

    public function getOriginalData(): \ArrayAccess|array
    {
        return $this;
    }


    /**
     * Retrieves the role of the user.
     *
     * @param string|null $property (optional) The specific property of the role to retrieve. Default is null.
     *
     * @return string|mixed The user's role if $property is not provided, otherwise the value of the specified property.
     *
     * @throws Exception If the $user variable is not set.
     */
    public function getRole(string $property = null)
    {
        $user = $this->getUser();
        if (!$property) return $user->role;
        return $user->role->{$property};
    }

    public function permissionTo($permission_name = null): bool
    {
        $rolePermissions = new RolePermissionsTable();
        $role_permission = $rolePermissions->find('all', [
            'contain' => ['Permissions']
        ])
            ->where([
                'role_id' => $this->getUser()->role->id,
                'Permissions.name' => $permission_name
            ])
            ->first();

        if (!$role_permission) return false;
        return true;
    }

    /**
     * Retrieves the user data from the database.
     *
     * This method queries the database to retrieve the user data,
     * including any associated roles. It returns the first result
     * that matches the current user's ID.
     *
     * @return mixed The user data, including roles, or null if not found.
     */
    public function getUser()
    {
        $users = new UsersTable();
        return $users->find()
            ->contain(['Roles'])
            ->where([
                'Users.id' => $this->id
            ])
            ->first();
    }
}
