<?php

namespace App\Support;

use App\Models\BackgroundPage;
use App\Models\CompanyMilestone;
use App\Models\ShareholdingEntry;
use App\Models\ShareholdingPage;
use App\Models\SiteSetting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class SiteConfig
{
    public static function boot(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        $setting = SiteSetting::query()->where('slug', SiteSetting::DEFAULT_SLUG)->first();

        if ($setting === null) {
            return;
        }

        $overrides = array_filter([
            'legal_name' => $setting->legal_name,
            'tagline' => $setting->tagline,
            'vision' => $setting->vision,
            'mission' => $setting->mission,
            'intro' => $setting->intro,
            'summary' => $setting->summary,
            'about' => $setting->about,
            'buy_online_url' => $setting->buy_online_url,
        ], fn ($value) => filled($value));

        if ($overrides !== []) {
            config(['zaffico' => array_merge(config('zaffico'), $overrides)]);
        }

        if (filled($setting->contact)) {
            config(['zaffico.contact' => array_merge(config('zaffico.contact'), $setting->contact)]);
        }

        if (filled($setting->social)) {
            config(['zaffico.social' => array_merge(config('zaffico.social'), $setting->social)]);
        }

        $investor = config('zaffico.investor', []);

        if (filled($setting->investor_lead)) {
            $investor['lead'] = $setting->investor_lead;
        }

        if (filled($setting->luse_url)) {
            $investor['luse_url'] = $setting->luse_url;
        }

        if (filled($setting->investor_contact_email)) {
            $investor['investor_contact_email'] = $setting->investor_contact_email;
        }

        config(['zaffico.investor' => $investor]);
    }

    /**
     * @return array{lead: string, intro: list<string>, holdings: list<array<string, mixed>>}
     */
    public static function shareholdingStructure(): array
    {
        $fallback = config('zaffico.shareholding_structure');

        if (! Schema::hasTable('shareholding_pages')) {
            return self::shareholdingWithLogos($fallback);
        }

        $page = ShareholdingPage::query()->where('slug', ShareholdingPage::DEFAULT_SLUG)->first();
        $entries = ShareholdingEntry::query()->published()->ordered()->get();

        if ($entries->isEmpty()) {
            return self::shareholdingWithLogos($fallback);
        }

        $holdings = $entries->map(fn (ShareholdingEntry $entry) => $entry->toChartArray())->all();

        return [
            'lead' => $page?->lead ?? $fallback['lead'],
            'intro' => $page?->intro_paragraphs ?? $fallback['intro'],
            'holdings' => $holdings,
        ];
    }

    /**
     * @param  array{lead?: string, intro?: list<string>, holdings: list<array<string, mixed>>}  $structure
     * @return array{lead: string, intro: list<string>, holdings: list<array<string, mixed>>}
     */
    public static function shareholdingWithLogos(array $structure): array
    {
        $structure['holdings'] = collect($structure['holdings'] ?? [])
            ->map(fn (array $holding) => ShareholderLogo::enrichHolding($holding))
            ->all();

        return $structure;
    }

    /**
     * @return array{
     *     intro_eyebrow: string,
     *     intro_title: string,
     *     intro_body: string,
     *     facts: list<array{value: string, label: string}>,
     *     milestone_rows: list<array<string, mixed>>
     * }
     */
    public static function backgroundContent(): array
    {
        $fallbackFacts = [
            ['value' => '1982', 'label' => 'Year of incorporation'],
            ['value' => '50,000 ha', 'label' => 'Land acquired for new plantations'],
            ['value' => '140,000', 'label' => 'Treated poles a year, plant capacity'],
            ['value' => 'LuSE', 'label' => 'Listed on the Lusaka Securities Exchange in 2020'],
        ];

        $fallbackIntro = [
            'intro_eyebrow' => 'Who we are',
            'intro_title' => 'Zambia\'s largest forestry company',
            'intro_body' => 'ZAFFICO PLC is the country\'s largest forestry company. The Corporation was incorporated in September 1982 as a Limited Company under the then Companies Act Cap 388 of the Laws of Zambia.',
        ];

        if (! Schema::hasTable('background_pages')) {
            return $fallbackIntro + [
                'facts' => $fallbackFacts,
                'milestone_rows' => self::milestoneRows(collect()),
            ];
        }

        $page = BackgroundPage::query()->where('slug', BackgroundPage::DEFAULT_SLUG)->first();
        $milestones = CompanyMilestone::query()->published()->ordered()->get();

        return [
            'intro_eyebrow' => $page?->intro_eyebrow ?? $fallbackIntro['intro_eyebrow'],
            'intro_title' => $page?->intro_title ?? $fallbackIntro['intro_title'],
            'intro_body' => $page?->intro_body ?? $fallbackIntro['intro_body'],
            'facts' => $page?->facts ?? $fallbackFacts,
            'milestone_rows' => self::milestoneRows($milestones),
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function milestoneRows(Collection $published): array
    {
        if ($published->isNotEmpty()) {
            return $published->map(fn (CompanyMilestone $milestone) => [
                'year' => $milestone->year,
                'date' => $milestone->date_label,
                'title' => $milestone->title,
                'image' => $milestone->image,
                'alt' => $milestone->image_alt,
                'contain' => $milestone->image_contain,
                'body' => $milestone->body,
                'image_url' => $milestone->imageUrl(),
            ])->all();
        }

        /** @var list<array<string, mixed>> $defaults */
        $defaults = require database_path('seeders/data/company_milestones.php');

        return collect($defaults)->map(fn (array $milestone) => [
            'year' => $milestone['year'],
            'date' => $milestone['date_label'],
            'title' => $milestone['title'],
            'image' => $milestone['image'],
            'alt' => $milestone['image_alt'] ?? '',
            'contain' => $milestone['image_contain'] ?? false,
            'body' => $milestone['body'],
            'image_url' => str_contains($milestone['image'], '/')
                ? asset($milestone['image'])
                : asset('images/background/'.$milestone['image']),
        ])->all();
    }
}
