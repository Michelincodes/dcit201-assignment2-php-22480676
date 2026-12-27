<?php
declare(strict_types=1);

// Name: Michelle Mensah
// Student ID: 22480676
// Question 3: Polymorphism

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}