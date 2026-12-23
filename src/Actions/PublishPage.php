<?php

declare(strict_types=1);

namespace WeArePixel\Inlay\Actions;

use Illuminate\Support\Facades\DB;
use WeArePixel\Inlay\Enums\PageStatus;
use WeArePixel\Inlay\Events\PagePublished;
use WeArePixel\Inlay\Models\Page;
use WeArePixel\Inlay\Models\PageRevision;
use WeArePixel\Inlay\Models\PageSection;
use WeArePixel\Inlay\Pages\PageDefinitionValidator;
use WeArePixel\Inlay\Pages\PageDefinitionViolationException;
use WeArePixel\Inlay\Support\SectionRegistry;
use WeArePixel\Inlay\Support\SectionRenderer;

final class PublishPage
{
    public function __construct(
        private readonly SectionRegistry $registry,
        private readonly SectionRenderer $renderer,
        private readonly PageDefinitionValidator $validator,
    ) {}

    /**
     * The authoritative publish gate: this runs whether Publish was clicked
     * in the editor, called from a queued job, or invoked from a console
     * command someone builds later - a Page that doesn't satisfy its own
     * Page Definition is never published, full stop
     * (docs/laravel-inlay/v1/page-definitions#publishing-validation). The editor shows
     * these same violations before a click even reaches here purely as a
     * courtesy; this check is what actually enforces it.
     *
     * @throws PageDefinitionViolationException
     */
    public function execute(Page $page, int|string|null $createdBy = null, ?string $label = null): PageRevision
    {
        $violations = $this->validator->validate($page);

        if ($violations !== []) {
            throw new PageDefinitionViolationException($violations);
        }

        return DB::transaction(function () use ($page, $createdBy, $label) {
            $sections = $page->sections()
                ->orderBy('order')
                ->get()
                ->map(fn (PageSection $section) => [
                    // A published snapshot stores fully-resolved effective
                    // settings for every field, not the section's (possibly
                    // sparse) stored overrides - so a later change to the
                    // section's own constructor default never silently
                    // changes how this historical revision renders.
                    'id' => $section->id,
                    'handle' => $section->handle,
                    'order' => $section->order,
                    'settings' => $this->renderer->resolveEffectiveRawSettings(
                        $this->registry->definition($section->handle),
                        $section->settings ?? [],
                    ),
                ])
                ->all();

            // Page-level metadata (title, meta title/description) is
            // snapshotted alongside sections for exactly the same reason
            // sections themselves are: a public visit renders the latest
            // *revision*, not the live/draft Page row, so editing a title
            // or meta description in the admin can never change what's
            // already public without an explicit Publish - the same
            // guarantee Section settings already have. `path` and
            // `is_homepage` are deliberately NOT snapshotted - they're
            // routing/identity concerns PagesController must resolve
            // against current, live state to find this Page at all, not
            // "content" a past revision should remember having had.
            $revision = $page->revisions()->create([
                'snapshot' => [
                    'sections' => $sections,
                    'title' => $page->title,
                    'meta_title' => $page->meta_title,
                    'meta_description' => $page->meta_description,
                    // Recorded for historical/audit context only - restoring
                    // this revision later never switches the Page's own
                    // `definition` back to whatever this was (see
                    // RestorePageRevision), the same live/never-revisioned
                    // treatment `path` and `is_homepage` already get above.
                    'definition' => $page->definition,
                ],
                'created_by' => $createdBy,
                'label' => $label,
            ]);

            $page->update(['status' => PageStatus::Published]);

            PagePublished::dispatch($page, $revision, $createdBy);

            return $revision;
        });
    }
}
