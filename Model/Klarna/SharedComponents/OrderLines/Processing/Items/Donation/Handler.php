<?php
/**
 * Copyright © MageWorx. All rights reserved.
 * See LICENSE.txt for license details.
 */
declare(strict_types = 1);

namespace MageWorx\DonationsKlarnaCompatibility\Model\Klarna\SharedComponents\OrderLines\Processing\Items\Donation;

use Klarna\KlarnaApi\Model\SharedComponents\OrderLines\Api\OrderLineInterface;
use Klarna\KlarnaApi\Model\SharedComponents\OrderLines\Processing\Container\DataHolder;
use Klarna\KlarnaApi\Model\SharedComponents\OrderLines\Processing\Container\Parameter;
use Magento\Quote\Api\Data\CartInterface;
use Magento\Sales\Api\Data\OrderInterface;

class Handler implements OrderLineInterface
{
    /**
     * @var Validator
     */
    private Validator $validator;
    /**
     * @var Processor
     */
    private Processor $processor;

    /**
     * @param Validator $validator
     * @param Processor $processor
     * @codeCoverageIgnore
     */
    public function __construct(
        Validator $validator,
        Processor $processor
    ) {
        $this->validator = $validator;
        $this->processor = $processor;
    }

    /**
     * @inheritDoc
     */
    public function collectPrePurchase(Parameter $parameter, DataHolder $dataHolder, CartInterface $quote)
    {
        return $this->collect($parameter, $dataHolder);
    }

    /**
     * @inheritdoc
     */
    public function collectPostPurchase(Parameter $parameter, DataHolder $dataHolder, OrderInterface $order)
    {
        return $this->collect($parameter, $dataHolder);
    }

    /**
     * Collecting the values
     *
     * @param Parameter $parameter
     * @param DataHolder $dataHolder
     * @return $this
     */
    public function collect(Parameter $parameter, DataHolder $dataHolder)
    {
        $this->processor->process($dataHolder, $parameter);
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function fetch(Parameter $parameter)
    {
        if ($this->validator->isFetchable($parameter)) {
            $customData = $parameter->getCustomData();
            $donation   = $customData['donation'] ?? [];

            $item = [
                'type'             => 'surcharge',
                'reference'        => $donation['reference'],
                'name'             => $donation['title'],
                'quantity'         => 1,
                'unit_price'       => $donation['unit_price'],
                'tax_rate'         => $donation['tax_rate'],
                'total_amount'     => $donation['total_amount'],
                'total_tax_amount' => $donation['tax_amount']
            ];
            $parameter->addOrderLine($item);
        }

        return $this;
    }
}
