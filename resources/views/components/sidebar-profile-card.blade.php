@props(['user', 'roleDetails', 'compact' => false])

@php
    $theme = $user->getRoleVisualTheme($roleDetails);
    $avatarSize = $compact ? 'w-10 h-10' : 'w-11 h-11';
    $dotSize = $compact ? 'w-3 h-3' : 'w-3.5 h-3.5';
    $isAccountActive = request()->routeIs('account.*');
@endphp

<a href="{{ route('account.edit') }}"
   title="Buka Pengaturan Biodata & Akun Pribadi"
   class="group block relative mx-3 my-3 rounded-2xl {{ $theme['card_bg'] }} border {{ $isAccountActive ? 'border-emerald-500 ring-2 ring-emerald-500/20' : $theme['card_border'] . ' hover:border-emerald-300 hover:shadow-sm' }} shadow-xs overflow-hidden shrink-0 transition">
    <div class="h-1 w-full bg-gradient-to-r {{ $theme['accent_gradient'] }}"></div>

    <div class="p-3.5">
        <div class="flex items-center gap-3">
            <div class="relative shrink-0">
                <div class="rounded-full p-0.5 bg-white ring-2 {{ $theme['ring'] }} shadow-2xs">
                    <img src="{{ $user->getAvatarUrl($roleDetails) }}"
                         alt="{{ $user->name }}"
                         class="{{ $avatarSize }} rounded-full object-cover block">
                </div>
                <span class="absolute -bottom-0.5 -right-0.5 {{ $dotSize }} rounded-full {{ $theme['dot'] }} ring-2 ring-white shadow-2xs"
                      title="{{ $roleDetails['title'] }}"></span>
            </div>

            <div class="min-w-0 flex-1">
                <div class="flex items-center justify-between gap-1.5">
                    <p class="text-[13px] font-extrabold text-slate-900 group-hover:text-emerald-900 leading-tight truncate" title="{{ $user->name }}">
                        {{ $user->name }}
                    </p>
                    <span class="w-5 h-5 rounded-full {{ $isAccountActive ? 'bg-emerald-100 text-emerald-800' : 'bg-white/90 text-slate-400 group-hover:text-emerald-700 border border-slate-200/80' }} flex items-center justify-center shrink-0 transition"
                          aria-hidden="true">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </span>
                </div>
                <p class="text-[11px] font-medium text-slate-500 truncate mt-0.5" title="{{ $user->nip_nim ?? $user->email }}">
                    {{ $user->nip_nim ?? $user->email }}
                </p>
            </div>
        </div>

        <div class="mt-3 pt-2.5 border-t border-slate-200/70 flex flex-col gap-1.5">
            <span class="inline-flex items-center gap-1.5 w-fit max-w-full px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wide border shadow-2xs {{ $roleDetails['badge_classes'] }}"
                  title="{{ $roleDetails['title'] }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $roleDetails['dot_class'] }} shrink-0"></span>
                <span class="truncate">{{ $roleDetails['short_badge'] }}</span>
            </span>

            @if(!empty($roleDetails['ukm_name']))
                <p class="text-[10px] font-semibold text-slate-600 truncate pl-1" title="{{ $roleDetails['ukm_name'] }}">
                    {{ $roleDetails['ukm_name'] }}
                </p>
            @elseif(!$compact)
                <p class="text-[10px] font-medium text-slate-500 truncate pl-1" title="{{ $roleDetails['title'] }}">
                    {{ $roleDetails['title'] }}
                </p>
            @endif
        </div>
    </div>
</a>

