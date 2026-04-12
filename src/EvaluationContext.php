<?php

declare(strict_types=1);

namespace NikhilAkhiyaniya\FeatureToggles;

final class EvaluationContext
{
    /**
     * @param list<string> $roles
     */
    public function __construct(
        public readonly string|int|null $userId = null,
        public readonly array $roles = [],
        public readonly string $environment = 'production',
    ) {
    }
}
