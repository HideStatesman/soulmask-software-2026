<?php
declare(strict_types=1);

final class Cfg_Soulmask
{
    public const BUILD = 'fv94-dbe0ef';
    private const SCORES = ["core" => 5, "utils" => 7, "misc" => 6];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// h6sw-93b2
