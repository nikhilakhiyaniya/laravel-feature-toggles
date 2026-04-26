<?php

declare(strict_types=1);

namespace NikhilAkhiyaniya\FeatureToggles\Repositories;

use NikhilAkhiyaniya\FeatureToggles\Contracts\FlagRepository;
use NikhilAkhiyaniya\FeatureToggles\FlagRule;

final class ArrayFlagRepository implements FlagRepository
{
    /** @param array<string, FlagRule> $rules */
    public function __construct(
        private array $rules = [],
    ) {
    }

    public function set(string $flag, FlagRule $rule): void
    {
        $this->rules[$flag] = $rule;
    }

    public function find(string $flag): ?FlagRule
    {
        return $this->rules[$flag] ?? null;
    }

    public function all(): array
    {
        return $this->rules;
    }
}
