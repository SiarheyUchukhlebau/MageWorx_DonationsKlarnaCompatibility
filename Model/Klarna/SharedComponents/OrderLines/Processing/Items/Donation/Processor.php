<?php
/**
 * Copyright © MageWorx. All rights reserved.
 * See LICENSE.txt for license details.
 */
declare(strict_types = 1);

namespace MageWorx\DonationsKlarnaCompatibility\Model\Klarna\SharedComponents\OrderLines\Processing\Items\Donation;

use Klarna\KlarnaApi\Model\SharedComponents\OrderLines\Processing\Container\DataHolder;
use Klarna\KlarnaApi\Model\SharedComponents\OrderLines\Processing\Container\Parameter;

class Processor
{
    /**
     * @var Calculator
     */
    private Calculator $calculator;

    /**
     * @param Calculator $calculator
     */
    public function __construct(Calculator $calculator)
    {
        $this->calculator = $calculator;
    }

    /**
     * Processing the data and putting the data into the Parameter instance
     *
     * @param DataHolder $dataHolder
     * @param Parameter $parameter
     */
    public function process(DataHolder $dataHolder, Parameter $parameter): void
    {
        $this->calculator->calculate($dataHolder);

        $customData = $parameter->getCustomData();

        $customData['donation'] = [
            'unit_price' => $this->calculator->getUnitPrice(),
            'total_amount' => $this->calculator->getTotalAmount(),
            'tax_rate' => $this->calculator->getTaxRate(),
            'tax_amount' => $this->calculator->getTaxAmount(),
            'reference' => $this->calculator->getReference(),
            'title' => $this->calculator->getTitle()
        ];

        $parameter->setCustomData($customData);
    }
}
