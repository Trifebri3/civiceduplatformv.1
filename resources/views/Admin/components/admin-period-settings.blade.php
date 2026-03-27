<div class="bg-white border-2 border-slate-900 shadow-[8px_8px_0px_0px_rgba(15,23,42,1)] p-6 mb-10">
    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
        <div class="w-10 h-10 bg-red-600 text-white flex items-center justify-center italic font-black shadow-[4px_4px_0px_0px_rgba(15,23,42,1)]">
            T
        </div>
        <div>
            <h3 class="text-sm font-black uppercase text-slate-900">Timeline & Access Control</h3>
            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Pengaturan Periode & Kuota Pengiriman</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="space-y-4">
            <div>
                <label class="block text-[10px] font-black uppercase text-slate-500 mb-2 italic">Waktu Mulai (Open At)</label>
                <input type="datetime-local" name="start_at" 
                       value="{{ $template->start_at ? $template->start_at->format('Y-m-d\TH:i') : '' }}"
                       class="w-full bg-slate-50 border-2 border-slate-100 p-3 text-xs font-bold focus:border-red-600 focus:ring-0 transition-all">
            </div>
            <div>
                <label class="block text-[10px] font-black uppercase text-slate-500 mb-2 italic">Deadline (Close At)</label>
                <input type="datetime-local" name="end_at" 
                       value="{{ $template->end_at ? $template->end_at->format('Y-m-d\TH:i') : '' }}"
                       class="w-full bg-slate-50 border-2 border-slate-100 p-3 text-xs font-bold focus:border-red-600 focus:ring-0 transition-all">
            </div>
        </div>

        <div class="space-y-4">
            <div x-data="{ limit: {{ $template->max_attempts ?? 1 }} }">
                <label class="block text-[10px] font-black uppercase text-slate-500 mb-2 italic">Maksimal Pengiriman (Attempts)</label>
                <div class="flex items-center gap-2">
                    <input type="number" name="max_attempts" x-model="limit"
                           class="w-20 bg-slate-50 border-2 border-slate-100 p-3 text-xs font-black text-center focus:border-red-600 focus:ring-0">
                    <div class="text-[9px] font-bold text-slate-400 uppercase leading-tight">
                        <span x-text="limit > 1 ? 'Peserta bisa kirim ulang/revisi' : 'Hanya 1x kirim (Final)'"></span>
                    </div>
                </div>
            </div>

            <div class="p-4 bg-slate-900 text-white space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-[9px] font-black uppercase tracking-widest">Izinkan Revisi</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="allow_revision" value="1" {{ $template->allow_revision ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-9 h-5 bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-red-600"></div>
                    </label>
                </div>
                <p class="text-[8px] text-slate-400 leading-relaxed uppercase font-bold">
                    Jika diaktifkan, tombol "Edit Kembali" akan muncul di dashboard peserta selama periode belum berakhir.
                </p>
            </div>
        </div>
    </div>
</div>