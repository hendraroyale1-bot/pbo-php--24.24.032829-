<?php
declare(strict_types=1);

enum Semester: string
{
    case Ganjil = 'ganjil';
    case Genap = 'genap';
}

enum Predikat
{
    case Cumlaude;
    case SangatMemuaskan;
    case Memuaskan;

    public function label(): string
    {
        return match ($this) {
            self::Cumlaude => 'Cumlaude',
            self::SangatMemuaskan => 'Sangat Memuaskan',
            self::Memuaskan => 'Memuaskan',
        };
    }

    public static function dariIpk(float $ipk): self
    {
        if ($ipk >= 3.51) {
            return self::Cumlaude;
        } elseif ($ipk >= 3.01) {
            return self::SangatMemuaskan;
        }

        return self::Memuaskan;
    }
}
