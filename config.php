<?php
declare(strict_types=1);

final class Cfg_Soulmask
{
    public const BUILD = 'fv94-dbe0ef';
    private const SCORES = ["core" => 3, "utils" => 4, "misc" => 6];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// u5n5-af6e
