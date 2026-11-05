@extends('layouts.dashboard')

@section('title', 'Pusat Notifikasi')
@section('header_title', 'Notifikasi Sistem')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header Banner -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-300">
                    Pemberitahuan
                </span>
                <span class="text-xs text-slate-500 font-medium">
                    Belum Dibaca: <strong class="text-emerald-700">{{ auth()->user()->unreadNotificationsCount() }}</strong>
                </span>
            </div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Pusat Notifikasi</h2>
            <p class="text-xs text-slate-500 mt-1">
                Pemberitahuan otomatis terkait alur pengajuan UKM, dana bantuan, revisi, dan pendaftaran anggota baru.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <!-- Form Uji Coba Multi-Channel -->
            <form action="{{ route('notifications.test') }}" method="POST">
                @csrf
                <button type="submit"
                        class="px-3.5 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 font-bold text-xs transition flex items-center gap-1.5 shadow-xs"
                        title="Kirim notifikasi pengujian ke Email dan WhatsApp">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    <span>Uji Kirim Multi-Channel</span>
                </button>
            </form>

            @if(auth()->user()->unreadNotificationsCount() > 0)
                <form action="{{ route('notifications.read-all') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="px-4 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-xs transition flex items-center gap-2 shadow-2xs">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Tandai Semua Dibaca</span>
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Multi-Channel Delivery Status Banner -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center font-bold shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            </div>
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">In-App Dashboard</span>
                <span class="text-xs font-extrabold text-emerald-700">Aktif & Real-time</span>
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-200 flex items-center justify-center font-bold shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Email Mailable</span>
                <span class="text-xs font-extrabold text-indigo-900 truncate block max-w-[170px]" title="{{ auth()->user()->email }}">{{ auth()->user()->email }}</span>
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-700 border border-teal-200 flex items-center justify-center font-bold shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            </div>
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">WhatsApp Gateway</span>
                <span class="text-xs font-extrabold text-slate-900">{{ auth()->user()->phone ?: 'Belum diisi' }}</span>
            </div>
        </div>
    </div>

    <!-- Notification Cards List -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs divide-y divide-slate-100">
        @forelse($notifications as $notif)
            <div class="p-5 sm:p-6 transition flex items-start gap-4 {{ ! $notif->is_read ? 'bg-emerald-50/40' : 'hover:bg-slate-50' }}">
                <!-- Icon by Type -->
                <div class="w-11 h-11 rounded-2xl flex items-center justify-center shrink-0
                    {{ match($notif->type) {
                        'approval' => 'bg-emerald-100 text-emerald-700',
                        'revision' => 'bg-rose-100 text-rose-700',
                        'submission' => 'bg-amber-100 text-amber-700',
                        'funding' => 'bg-teal-100 text-teal-700',
                        'applicant' => 'bg-indigo-100 text-indigo-700',
                        default => 'bg-slate-100 text-slate-700',
                    } }}">
                    @if($notif->type === 'approval')
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @elseif($notif->type === 'revision')
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    @elseif($notif->type === 'funding')
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @elseif($notif->type === 'applicant')
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    @else
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    @endif
                </div>

                <!-- Content -->
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap mb-1">
                        <h4 class="font-bold text-slate-900 text-sm {{ ! $notif->is_read ? 'text-emerald-950 font-black' : '' }}">
                            {{ $notif->title }}
                        </h4>
                        @if(! $notif->is_read)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-600 text-white uppercase tracking-wider">
                                Baru
                            </span>
                        @endif
                    </div>

                    <p class="text-xs text-slate-600 leading-relaxed">
                        {{ $notif->message }}
                    </p>

                    <div class="mt-2.5 flex items-center gap-4 text-[11px] text-slate-400">
                        <span>{{ $notif->created_at->diffForHumans() }} ({{ $notif->created_at->translatedFormat('d M Y, H:i') }})</span>

                        @if($notif->url)
                            <form action="{{ route('notifications.read', $notif->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-emerald-700 hover:text-emerald-900 font-bold hover:underline inline-flex items-center gap-1">
                                    <span>Buka Rincian</span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <!-- Delete Action -->
                <form action="{{ route('notifications.destroy', $notif->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Hapus Notifikasi">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </form>
            </div>
        @empty
            <div class="text-center py-16 px-4">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 mx-auto flex items-center justify-center text-slate-400 mb-3">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </div>
                <h3 class="text-sm font-extrabold text-slate-800">Tidak Ada Notifikasi Baru</h3>
                <p class="text-xs text-slate-500 mt-1">Anda sudah melihat seluruh pemberitahuan dan pembaruan sistem.</p>
            </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
        <div>
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection
