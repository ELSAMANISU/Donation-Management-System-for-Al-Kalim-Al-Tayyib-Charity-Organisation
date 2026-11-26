@php
    $unavailable = $locale === 'ar' ? 'غير متاح' : 'Unavailable';
    $currency = $locale === 'ar' ? 'ج.س' : 'SDG';
    $facts = [
        [$locale === 'ar' ? 'مرجع الحملة' : 'Campaign reference', $case->slug],
        [$locale === 'ar' ? 'الفئة' : 'Category', $case->category->{'name_'.$locale}],
        [$locale === 'ar' ? 'الحالة' : 'Status', $locale === 'ar' ? 'مكتملة' : 'Completed'],
        [$locale === 'ar' ? 'تاريخ النشر' : 'Published', $case->published_at?->format('Y-m-d') ?? $unavailable],
        [$locale === 'ar' ? 'تاريخ الاكتمال' : 'Completed on', $case->completed_at?->format('Y-m-d') ?? $unavailable],
        [$locale === 'ar' ? 'المبلغ المستهدف' : 'Target', $summary['target'] === null ? $unavailable : $summary['target'].' '.$currency],
        [$locale === 'ar' ? 'تم جمع' : 'Raised', $summary['raised'] === null ? $unavailable : $summary['raised'].' '.$currency],
        [$locale === 'ar' ? 'المتبقي' : 'Remaining', $summary['remaining'] === null ? $unavailable : $summary['remaining'].' '.$currency],
        [$locale === 'ar' ? 'عدد التبرعات الناجحة' : 'Successful donations', $summary['count']],
    ];
    if ($case->has_public_impact) {
        $facts[] = [$locale === 'ar' ? 'تاريخ نشر الأثر' : 'Impact published', $case->impact_published_at->format('Y-m-d')];
    }
@endphp
<table class="completion-facts"><caption>{{ $locale === 'ar' ? 'معلومات الحملة' : 'Campaign information' }}</caption><tbody>
@foreach($facts as [$label, $value])<tr><th scope="row">{{ $label }}</th><td><bdi>{{ $value }}</bdi></td></tr>@endforeach
</tbody></table>
@unless($summary['coherent'])<p class="report-note">{{ $locale === 'ar' ? 'الأرقام المالية غير متاحة حالياً.' : 'Financial figures are currently unavailable.' }}</p>@endunless
