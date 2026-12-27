<?php
declare(strict_types=1);

// Name: Michelle Mensah
// Student ID: 22480676
// Question 4: Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}