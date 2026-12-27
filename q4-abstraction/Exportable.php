<?php
declare(strict_types=1);

// Name: Michelle Mensah
// Student ID: 22480676
// Question 4: Abstraction

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}