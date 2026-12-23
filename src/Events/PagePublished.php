<?php

declare(strict_types=1);

namespace WeArePixel\Inlay\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use WeArePixel\Inlay\Models\Page;
use WeArePixel\Inlay\Models\PageRevision;

final class PagePublished implements ShouldDispatchAfterCommit
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        public readonly Page $page,
        public readonly PageRevision $revision,
        public readonly int|string|null $userId = null,
    ) {}
}
