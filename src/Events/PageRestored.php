<?php

declare(strict_types=1);

namespace WeArePixel\Inlay\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use WeArePixel\Inlay\Models\Page;
use WeArePixel\Inlay\Models\PageRevision;

/**
 * $published is null when the restored content breaks the page's current rules,
 * so it went into the draft and the live page did not change.
 */
final class PageRestored implements ShouldDispatchAfterCommit
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        public readonly Page $page,
        public readonly PageRevision $restored,
        public readonly ?PageRevision $published,
        public readonly int|string|null $userId = null,
    ) {}
}
