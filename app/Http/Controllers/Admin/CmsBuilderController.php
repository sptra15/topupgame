<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateCmsBuilderRequest;
use App\Services\CmsBuilderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CmsBuilderController extends Controller
{
    /**
     * Tampilkan CMS Builder.
     */
    public function index(CmsBuilderService $cmsBuilderService): View
    {
        return view('pages.admin.cms.index', [
            'cms' => $cmsBuilderService->homepageData(),
            'mediaFiles' => $cmsBuilderService->imageMedia(),
            'backgroundStyles' => $cmsBuilderService->backgroundStyles(),
            'title' => 'CMS Builder - Admin Panel',
        ]);
    }

    /**
     * Simpan perubahan CMS Builder.
     */
    public function update(
        UpdateCmsBuilderRequest $request,
        CmsBuilderService $cmsBuilderService
    ): RedirectResponse {
        $payload = $request->validated();

        $payload['homepage_hero_show_stats'] = $request->boolean('homepage_hero_show_stats');
        $payload['homepage_trust_show'] = $request->boolean('homepage_trust_show');
        $payload['homepage_steps_show'] = $request->boolean('homepage_steps_show');
        $payload['homepage_active_promos_show'] = $request->boolean('homepage_active_promos_show');
        $payload['homepage_latest_news_show'] = $request->boolean('homepage_latest_news_show');
        $payload['homepage_membership_cta_show'] = $request->boolean('homepage_membership_cta_show');
        $payload['homepage_membership_cta_show_plans'] = $request->boolean('homepage_membership_cta_show_plans');
        $payload['homepage_testimonials_show'] = $request->boolean('homepage_testimonials_show');
        $payload['homepage_promo_show'] = $request->boolean('homepage_promo_show');
        $payload['homepage_final_cta_show'] = $request->boolean('homepage_final_cta_show');
        $payload['homepage_featured_games_show'] = $request->boolean('homepage_featured_games_show');
        $payload['homepage_final_cta_secondary_guest_only'] = $request->boolean('homepage_final_cta_secondary_guest_only');

        $payload['footer_show_social_links'] = $request->boolean('footer_show_social_links');
        $payload['footer_show_tagline_badge'] = $request->boolean('footer_show_tagline_badge');
        $payload['footer_show_contact_cards'] = $request->boolean('footer_show_contact_cards');
        $payload['footer_show_contact_details'] = $request->boolean('footer_show_contact_details');

        $payload['footer_support_1_external'] = $request->boolean('footer_support_1_external');
        $payload['footer_support_2_external'] = $request->boolean('footer_support_2_external');
        $payload['footer_support_3_external'] = $request->boolean('footer_support_3_external');

        $cmsBuilderService->update($payload);

        return redirect()
            ->route('admin.cms.index')
            ->with('success', 'CMS Builder berhasil diperbarui.');
    }
}
