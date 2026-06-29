<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCmsBuilderRequest extends FormRequest
{
    /**
     * Cek izin user.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('cms.manage') === true;
    }

    /**
     * Rules validasi CMS Builder.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'site_name' => [
                'required',
                'string',
                'max:120',
            ],
            'site_tagline' => [
                'nullable',
                'string',
                'max:180',
            ],
            'site_description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'support_email' => [
                'nullable',
                'email',
                'max:160',
            ],
            'support_whatsapp' => [
                'nullable',
                'string',
                'max:40',
            ],

            'brand_logo_text' => [
                'nullable',
                'string',
                'max:80',
            ],
            'brand_logo_url' => [
                'nullable',
                'string',
                'max:2048',
            ],
            'brand_favicon_url' => [
                'nullable',
                'string',
                'max:2048',
            ],
            'brand_primary_color' => [
                'required',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],
            'brand_secondary_color' => [
                'required',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],
            'brand_accent_color' => [
                'required',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],

            'homepage_hero_badge' => [
                'nullable',
                'string',
                'max:160',
            ],
            'homepage_hero_title' => [
                'required',
                'string',
                'max:160',
            ],
            'homepage_hero_highlight' => [
                'nullable',
                'string',
                'max:160',
            ],
            'homepage_hero_description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'homepage_hero_primary_button_text' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_hero_primary_button_url' => [
                'nullable',
                'string',
                'max:255',
            ],
            'homepage_hero_secondary_button_text' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_hero_secondary_button_url' => [
                'nullable',
                'string',
                'max:255',
            ],
            'homepage_hero_background_style' => [
                'required',
                Rule::in([
                    'violet-cyan',
                    'blue-purple',
                    'rose-orange',
                    'green-cyan',
                ]),
            ],
            'homepage_hero_image_url' => [
                'nullable',
                'string',
                'max:2048',
            ],
            'homepage_hero_show_stats' => [
                'nullable',
                'boolean',
            ],

            'homepage_stat_1_value' => [
                'nullable',
                'string',
                'max:40',
            ],
            'homepage_stat_1_label' => [
                'nullable',
                'string',
                'max:80',
            ],
            'homepage_stat_2_value' => [
                'nullable',
                'string',
                'max:40',
            ],
            'homepage_stat_2_label' => [
                'nullable',
                'string',
                'max:80',
            ],
            'homepage_stat_3_value' => [
                'nullable',
                'string',
                'max:40',
            ],
            'homepage_stat_3_label' => [
                'nullable',
                'string',
                'max:80',
            ],

            'homepage_trust_show' => [
                'nullable',
                'boolean',
            ],
            'homepage_trust_1_icon' => [
                'nullable',
                'string',
                'max:20',
            ],
            'homepage_trust_1_title' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_trust_1_description' => [
                'nullable',
                'string',
                'max:255',
            ],
            'homepage_trust_2_icon' => [
                'nullable',
                'string',
                'max:20',
            ],
            'homepage_trust_2_title' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_trust_2_description' => [
                'nullable',
                'string',
                'max:255',
            ],
            'homepage_trust_3_icon' => [
                'nullable',
                'string',
                'max:20',
            ],
            'homepage_trust_3_title' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_trust_3_description' => [
                'nullable',
                'string',
                'max:255',
            ],
            'homepage_trust_4_icon' => [
                'nullable',
                'string',
                'max:20',
            ],
            'homepage_trust_4_title' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_trust_4_description' => [
                'nullable',
                'string',
                'max:255',
            ],

            'homepage_steps_show' => [
                'nullable',
                'boolean',
            ],
            'homepage_steps_badge' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_steps_title' => [
                'nullable',
                'string',
                'max:160',
            ],
            'homepage_steps_highlight' => [
                'nullable',
                'string',
                'max:160',
            ],
            'homepage_steps_description' => [
                'nullable',
                'string',
                'max:500',
            ],
            'homepage_step_1_icon' => [
                'nullable',
                'string',
                'max:20',
            ],
            'homepage_step_1_title' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_step_1_description' => [
                'nullable',
                'string',
                'max:255',
            ],
            'homepage_step_2_icon' => [
                'nullable',
                'string',
                'max:20',
            ],
            'homepage_step_2_title' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_step_2_description' => [
                'nullable',
                'string',
                'max:255',
            ],
            'homepage_step_3_icon' => [
                'nullable',
                'string',
                'max:20',
            ],
            'homepage_step_3_title' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_step_3_description' => [
                'nullable',
                'string',
                'max:255',
            ],
            'homepage_step_4_icon' => [
                'nullable',
                'string',
                'max:20',
            ],
            'homepage_step_4_title' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_step_4_description' => [
                'nullable',
                'string',
                'max:255',
            ],

            'homepage_promo_show' => [
                'nullable',
                'boolean',
            ],
            'homepage_promo_badge' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_promo_title' => [
                'nullable',
                'string',
                'max:160',
            ],
            'homepage_promo_description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'homepage_promo_button_text' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_promo_button_url' => [
                'nullable',
                'string',
                'max:255',
            ],
            'homepage_promo_image_url' => [
                'nullable',
                'string',
                'max:2048',
            ],

            'seo_title' => [
                'nullable',
                'string',
                'max:180',
            ],
            'seo_description' => [
                'nullable',
                'string',
                'max:500',
            ],
            'seo_keywords' => [
                'nullable',
                'string',
                'max:500',
            ],
            'seo_robots' => [
                'required',
                Rule::in([
                    'index,follow',
                    'index,nofollow',
                    'noindex,follow',
                    'noindex,nofollow',
                ]),
            ],
            'seo_og_image_url' => [
                'nullable',
                'string',
                'max:2048',
            ],

            'homepage_final_cta_show' => [
                'nullable',
                'boolean',
            ],
            'homepage_final_cta_kicker' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_final_cta_title' => [
                'nullable',
                'string',
                'max:180',
            ],
            'homepage_final_cta_description' => [
                'nullable',
                'string',
                'max:500',
            ],
            'homepage_final_cta_primary_button_text' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_final_cta_primary_button_url' => [
                'nullable',
                'string',
                'max:255',
            ],
            'homepage_final_cta_secondary_button_text' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_final_cta_secondary_button_url' => [
                'nullable',
                'string',
                'max:255',
            ],
            'homepage_final_cta_secondary_guest_only' => [
                'nullable',
                'boolean',
            ],

            'footer_text' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'footer_copyright' => [
                'nullable',
                'string',
                'max:255',
            ],
            'footer_show_social_links' => [
                'nullable',
                'boolean',
            ],
            'footer_show_tagline_badge' => [
                'nullable',
                'boolean',
            ],
            'footer_show_contact_cards' => [
                'nullable',
                'boolean',
            ],
            'footer_show_contact_details' => [
                'nullable',
                'boolean',
            ],
            'social_instagram_url' => [
                'nullable',
                'string',
                'max:255',
            ],
            'social_tiktok_url' => [
                'nullable',
                'string',
                'max:255',
            ],
            'social_facebook_url' => [
                'nullable',
                'string',
                'max:255',
            ],
            'footer_menu_title' => [
                'nullable',
                'string',
                'max:80',
            ],
            'footer_support_title' => [
                'nullable',
                'string',
                'max:80',
            ],
            'footer_contact_title' => [
                'nullable',
                'string',
                'max:80',
            ],
            'footer_menu_1_label' => [
                'nullable',
                'string',
                'max:80',
            ],
            'footer_menu_1_url' => [
                'nullable',
                'string',
                'max:255',
            ],
            'footer_menu_2_label' => [
                'nullable',
                'string',
                'max:80',
            ],
            'footer_menu_2_url' => [
                'nullable',
                'string',
                'max:255',
            ],
            'footer_menu_3_label' => [
                'nullable',
                'string',
                'max:80',
            ],
            'footer_menu_3_url' => [
                'nullable',
                'string',
                'max:255',
            ],
            'footer_menu_4_label' => [
                'nullable',
                'string',
                'max:80',
            ],
            'footer_menu_4_url' => [
                'nullable',
                'string',
                'max:255',
            ],
            'footer_support_1_label' => [
                'nullable',
                'string',
                'max:80',
            ],
            'footer_support_1_url' => [
                'nullable',
                'string',
                'max:255',
            ],
            'footer_support_1_external' => [
                'nullable',
                'boolean',
            ],
            'footer_support_2_label' => [
                'nullable',
                'string',
                'max:80',
            ],
            'footer_support_2_url' => [
                'nullable',
                'string',
                'max:255',
            ],
            'footer_support_2_external' => [
                'nullable',
                'boolean',
            ],
            'footer_support_3_label' => [
                'nullable',
                'string',
                'max:80',
            ],
            'footer_support_3_url' => [
                'nullable',
                'string',
                'max:255',
            ],
            'footer_support_3_external' => [
                'nullable',
                'boolean',
            ],
            'footer_bottom_badge_1' => [
                'nullable',
                'string',
                'max:80',
            ],
            'footer_bottom_badge_2' => [
                'nullable',
                'string',
                'max:80',
            ],
            'footer_bottom_badge_3' => [
                'nullable',
                'string',
                'max:80',
            ],
            'homepage_featured_games_show' => [
                'nullable',
                'boolean',
            ],
            'homepage_featured_games_badge' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_featured_games_title' => [
                'nullable',
                'string',
                'max:160',
            ],
            'homepage_featured_games_highlight' => [
                'nullable',
                'string',
                'max:160',
            ],
            'homepage_featured_games_description' => [
                'nullable',
                'string',
                'max:500',
            ],
            'homepage_featured_games_limit' => [
                'required',
                'integer',
                'min:1',
                'max:12',
            ],
            'homepage_featured_games_button_text' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_featured_games_button_url' => [
                'nullable',
                'string',
                'max:255',
            ],

            'homepage_active_promos_show' => [
                'nullable',
                'boolean',
            ],
            'homepage_active_promos_badge' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_active_promos_title' => [
                'nullable',
                'string',
                'max:160',
            ],
            'homepage_active_promos_highlight' => [
                'nullable',
                'string',
                'max:160',
            ],
            'homepage_active_promos_description' => [
                'nullable',
                'string',
                'max:500',
            ],
            'homepage_active_promos_limit' => [
                'required',
                'integer',
                'min:1',
                'max:6',
            ],
            'homepage_active_promos_button_text' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_active_promos_button_url' => [
                'nullable',
                'string',
                'max:255',
            ],
            'homepage_latest_news_show' => [
                'nullable',
                'boolean',
            ],
            'homepage_latest_news_badge' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_latest_news_title' => [
                'nullable',
                'string',
                'max:160',
            ],
            'homepage_latest_news_highlight' => [
                'nullable',
                'string',
                'max:160',
            ],
            'homepage_latest_news_description' => [
                'nullable',
                'string',
                'max:500',
            ],
            'homepage_latest_news_limit' => [
                'required',
                'integer',
                'min:1',
                'max:6',
            ],
            'homepage_latest_news_button_text' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_latest_news_button_url' => [
                'nullable',
                'string',
                'max:255',
            ],
            'homepage_membership_cta_show' => [
                'nullable',
                'boolean',
            ],
            'homepage_membership_cta_badge' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_membership_cta_title' => [
                'nullable',
                'string',
                'max:180',
            ],
            'homepage_membership_cta_highlight' => [
                'nullable',
                'string',
                'max:160',
            ],
            'homepage_membership_cta_description' => [
                'nullable',
                'string',
                'max:700',
            ],
            'homepage_membership_cta_benefit_title' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_membership_cta_button_text' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_membership_cta_button_url' => [
                'nullable',
                'string',
                'max:255',
            ],
            'homepage_membership_cta_show_plans' => [
                'nullable',
                'boolean',
            ],
            'homepage_membership_cta_plan_limit' => [
                'required',
                'integer',
                'min:1',
                'max:6',
            ],
            'homepage_testimonials_show' => [
                'nullable',
                'boolean',
            ],
            'homepage_testimonials_badge' => [
                'nullable',
                'string',
                'max:120',
            ],
            'homepage_testimonials_title' => [
                'nullable',
                'string',
                'max:160',
            ],
            'homepage_testimonials_highlight' => [
                'nullable',
                'string',
                'max:160',
            ],
            'homepage_testimonials_description' => [
                'nullable',
                'string',
                'max:500',
            ],
            'homepage_testimonials_limit' => [
                'required',
                'integer',
                'min:1',
                'max:12',
            ],
        ];
    }

    /**
     * Pesan validasi custom.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'site_name.required' => 'Nama website wajib diisi.',
            'homepage_hero_title.required' => 'Judul hero wajib diisi.',
            'brand_primary_color.regex' => 'Primary color harus format HEX, contoh #7C3AED.',
            'brand_secondary_color.regex' => 'Secondary color harus format HEX, contoh #06B6D4.',
            'brand_accent_color.regex' => 'Accent color harus format HEX, contoh #F43F5E.',
        ];
    }
}
