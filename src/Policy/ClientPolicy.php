<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\Client;
use Authorization\IdentityInterface;
use Authorization\Policy\Result;

/**
 * Client policy
 */
class ClientPolicy
{
    /**
     * Check if $user can view Clients
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Client $client
     * @return bool
     */
    public function canIndex(IdentityInterface $user, Client $client)
    {
        if ($user->permissionTo('read_client'))
        {
            return true;
        }

        return false;
    }

    /**
     * Check if $user can add Client
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Client $client
     * @return Result
     */
    public function canAdd(IdentityInterface $user, Client $client)
    {
        if ($user->permissionTo('create_client'))
        {
            return new Result(true);
        }

        return new Result(false);
    }

    /**
     * Check if $user can edit Client
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Client $client
     * @return bool|Result
     */
    public function canEdit(IdentityInterface $user, Client $client)
    {
        if ($user->permissionTo('update_client'))
        {
            return new Result(true);
        }

        return new Result(false, POLICY_MESSAGE_ACTION_DENIED);
    }

    /**
     * Check if $user can delete Client
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Client $client
     * @return bool|Result
     */
    public function canDelete(IdentityInterface $user, Client $client)
    {
        if ($user->permissionTo('delete_client'))
        {
            return new Result(true);
        }

        return new Result(false, POLICY_MESSAGE_ACTION_DENIED);
    }

    /**
     * Check if $user can view Client
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Client $client
     * @return bool
     */
    public function canView(IdentityInterface $user, Client $client)
    {
        return false;
    }
}
