<?php

namespace App\Services;

use App\Models\Campaign;
use Illuminate\Database\Eloquent\Builder;

final class PublicCampaignQuery
{
    public function completed(): Builder
    {
        return $this->visible()->where('status', 'completed')
            ->whereNotNull('completed_at')->where('completed_at', '<=', now())
            ->whereColumn('completed_at', '>=', 'published_at');
    }

    public function completedContent(string $locale, bool $detail = false): Builder
    {
        return $this->completionContent($locale, $detail)->whereIn('id', $this->completed()->select('id'));
    }

    public function completionContent(string $locale, bool $detail = false): Builder
    {
        $query = $this->content($locale)->where('status', 'completed')->addSelect(['completed_at', 'impact_published_at'])
            ->selectRaw($this->publishedImpactCondition().' AS has_public_impact', [now()->toDateTimeString()]);
        if ($detail) {
            $query->addSelect('story_'.$locale)->selectRaw('CASE WHEN '.$this->publishedImpactCondition().' THEN impact_update_'.$locale.' ELSE NULL END AS public_impact', [now()->toDateTimeString()]);
        }

        return $query;
    }

    public function impactContent(string $locale): Builder
    {
        return $this->completedContent($locale, true)->whereRaw($this->publishedImpactCondition(), [now()->toDateTimeString()]);
    }

    private function publishedImpactCondition(): string
    {
        return "(impact_published_at IS NOT NULL AND impact_published_at <= ?
            AND impact_published_at >= completed_at
            AND TRIM(COALESCE(impact_update_en, '')) <> '' AND TRIM(COALESCE(impact_update_ar, '')) <> '')";
    }

    public function acceptingDonations(): Builder
    {
        $query = DonationMoney::constrainEligible($this->visible());

        return config('donations.driver') === 'sandbox' ? $query : $query->whereRaw('1 = 0');
    }

    public function donationContent(string $locale): Builder
    {
        return $this->content($locale)->whereIn('id', $this->acceptingDonations()->select('id'));
    }

    public function visible(): Builder
    {
        return Campaign::query()->publiclyVisible()
            ->whereHas('category', fn ($query) => $query->select('id')->active())
            ->where(fn ($query) => $query->where('status', 'completed')->orWhereNull('expires_at')->orWhere('expires_at', '>', now()));
    }

    public function content(string $locale, bool $detail = false): Builder
    {
        abort_unless(in_array($locale, ['ar', 'en'], true), 404);
        app()->setLocale($locale);
        $fields = ['id', 'category_id', 'slug', 'status', 'title_'.$locale, 'summary_'.$locale, 'image_alt_'.$locale, 'target_amount', 'raised_amount', 'published_at', 'expires_at'];
        if ($detail) {
            $fields[] = 'story_'.$locale;
            $fields[] = 'impact_published_at';
            $fields[] = 'impact_update_'.$locale;
        }

        $query = $this->visible()->select(array_values(array_diff($fields, ['impact_update_'.$locale])))->with(['category' => fn ($query) => $query->select(['id', 'slug', 'name_'.$locale])->active()]);
        if ($detail) {
            $query->selectRaw('CASE WHEN impact_published_at IS NOT NULL THEN impact_update_'.$locale.' ELSE NULL END AS public_impact');
        }

        return $query;
    }
}
