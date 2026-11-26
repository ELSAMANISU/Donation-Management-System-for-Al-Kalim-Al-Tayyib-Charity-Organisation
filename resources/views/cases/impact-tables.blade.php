@php
    $ar = $locale === 'ar';
    $unavailable = $ar ? 'غير متاح' : 'Unavailable';
    $currency = $ar ? 'ج.س' : 'SDG';
    $tables = [
        [$ar ? 'معلومات الحملة' : 'Campaign information', [
            [$ar ? 'مرجع الحملة' : 'Campaign reference', $case->slug],
            [$ar ? 'الفئة' : 'Category', $case->category->{'name_'.$locale}],
            [$ar ? 'الحالة' : 'Status', $ar ? 'مكتملة' : 'Completed'],
            [$ar ? 'الجهة المنفذة' : 'Implementing organization', config('app.public_brand.'.$locale)],
        ]],
        [$ar ? 'الجدول الزمني والتبرعات' : 'Timeline and donations', [
            [$ar ? 'تاريخ نشر الحملة' : 'Campaign published', $case->published_at?->format('Y-m-d') ?? $unavailable],
            [$ar ? 'تاريخ الاكتمال' : 'Completed on', $case->completed_at?->format('Y-m-d') ?? $unavailable],
            [$ar ? 'عدد التبرعات الناجحة' : 'Successful donations', $summary['count']],
            [$ar ? 'تاريخ نشر الأثر' : 'Impact published', $case->impact_published_at->format('Y-m-d')],
        ]],
        [$ar ? 'الملخص المالي' : 'Financial summary', [
            [$ar ? 'المبلغ المستهدف' : 'Target', $summary['target'] === null ? $unavailable : $summary['target'].' '.$currency],
            [$ar ? 'تم جمع' : 'Raised', $summary['raised'] === null ? $unavailable : $summary['raised'].' '.$currency],
            [$ar ? 'المتبقي' : 'Remaining', $summary['remaining'] === null ? $unavailable : $summary['remaining'].' '.$currency],
        ]],
    ];
@endphp
<div class="formal-tables">
@foreach($tables as [$caption, $columns])
<table class="report-table"><caption>{{ $caption }}</caption>
<thead><tr>@foreach($columns as [$label, $value])<th scope="col">{{ $label }}</th>@endforeach</tr></thead>
<tbody><tr>@foreach($columns as [$label, $value])<td><bdi>{{ $value }}</bdi></td>@endforeach</tr></tbody>
</table>
@endforeach
</div>
@unless($summary['coherent'])<p class="report-note">{{ $ar ? 'الأرقام المالية غير متاحة حالياً.' : 'Financial figures are currently unavailable.' }}</p>@endunless
