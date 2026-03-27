@extends('user.layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8" x-data="financeCalculator({{ json_encode($term->rab_config) }}, {{ $term->max_total_budget ?? 0 }})">
    
    {{-- Header Ringkas --}}
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-6">
        <div>
            <a href="{{ route('user.fase2.finance.index', $term->tor_template_id) }}" class="text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-red-600 transition-colors flex items-center gap-2 mb-2">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
            <h1 class="text-2xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">
                Request <span class="text-red-600">Budget</span>
            </h1>
            <p class="text-[10px] font-bold text-slate-500 uppercase mt-1">{{ $term->title }}</p>
        </div>

        @if($term->max_total_budget)
        <div class="bg-slate-900 px-5 py-3 rounded-xl text-right">
            <p class="text-[8px] font-black uppercase text-slate-400 tracking-widest mb-1">Limit Anggaran</p>
            <p class="text-lg font-black text-white tracking-tighter">Rp {{ number_format($term->max_total_budget, 0, ',', '.') }}</p>
        </div>
        @endif
    </div>

    <form action="{{ route('user.fase2.finance.store', $term->id) }}" method="POST" class="space-y-4">
        @csrf

        {{-- List Item (Ganti Tabel ke Card List agar lebih hemat ruang) --}}
        <div class="space-y-3">
            <template x-for="(row, index) in rows" :key="index">
                <div class="group relative bg-white border border-slate-200 p-4 rounded-2xl hover:border-slate-900 transition-all shadow-sm">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
                        
                        {{-- Nama Item & Constraints --}}
                        <div class="md:col-span-5">
                            <template x-if="isCustom">
                                <input type="text" :name="`rab[${index}][item]`" x-model="row.item" placeholder="Nama item/kegiatan..." 
                                    class="w-full bg-slate-50 border-none rounded-lg text-xs font-black text-slate-900 focus:ring-2 focus:ring-red-500/20">
                            </template>
                            <template x-if="!isCustom">
                                <p class="text-xs font-black text-slate-900 uppercase truncate" x-text="row.item"></p>
                            </template>

                            <div class="flex gap-2 mt-2">
                                <template x-if="row.max_qty"><span class="text-[8px] font-black bg-red-50 text-red-500 px-1.5 py-0.5 rounded uppercase">Max Qty: <span x-text="row.max_qty"></span></span></template>
                                <template x-if="row.max_amount"><span class="text-[8px] font-black bg-slate-100 text-slate-500 px-1.5 py-0.5 rounded uppercase">Max Satuan: <span x-text="formatNumber(row.max_amount)"></span></span></template>
                            </div>
                            
                            <input type="text" :name="`rab[${index}][note]`" placeholder="Catatan singkat (opsional)..." 
                                class="w-full mt-2 bg-transparent border-none p-0 text-[10px] italic text-slate-400 focus:ring-0 placeholder:text-slate-200">
                        </div>

                        {{-- Qty --}}
                        <div class="md:col-span-2">
                            <label class="text-[8px] font-black text-slate-400 uppercase mb-1 block">Quantity</label>
                            <input type="number" :name="`rab[${index}][qty]`" x-model.number="row.qty" @input="calculateSubtotal(index)"
                                class="w-full bg-slate-50 border-none rounded-lg p-2 text-center font-black text-xs focus:ring-2 focus:ring-red-500/20" required min="1">
                        </div>

                        {{-- Harga Satuan --}}
                        <div class="md:col-span-3">
                            <label class="text-[8px] font-black text-slate-400 uppercase mb-1 block">Harga Satuan (Rp)</label>
                            <input type="number" :name="`rab[${index}][amount]`" x-model.number="row.amount" @input="calculateSubtotal(index)"
                                class="w-full bg-slate-50 border-none rounded-lg p-2 text-right font-black text-xs focus:ring-2 focus:ring-red-500/20" required min="0">
                        </div>

                        {{-- Subtotal & Delete --}}
                        <div class="md:col-span-2 text-right">
                            <label class="text-[8px] font-black text-slate-400 uppercase mb-1 block">Subtotal</label>
                            <div class="flex items-center justify-end gap-3">
                                <p class="text-xs font-black text-slate-900 italic tracking-tighter">Rp <span x-text="formatNumber(row.subtotal)">0</span></p>
                                <button x-show="isCustom" type="button" @click="removeRow(index)" class="text-slate-300 hover:text-red-500 transition-colors">
                                    <i class="fa-solid fa-circle-xmark text-sm"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        {{-- Action Bar --}}
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 py-6 border-t border-slate-100 mt-6">
            <template x-if="isCustom">
                <button type="button" @click="addRow" class="text-[9px] font-black uppercase tracking-widest bg-white border border-slate-900 px-4 py-2 rounded-lg hover:bg-slate-900 hover:text-white transition-all">
                    + Tambah Item
                </button>
            </template>
            <div x-show="!isCustom"></div>

            <div class="text-center md:text-right">
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Total Estimasi</p>
                <p class="text-3xl font-black italic tracking-tighter" :class="budgetOver || hasErrors ? 'text-red-600' : 'text-slate-900'">
                    Rp <span x-text="formatNumber(total)">0</span>
                </p>
            </div>
        </div>

        {{-- Validasi Floating / Bottom Alert --}}
        <div x-show="hasErrors || budgetOver" x-transition class="fixed bottom-6 left-1/2 -translate-x-1/2 w-full max-w-md px-4 z-50">
            <div class="bg-red-600 text-white p-4 rounded-2xl shadow-2xl flex items-center gap-4">
                <i class="fa-solid fa-triangle-exclamation animate-pulse"></i>
                <p class="text-[10px] font-black uppercase tracking-tight">
                    <span x-show="hasErrors">Limit item terlampaui!</span>
                    <span x-show="budgetOver && !hasErrors">Anggaran melebihi limit total!</span>
                </p>
            </div>
        </div>

        {{-- Submit Button --}}
        <div class="pt-4">
            <button type="submit" :disabled="hasErrors || budgetOver || (isCustom && rows.length === 0)"
                class="w-full py-4 bg-slate-900 text-white rounded-2xl font-black uppercase tracking-[0.2em] text-[10px] hover:bg-red-600 disabled:bg-slate-200 transition-all flex items-center justify-center gap-3 group">
                Kirim Pengajuan <i class="fa-solid fa-paper-plane text-[9px] group-hover:translate-x-1 transition-transform"></i>
            </button>
        </div>
    </form>
</div>

<script>
    function financeCalculator(config, maxBudget) {
        const isCustom = !config || config.length === 0;
        return {
            isCustom: isCustom,
            maxBudget: maxBudget,
            rows: isCustom ? [{ item: '', qty: 1, amount: 0, subtotal: 0 }] : config.map(c => ({
                item: c.item, max_qty: c.max_qty, max_amount: c.max_amount, qty: 0, amount: 0, subtotal: 0
            })),
            total: 0,
            hasErrors: false,
            budgetOver: false,
            addRow() { this.rows.push({ item: '', qty: 1, amount: 0, subtotal: 0 }); },
            removeRow(index) { this.rows.splice(index, 1); this.calculateTotal(); },
            calculateSubtotal(index) {
                const row = this.rows[index];
                row.subtotal = (row.qty || 0) * (row.amount || 0);
                this.calculateTotal();
                this.checkValidation();
            },
            calculateTotal() {
                this.total = this.rows.reduce((sum, row) => sum + (row.subtotal || 0), 0);
                this.budgetOver = this.maxBudget > 0 && this.total > this.maxBudget;
            },
            checkValidation() {
                this.hasErrors = this.rows.some(row => (row.max_qty && row.qty > row.max_qty) || (row.max_amount && row.amount > row.max_amount));
            },
            formatNumber(num) { return new Intl.NumberFormat('id-ID').format(num || 0); }
        }
    }
</script>
@endsection