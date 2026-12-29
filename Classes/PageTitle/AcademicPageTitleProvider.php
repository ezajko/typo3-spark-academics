<?php

declare(strict_types=1);

namespace RootBa\Academics\PageTitle;

use TYPO3\CMS\Core\PageTitle\AbstractPageTitleProvider;

/**
 * Provides the academic record title as the page title on detail pages.
 */
class AcademicPageTitleProvider extends AbstractPageTitleProvider
{
    public function setTitle(string $title): void
    {
        $this->title = $title;
    }
}
