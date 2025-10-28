<?php
/**
 * Copyright © MageWorx. All rights reserved.
 * See LICENSE.txt for license details.
 */
declare(strict_types = 1);

namespace MageWorx\DonationsKlarnaCompatibility\Model\Klarna\SharedComponents\OrderLines\Processing\Items\Donation;

use Klarna\KlarnaApi\Model\SharedComponents\OrderLines\Processing\Container\Parameter;

class Validator
{
    /**
     * Returns true if its fetchable
     *
     * @param Parameter $parameter
     * @return bool
     */
    public function isFetchable(Parameter $parameter): bool
    {
        $customData = $parameter->getCustomData();
        if (empty($customData['donation'])) {
            return false;
        }

        if (0 >= $customData['donation']['total_amount']) {
            return false;
        }

        return true;
    }
}
