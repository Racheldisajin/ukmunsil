@props(['status'])

@php
    $config = match($status) {
        \App\Models\Ukm::STATUS_DRAFT => [
            'label' => 'Draft',
            'bg' => 'bg-slate-50',
            'text' => 'text-slate-600',
            'border' => 'border-slate-200',
            'dot' => 'bg-slate-400',
        ],
        \App\Models\Ukm::STATUS_SUBMITTED_TO_LECTURER => [
            'label' => 'Review Dosen',
            'bg' => 'bg-amber-50',
            'text' => 'text-amber-700',
            'border' => 'border-amber-200',
            'dot' => 'bg-amber-500 animate-pulse',
        ],
        \App\Models\Ukm::STATUS_REVISION_REQUIRED => [
            'label' => 'Perlu Revisi',
            'bg' => 'bg-rose-50',
            'text' => 'text-rose-700',
            'border' => 'border-rose-200',
            'dot' => 'bg-rose-500',
        ],
        \App\Models\Ukm::STATUS_APPROVED_BY_LECTURER => [
            'label' => 'Menunggu Admin',
            'bg' => 'bg-sky-50',
            'text' => 'text-sky-700',
            'border' => 'border-sky-200',
            'dot' => 'bg-sky-500 animate-pulse',
        ],
        \App\Models\Ukm::STATUS_PUBLISHED => [
            'label' => 'Dipublikasikan',
            'bg' => 'bg-emerald-50',
            'text' => 'text-emerald-700',
            'border' => 'border-emerald-200',
            'dot' => 'bg-emerald-500',
        ],
        \App\Models\Ukm::STATUS_INACTIVE => [
            'label' => 'Nonaktif',
            'bg' => 'bg-slate-100',
            'text' => 'text-slate-600',
            'border' => 'border-slate-200',
            'dot' => 'bg-slate-400',
        ],
        default => [
            'label' => ucfirst($status),
            'bg' => 'bg-slate-50',
            'text' => 'text-slate-600',
            'border' => 'border-slate-200',
            'dot' => 'bg-slate-400',
        ],
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold border whitespace-nowrap {$config['bg']} {$config['text']} {$config['border']}"]) }}>
    <span class="w-1.5 h-1.5 rounded-full {{ $config['dot'] }} shrink-0"></span>
    <span>{{ $config['label'] }}</span>
</span>
