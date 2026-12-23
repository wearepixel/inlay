<?php

declare(strict_types=1);

namespace WeArePixel\Inlay\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use WeArePixel\Inlay\Models\Page;

/**
 * $previous holds the old value of each attribute that changed, e.g.
 * ['path' => 'about-us'], so an app can redirect the old address.
 */
final class PageSettingsUpdated implements ShouldDispatchAfterCommit
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        public readonly Page $page,
        /** @var array<string, mixed> */
        public readonly array $previous,
        public readonly int|string|null $userId = null,
    ) {}
}
