<?php

declare(strict_types=1);

namespace WeArePixel\Inlay\Support;

/**
 * Inlay's table names, from config('inlay.tables').
 */
enum Tables: string
{
    case Pages = 'pages';
    case PageSections = 'page_sections';
    case PageRevisions = 'page_revisions';
    case DeclarativeSections = 'declarative_sections';
    case SiteSettings = 'site_settings';

    public function name(): string
    {
        return (string) config("inlay.tables.{$this->value}", "inlay_{$this->value}");
    }
}
