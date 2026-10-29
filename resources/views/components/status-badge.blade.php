@props(['status'])

@php
    $config = match($status) {
        \App\Models\Ukm::STATUS_DRAFT => [
            'label' => 'Draft Mahasiswa',
            'bg' => 'bg-slate-100',
            'text' => 'text-slate-700',
            'border' => 'border-slate-300',
            'dot' => 'bg-slate-400',
        ],
        \App\Models\Ukm::STATUS_SUBMITTED_TO_LECTURER => [
            'label' => 'Menunggu Review Dosen',
            'bg' => 'bg-amber-50',
            'text' => 'text-amber-800',
            'border' => 'border-amber-300',
            'dot' => 'bg-amber-500 animate-pulse',
        ],
        \App\Models\Ukm::STATUS_REVISION_REQUIRED => [
            'label' => 'Perlu Revisi Mahasiswa',
            'bg' => 'bg-rose-50',
            'text' => 'text-rose-800',
            'border' => 'border-rose-300',
            'dot' => 'bg-rose-500',
        ],
        \App\Models\Ukm::STATUS_APPROVED_BY_LECTURER => [
            'label' => 'Menunggu Validasi Admin',
            'bg' => 'bg-emerald-50',
            'text' => 'text-emerald-800',
            'border' => 'border-emerald-300',
            'dot' => 'bg-emerald-600 animate-pulse',
        ],
        \App\Models\Ukm::STATUS_PUBLISHED => [
            'label' => 'Dipublikasikan (Publik)',
            'bg' => 'bg-emerald-100/80',
            'text' => 'text-emerald-900',
            'border' => 'border-emerald-400',
            'dot' => 'bg-emerald-600',
        ],
        \App\Models\Ukm::STATUS_INACTIVE => [
            'label' => 'Non-Aktif / Dibekukan',
            'bg' => 'bg-rose-50',
            'text' => 'text-rose-800',
            'border' => 'border-rose-300',
            'dot' => 'bg-rose-500',
        ],
        default => [
            'label' => ucfirst($status),
            'bg' => 'bg-slate-100',
            'text' => 'text-slate-700',
            'border' => 'border-slate-200',
            'dot' => 'bg-slate-400',
        ],
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border {$config['bg']} {$config['text']} {$config['border']}"]) }}>
    <span class="w-1.5 h-1.5 rounded-full {{ $config['dot'] }}"></span>
    <span>{{ $config['label'] }}</span>
</span>
