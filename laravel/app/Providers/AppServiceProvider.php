<?php

namespace App\Providers;

use App\Models\CmsPage;
use App\Models\CmsSiteSetting;
use App\Support\CmsContentRepository;
use App\Support\CmsPreview;
use App\Support\StructuredData;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(CmsPreview::class, fn () => new CmsPreview());
    }

    public function boot(): void
    {
        View::composer('layouts.admin', function ($view): void {
            try { $view->with('adminNewEnquiries', \App\Models\ContactMessage::query()->where('status', 'new')->count()); }
            catch (\Throwable) { $view->with('adminNewEnquiries', 0); }
        });
        View::composer('layouts.site', function ($view): void {
            try {
                $settings = CmsSiteSetting::query()->find(1)?->fields ?? [];
            } catch (\Throwable $exception) {
                $settings = [];
            }
            $view->with('cmsSiteSettings', $settings);
            $data = $view->getData();
            $pageKey = (string) ($data['cmsPageKey'] ?? 'home');
            $view->with('structuredData', StructuredData::forPage($data, $settings, $pageKey));
            $view->with('cmsPreview', app(CmsPreview::class));
            // Footer "Our services" column follows the services managed in the CMS.
            try {
                $footerServices = array_values(array_filter(array_map(
                    static fn (array $service): array => ['title' => (string) ($service['title'] ?? ''), 'slug' => (string) ($service['slug'] ?? '')],
                    CmsContentRepository::services()
                ), static fn (array $service): bool => $service['title'] !== ''));
            } catch (\Throwable $exception) {
                $footerServices = [];
            }
            $view->with('footerServices', $footerServices);
        });
        View::composer(['home', 'about', 'contact', 'services', 'projects', 'partners', 'gallery', 'blog', 'activities', 'founder'], function ($view): void {
            $viewName = $view->getName();
            $page = CmsPage::query()->where('page_key', $viewName)->with('translations')->first();
            $data = $view->getData();
            if ($page) $data = array_replace($data, $page->publishedFields('en'));
            unset($data['structuredData']);
            $data['cmsPageKey'] = $viewName;
            if ($viewName === 'home') {
                $data['services'] = CmsContentRepository::homepageServices();
                $data['featuredProjects'] = CmsContentRepository::featuredProjects();
                $data['projectReferenceCount'] = CmsContentRepository::referenceCount();
            } elseif ($viewName === 'founder') {
                $data['partners'] = CmsContentRepository::partners();
            } elseif ($viewName === 'about') {
                $data['founder'] = \App\Support\FounderContent::fields();
                $data['serviceScopes'] = CmsContentRepository::services();
                $data['coreTeam'] = array_values(array_filter(
                    CmsContentRepository::coreTeam(),
                    static fn (array $member): bool => ($member['slug'] ?? '') !== 'jean-kizito'
                ));
                $data['supportingTeam'] = CmsContentRepository::supportingTeam();
            }
            try {
                $data['cmsSiteSettings'] = CmsSiteSetting::query()->find(1)?->fields ?? [];
            } catch (\Throwable $exception) {
                $data['cmsSiteSettings'] = [];
            }
            $settings = $data['cmsSiteSettings'];
            $phones = is_array($settings['phone_numbers'] ?? null) ? array_values($settings['phone_numbers']) : [];
            $data['sitePrimaryPhone'] = $phones[0] ?? '+250 788 842 990';
            $data['siteSecondaryPhone'] = $phones[1] ?? '+250 788 572 346';
            $data['sitePublicEmail'] = $settings['public_email'] ?? 'info@gecoafrica.com';
            $data['siteAddress'] = $settings['address'] ?? 'Avenue des Poids Lourds, Source Oil Petrol Station building';
            $data['sitePoBox'] = $settings['po_box'] ?? '3711';
            $data['siteCity'] = $settings['city'] ?? 'Kigali';
            $data['siteCountry'] = $settings['country'] ?? 'Rwanda';
            $data['cmsPreview'] = app(CmsPreview::class);
            $view->with($data);
        });
    }
}