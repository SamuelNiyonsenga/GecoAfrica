<?php

namespace App\Support;

use App\Http\Controllers\FounderController;
use App\Models\CmsPage;

/**
 * The founder page's content (defaults + published CMS edits), for reuse on other pages.
 * The About page uses it so the spotlight, equipment and partners are edited in one place:
 * Admin → Pages → Founder page (Jean Kizito).
 */
class FounderContent
{
    public static function fields(): array
    {
        $fields = app(FounderController::class)->index()->getData();

        $page = CmsPage::query()->where('page_key', 'founder')->first();
        if ($page) {
            $fields = array_replace($fields, $page->publishedFields('en'));
        }

        $fields['partners'] = CmsContentRepository::partners();

        return $fields;
    }
}
