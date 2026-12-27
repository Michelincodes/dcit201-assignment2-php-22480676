<?php
declare(strict_types=1);

// Name: Michelle Mensah
// Student ID: 22480676
// Question 2: Inheritance

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $expiryDate);

        if ($date === false || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException(
                "Expiry date must be in Y-m-d format."
            );
        }

        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        $currentDate = DateTimeImmutable::createFromFormat('!Y-m-d', $today);

        if (
            $currentDate === false ||
            $currentDate->format('Y-m-d') !== $today
        ) {
            throw new InvalidArgumentException(
                "Today's date must be in Y-m-d format."
            );
        }

        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Expiry Date: " . $this->expiryDate;
    }
}