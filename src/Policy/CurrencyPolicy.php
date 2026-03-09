<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\Currency;
use Authorization\IdentityInterface;
use Authorization\Policy\Result;

/**
 * Currency policy
 */
class CurrencyPolicy
{
    public function canIndex(IdentityInterface $user, Currency $currency)
    {
        if ($user->permissionTo('read_currency'))
        {
            return true;
        }

        return false;
    }

    /**
     * Check if $user can add Currency
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Currency $currency
     * @return bool
     */
    public function canAdd(IdentityInterface $user, Currency $currency)
    {
        if ($user->permissionTo('create_currency'))
        {
            return true;
        }

        return false;
    }

    /**
     * Check if $user can edit Currency
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Currency $currency
     * @return Result
     */
    public function canEdit(IdentityInterface $user, Currency $currency)
    {
        if ($user->permissionTo('update_currency'))
        {
            return new Result(true);
        }

        return new Result(false, POLICY_MESSAGE_ACTION_DENIED);
    }

    /**
     * Check if $user can delete Currency
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Currency $currency
     * @return Result
     */
    public function canDelete(IdentityInterface $user, Currency $currency)
    {
        if ($user->permissionTo('delete_currency'))
        {
            return new Result(true);
        }

        return new Result(false, POLICY_MESSAGE_ACTION_DENIED);
    }

    /**
     * Check if $user can view Currency
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Currency $currency
     * @return bool
     */
    public function canView(IdentityInterface $user, Currency $currency)
    {
        return false;
    }
}
