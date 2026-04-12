<?php

declare(strict_types=1);

namespace NikhilAkhiyaniya\FeatureToggles\Contracts;

use NikhilAkhiyaniya\FeatureToggles\FlagRule;

interface FlagRepository
{
    public function find(string $flag): ?FlagRule;

    /** @return array<string, FlagRule> */
    public function all(): array;
}
