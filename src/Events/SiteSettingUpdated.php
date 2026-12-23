<?php

declare(strict_types=1);

namespace WeArePixel\Inlay\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;

final class SiteSettingUpdated implements ShouldDispatchAfterCommit
{
    use Dispatchable;

    public function __construct(
        public readonly string $group,
        public readonly string $field,
        public readonly mixed $value,
        public readonly int|string|null $userId = null,
    ) {}
}
