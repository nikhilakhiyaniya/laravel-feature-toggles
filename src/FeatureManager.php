<?php

declare(strict_types=1);

namespace NikhilAkhiyaniya\FeatureToggles;

use NikhilAkhiyaniya\FeatureToggles\Contracts\FlagRepository;

final class FeatureManager
{
    public function __construct(
        private readonly FlagRepository $repository,
    ) {
    }

    public function isEnabled(string $flag, ?EvaluationContext $context = null): bool
    {
        $rule = $this->repository->find($flag);
        if ($rule === null || !$rule->enabled) {
            return false;
        }

        $ctx = $context ?? new EvaluationContext();

        if ($rule->environments !== [] && !in_array($ctx->environment, $rule->environments, true)) {
            return false;
        }

        if ($ctx->userId !== null && in_array($ctx->userId, $rule->allowUsers, true)) {
            return true;
        }

        if ($rule->allowRoles !== [] && array_intersect($ctx->roles, $rule->allowRoles) !== []) {
            return true;
        }

        if ($rule->allowUsers !== [] || $rule->allowRoles !== []) {
            if ($rule->percentage === 0) {
                return false;
            }
        }

        if ($rule->percentage >= 100) {
            return true;
        }

        if ($rule->percentage <= 0 || $ctx->userId === null) {
            return false;
        }

        $bucket = abs(crc32($flag . ':' . (string) $ctx->userId)) % 100;
        return $bucket < $rule->percentage;
    }

    /** @return list<string> */
    public function enabledFlags(?EvaluationContext $context = null): array
    {
        $active = [];
        foreach (array_keys($this->repository->all()) as $flag) {
            if ($this->isEnabled($flag, $context)) {
                $active[] = $flag;
            }
        }
        return $active;
    }
}
