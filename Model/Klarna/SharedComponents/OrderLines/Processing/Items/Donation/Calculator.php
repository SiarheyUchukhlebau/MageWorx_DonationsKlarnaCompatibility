<?php
/**
 * Copyright © MageWorx. All rights reserved.
 * See LICENSE.txt for license details.
 */
declare(strict_types = 1);

namespace MageWorx\DonationsKlarnaCompatibility\Model\Klarna\SharedComponents\OrderLines\Processing\Items\Donation;

use Klarna\KlarnaApi\Model\SharedComponents\OrderLines\Processing\Container\DataHolder;

class Calculator
{
    /**
     * @var int
     */
    public int $unitPrice = 0;
    /**
     * @var int
     */
    public int $taxRate = 0;
    /**
     * @var int
     */
    public int $totalAmount = 0;
    /**
     * @var int
     */
    public int $taxAmount = 0;
    /**
     * @var string
     */
    public string $title = '';
    /**
     * @var string
     */
    public string $reference = '';

    /**
     * @codeCoverageIgnore
     */
    public function __construct(
        protected \Magento\Quote\Api\Data\CartInterface $cart
    ) {
        $this->reset();
    }

    /**
     * Calculating the values
     *
     * @param DataHolder $dataHolder
     */
    public function calculate(DataHolder $dataHolder): void
    {
        $this->reset();

        $quote   = $this->cart;
        $address = $quote->getIsVirtual() ? $quote->getBillingAddress() : $quote->getShippingAddress();
        if (!$address) {
            return;
        }

        $this->reset()
             ->setUnitPrice($this->toApiNumber((float)$address->getBaseMageworxDonationAmount()))
             ->setTotalAmount($this->toApiNumber((float)$address->getBaseMageworxDonationAmount()))
             ->setTaxAmount(0)
             ->setTaxRate(0)
             ->setTitle('donations')
             ->setReference('donations');
    }

    /**
     * Setting the unit price
     *
     * @param int $unitPrice
     * @return self
     */
    public function setUnitPrice(int $unitPrice): self
    {
        $this->unitPrice = $unitPrice;
        return $this;
    }

    /**
     * Getting back the unit price
     *
     * @return int
     */
    public function getUnitPrice(): int
    {
        return $this->unitPrice;
    }

    /**
     * Setting the tax rate
     *
     * @param int $taxRate
     * @return self
     */
    public function setTaxRate(int $taxRate): self
    {
        $this->taxRate = $taxRate;
        return $this;
    }

    /**
     * Getting back the tax rate
     *
     * @return int
     */
    public function getTaxRate(): int
    {
        return $this->taxRate;
    }

    /**
     * Setting the total amount
     *
     * @param int $totalAmount
     * @return self
     */
    public function setTotalAmount(int $totalAmount): self
    {
        $this->totalAmount = $totalAmount;
        return $this;
    }

    /**
     * Getting back the total amount
     *
     * @return int
     */
    public function getTotalAmount(): int
    {
        return $this->totalAmount;
    }

    /**
     * Setting the tax amount
     *
     * @param int $taxAmount
     * @return self
     */
    public function setTaxAmount(int $taxAmount): self
    {
        $this->taxAmount = $taxAmount;
        return $this;
    }

    /**
     * Getting back the tax amount
     *
     * @return int
     */
    public function getTaxAmount(): int
    {
        return $this->taxAmount;
    }

    /**
     * Setting the title
     *
     * @param string $title
     * @return self
     */
    public function setTitle(string $title): self
    {
        $this->title = $title;
        return $this;
    }

    /**
     * Getting back the title
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * Setting the reference
     *
     * @param string $reference
     * @return self
     */
    public function setReference(string $reference): self
    {
        $this->reference = $reference;
        return $this;
    }

    /**
     * Getting back the reference
     *
     * @return string
     */
    public function getReference(): string
    {
        return $this->reference;
    }

    /**
     * Resetting the values
     */
    public function reset(): self
    {
        $this->setUnitPrice(0)
             ->setTaxRate(0)
             ->setTotalAmount(0)
             ->setTaxAmount(0)
             ->setTitle('')
             ->setReference('');

        return $this;
    }

    /**
     * Converting a number to a number format which fits for the API
     *
     * @param float $float
     * @return int
     */
    public function toApiNumber(float $float): int
    {
        return (int)round($float * 100);
    }
}
