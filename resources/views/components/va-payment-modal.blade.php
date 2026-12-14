@props(['canSettle' => false])

<div id="va-payment-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-950/65 backdrop-blur-xs p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-xl my-auto overflow-hidden">
        <!-- Header -->
        <div class="p-5 sm:p-6 bg-gradient-to-r from-emerald-900 to-teal-900 text-white flex items-start justify-between gap-4">
            <div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-amber-400/20 text-amber-200 border border-amber-300/30">
                    Pembayaran Resmi Rektorat
                </span>
                <h3 class="text-lg font-black mt-1.5" id="va-modal-ukm">Virtual Account &amp; QRIS</h3>
                <p class="text-xs text-emerald-100 mt-0.5" id="va-modal-purpose"></p>
            </div>
            <button type="button" onclick="closeVaPaymentModal()"
                    class="p-2 -mr-2 -mt-1 rounded-xl text-emerald-100 hover:bg-white/10 transition text-lg font-bold leading-none">
                &times;
            </button>
        </div>

        <div class="p-5 sm:p-6 space-y-5 max-h-[78vh] overflow-y-auto">
            <!-- Summary Box -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50 rounded-2xl p-4 border border-slate-200">
                <div>
                    <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Nomor Virtual Account</span>
                    <div class="flex items-center gap-2 mt-1">
                        <span id="va-modal-number" class="font-mono font-black text-base text-emerald-950"></span>
                        <button type="button" onclick="copyVaNumberFromModal(this)"
                                class="px-2 py-0.5 rounded-lg bg-white border border-slate-300 text-[10px] font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-900">
                            Salin
                        </button>
                    </div>
                    <span id="va-modal-bank" class="text-[11px] font-semibold text-slate-600 block mt-0.5"></span>
                </div>
                <div class="sm:text-right">
                    <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider">Nominal Tagihan</span>
                    <span id="va-modal-amount" class="text-xl font-black text-emerald-900 block mt-0.5 font-mono"></span>
                    <span id="va-modal-status-badge" class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-extrabold mt-1"></span>
                </div>
            </div>

            <!-- Payment Channels Tabs -->
            <div>
                <div class="grid grid-cols-3 gap-2 p-1 rounded-2xl bg-slate-100 border border-slate-200 text-[11px] font-bold">
                    <button type="button" id="va-tab-btn-qris" onclick="switchVaChannel('qris')"
                            class="py-2 px-2 rounded-xl bg-white text-emerald-950 shadow-xs transition">
                        QRIS (All App)
                    </button>
                    <button type="button" id="va-tab-btn-transfer" onclick="switchVaChannel('transfer')"
                            class="py-2 px-2 rounded-xl text-slate-600 hover:text-slate-900 transition">
                        Transfer VA Bank
                    </button>
                    <button type="button" id="va-tab-btn-ewallet" onclick="switchVaChannel('ewallet')"
                            class="py-2 px-2 rounded-xl text-slate-600 hover:text-slate-900 transition">
                        E-Wallet &amp; ATM
                    </button>
                </div>

                <!-- Channel 1: QRIS -->
                <div id="va-panel-qris" class="mt-4 rounded-2xl border border-emerald-200 bg-emerald-50/40 p-5 text-center space-y-3">
                    <div class="flex items-center justify-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-md bg-rose-600 text-white text-[10px] font-black tracking-wider">QRIS</span>
                        <span class="text-xs font-extrabold text-slate-800">QR Code Standar Pembayaran Nasional</span>
                    </div>
                    <p class="text-[11px] text-slate-600">Scan menggunakan m-Banking (BSI, Mandiri, BNI, BRI, BCA) atau GoPay, OVO, DANA, ShopeePay, LinkAja.</p>

                    <div id="va-modal-qris-svg" class="inline-flex p-3 bg-white rounded-2xl border border-slate-200 shadow-xs"></div>

                    <div class="text-[11px] text-slate-700">
                        <p class="font-extrabold text-slate-900" id="va-modal-account-name"></p>
                        <p class="font-mono text-[10px] text-slate-500 truncate max-w-md mx-auto mt-0.5" id="va-modal-qris-string"></p>
                    </div>

                    <div class="flex flex-wrap items-center justify-center gap-2 pt-1">
                        <a id="va-modal-qris-download" href="#" download
                           class="px-3.5 py-2 rounded-xl bg-emerald-900 hover:bg-emerald-800 text-white text-xs font-bold transition">
                            Unduh QRIS (.svg)
                        </a>
                        <button type="button" onclick="copyQrisStringFromModal(this)"
                                class="px-3.5 py-2 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
                            Salin Kode QRIS
                        </button>
                    </div>
                </div>

                <!-- Channel 2: Transfer VA Bank -->
                <div id="va-panel-transfer" class="hidden mt-4 rounded-2xl border border-slate-200 bg-white p-5 space-y-3 text-xs text-slate-700">
                    <h4 class="font-extrabold text-slate-900">Cara Bayar via Transfer Virtual Account (<span id="va-modal-bank-guide"></span>)</h4>
                    <ol class="list-decimal pl-5 space-y-1.5 leading-relaxed">
                        <li>Buka aplikasi Mobile Banking atau Internet Banking Anda.</li>
                        <li>Pilih menu <strong>Transfer &rarr; Virtual Account Billing</strong> (atau Multi Payment Kampus).</li>
                        <li>Masukkan nomor Virtual Account: <strong class="font-mono text-emerald-900" id="va-modal-number-guide"></strong>.</li>
                        <li>Pastikan nama tujuan tampil sebagai <strong id="va-modal-account-guide"></strong> dan nominal sesuai tagihan.</li>
                        <li>Konfirmasi PIN/biometrik transaksi. Pembayaran otomatis tersinkronisasi ke IGU &amp; Bendahara Khusus.</li>
                    </ol>
                </div>

                <!-- Channel 3: E-Wallet & ATM -->
                <div id="va-panel-ewallet" class="hidden mt-4 rounded-2xl border border-slate-200 bg-white p-5 space-y-3 text-xs text-slate-700">
                    <h4 class="font-extrabold text-slate-900">Pembayaran via E-Wallet, ATM &amp; Loket Bank</h4>
                    <ul class="list-disc pl-5 space-y-1.5 leading-relaxed">
                        <li><strong>GoPay / OVO / DANA / ShopeePay / LinkAja:</strong> Pilih menu <strong>Scan / Bayar QR</strong> lalu arahkan kamera ke QRIS pada tab pertama (atau unggah file QRIS yang telah diunduh).</li>
                        <li><strong>ATM Bersama / Prima / Link:</strong> Pilih Transaksi Lainnya &rarr; Pembayaran/Transfer &rarr; Virtual Account &rarr; masukkan nomor VA tujuan.</li>
                        <li><strong>Teller Bank / Kampus:</strong> Tunjukkan Nomor Virtual Account dan keterangan keperluan ke kasir.</li>
                    </ul>
                </div>
            </div>

            @if($canSettle)
                <div id="va-modal-settle-wrap" class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3">
                    <span class="text-[11px] text-slate-500">Pembina dapat mengonfirmasi pelunasan manual jika dana sudah masuk ke Rektorat.</span>
                    <button type="button" onclick="triggerSettleFromVaModal()"
                            class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-extrabold shrink-0">
                        Konfirmasi Lunas
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    window.__activeVaData = null;

    function openVaPaymentModal(vaData) {
        window.__activeVaData = vaData;
        document.getElementById('va-modal-ukm').textContent = (vaData.ukm_name || 'UKM') + ' — Virtual Account & QRIS';
        document.getElementById('va-modal-purpose').textContent = vaData.purpose || '';
        document.getElementById('va-modal-number').textContent = vaData.va_number || '';
        document.getElementById('va-modal-number-guide').textContent = vaData.va_number || '';
        document.getElementById('va-modal-bank').textContent = vaData.bank_name || '';
        document.getElementById('va-modal-bank-guide').textContent = vaData.bank_name || '';
        document.getElementById('va-modal-account-name').textContent = 'Rekening Tujuan: ' + (vaData.account_name || 'Rektorat');
        document.getElementById('va-modal-account-guide').textContent = vaData.account_name || 'Rektorat';
        document.getElementById('va-modal-amount').textContent = 'Rp ' + Number(vaData.target_amount || 0).toLocaleString('id-ID');
        document.getElementById('va-modal-qris-svg').innerHTML = vaData.qris_svg || '';
        document.getElementById('va-modal-qris-string').textContent = vaData.qris_payload || '';
        document.getElementById('va-modal-qris-download').href = vaData.qris_download_url || '#';

        const badge = document.getElementById('va-modal-status-badge');
        if (vaData.status === 'paid') {
            badge.textContent = 'Lunas & Tersinkron';
            badge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-extrabold mt-1 bg-emerald-100 text-emerald-900 border border-emerald-200';
        } else {
            badge.textContent = 'Menunggu Pembayaran';
            badge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-extrabold mt-1 bg-amber-100 text-amber-900 border border-amber-200';
        }

        const settleWrap = document.getElementById('va-modal-settle-wrap');
        if (settleWrap) {
            settleWrap.classList.toggle('hidden', vaData.status === 'paid');
        }

        switchVaChannel('qris');
        document.getElementById('va-payment-modal').classList.remove('hidden');
    }

    function closeVaPaymentModal() {
        document.getElementById('va-payment-modal').classList.add('hidden');
    }

    function switchVaChannel(channel) {
        ['qris', 'transfer', 'ewallet'].forEach(c => {
            document.getElementById('va-panel-' + c).classList.toggle('hidden', c !== channel);
            const btn = document.getElementById('va-tab-btn-' + c);
            if (c === channel) {
                btn.className = 'py-2 px-2 rounded-xl bg-white text-emerald-950 shadow-xs transition';
            } else {
                btn.className = 'py-2 px-2 rounded-xl text-slate-600 hover:text-slate-900 transition';
            }
        });
    }

    function copyVaNumberFromModal(btn) {
        if (!window.__activeVaData) return;
        navigator.clipboard?.writeText(window.__activeVaData.va_number || '');
        btn.textContent = 'Tersalin';
        setTimeout(() => btn.textContent = 'Salin', 1500);
    }

    function copyQrisStringFromModal(btn) {
        if (!window.__activeVaData) return;
        navigator.clipboard?.writeText(window.__activeVaData.qris_payload || '');
        btn.textContent = 'Kode QRIS Tersalin';
        setTimeout(() => btn.textContent = 'Salin Kode QRIS', 1500);
    }

    function triggerSettleFromVaModal() {
        if (!window.__activeVaData || typeof window.__openPembinaSettleModal !== 'function') return;
        closeVaPaymentModal();
        window.__openPembinaSettleModal(window.__activeVaData);
    }
</script>
