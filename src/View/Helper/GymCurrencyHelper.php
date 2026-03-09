<?php

namespace App\View\Helper;

use Cake\View\Helper;
use Cake\ORM\Locator\LocatorAwareTrait;


class GymCurrencyHelper extends Helper
{
    use LocatorAwareTrait;

    /**
     * Formats the given amount with the symbol and code of the specified currency.
     *
     * @param mixed $amount The amount to be formatted.
     * @param int|null $currency_id The ID of the currency to use. Defaults to null.
     * @return string The formatted amount with symbol and code.
     */
    public function symbolicFormat($amount, int $currency_id = null): string
    {
        $conditions = [];
        if ($currency_id)
        {
            $conditions = [
                'id' => $currency_id,
            ];
        }

        $currencies = $this->getTableLocator()->get('Currencies');
        $currency = $currencies->find()
            ->where($conditions)
            ->select(['code', 'symbol'])
            ->first();

        return sprintf(
            '%s %s %s',
            $currency->symbol,
            $amount,
            $currency->code
        );
    }
}
