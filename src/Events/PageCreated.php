<?php

declare(strict_types=1);

namespace WeArePixel\Inlay\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use WeArePixel\Inlay\Models\Page;

final class PageCreated implements ShouldDispatchAfterCommit
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        public readonly Page $page,
        public readonly int|string|null $userId = null,
    ) {}
}
