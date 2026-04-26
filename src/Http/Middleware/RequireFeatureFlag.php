<?php

declare(strict_types=1);

namespace NikhilAkhiyaniya\FeatureToggles\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use NikhilAkhiyaniya\FeatureToggles\EvaluationContext;
use NikhilAkhiyaniya\FeatureToggles\FeatureManager;
use Symfony\Component\HttpFoundation\Response;

class RequireFeatureFlag
{
    public function __construct(
        private readonly FeatureManager $features,
    ) {
    }

    public function handle(Request $request, Closure $next, string $flag): Response
    {
        $user = $request->user();
        $context = new EvaluationContext(
            userId: $user?->getAuthIdentifier(),
            roles: method_exists($user ?? new \stdClass(), 'getRoleNames') ? $user->getRoleNames()->all() : [],
            environment: (string) app()->environment(),
        );

        if (!$this->features->isEnabled($flag, $context)) {
            abort(404);
        }

        return $next($request);
    }
}
