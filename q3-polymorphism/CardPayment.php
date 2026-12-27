<?php
declare(strict_types=1);

// Name: Michelle Mensah
// Student ID: 22480676
// Question 3: Polymorphism

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
        if (preg_match('/^\d{12,19}$/', $cardNumber) !== 1) {
            throw new InvalidArgumentException("Invalid card number.");
        }
    }

    public function getName(): string
    {
        return "Card ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}