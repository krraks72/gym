<?php

namespace App\View\Helper;

use Cake\View\Helper;
use Cake\ORM\Locator\LocatorAwareTrait;


class GymServicesHelper extends Helper
{
    use LocatorAwareTrait;

    public function status(string $service)
    {
        $service = $this->getTableLocator()->get('ServicesStatus')
            ->find()
            ->where([
                'name' => $service
            ])
            ->first();

        return $service->status;
    }
}
