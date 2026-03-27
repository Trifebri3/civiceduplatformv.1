@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-12">
    
    {{-- Header & Navigation --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-6 border-b border-slate-100 pb-8">
        <div>
            <div class="flex items-center gap-2 mb-3">
                <span class="w-8 h-[2px] bg-red-900"></span>
                <p class="text-[9px] font-black text-red-900 uppercase tracking-[0.3em]">Protocol: Financial Audit</p>
            </div>
            <h1 class="text-4xl font-black text-slate-900 uppercase tracking-tighter leading-none">
                Review <span class="text-slate-300 italic underline decoration-slate-200 decoration-4 underline-offset-8">RAB</span>
            </h1>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-4">
                ID: SUB-{{ str_pad($submission->id, 5, '0', STR_PAD_LEFT) }} / Node: {{ $submission->user->name }}
            </p>
        </div>

        <a href="{{ route('admin.fase2.finance.index') }}" class="px-4 py-2 text-[9px] font-black uppercase tracking-widest text-slate-400 hover:text-red-900 transition-colors border border-slate-200">
            Back to Monitoring
        </a>
    </div>

    {{-- Essential Metrics --}}
    <div class="grid grid-cols-2 gap-8 mb-12">
        <div class="border-l-2 border-slate-900 pl-4 py-1">
            <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest italic mb-1">Total Requested</p>
            <p class="text-2xl font-black text-slate-900">Rp {{ number_format($submission->total_requested) }}</p>
        </div>
        <div class="border-l-2 border-red-900 pl-4 py-1">
            <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest italic mb-1">Submission Status</p>
            <p class="text-2xl font-black text-red-900 uppercase italic">{{ str_replace('_', ' ', $submission->status) }}</p>
        </div>
    </div>

    {{-- Compact RAB Table --}}
    <div class="mb-12 overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="text-left border-b-2 border-slate-900">
                    <th class="py-4 text-[9px] font-black uppercase tracking-widest text-slate-400 italic">Item Description</th>
                    <th class="py-4 text-[9px] font-black uppercase tracking-widest text-slate-400 italic text-center">Qty</th>
                    <th class="py-4 text-[9px] font-black uppercase tracking-widest text-slate-400 italic text-right">Unit Price</th>
                    <th class="py-4 text-[9px] font-black uppercase tracking-widest text-slate-400 italic text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($submission->rab_data as $item)
                <tr class="group hover:bg-slate-50 transition-colors">
                    <td class="py-5">
                        <p class="text-[11px] font-black uppercase tracking-tight text-slate-900 group-hover:text-red-900 transition-colors">{{ $item['item'] }}</p>
                        <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">{{ $item['note'] ?? 'No additional notes' }}</p>
                    </td>
                    <td class="py-5 text-center font-mono text-[11px] text-slate-900 font-black italic">{{ $item['qty'] }}</td>
                    <td class="py-5 text-right font-mono text-[10px] text-slate-500 uppercase tracking-tighter">Rp {{ number_format($item['amount']) }}</td>
                    <td class="py-5 text-right font-mono text-[11px] text-slate-900 font-black">Rp {{ number_format($item['subtotal']) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Admin Decision Form: Minimalist Architecture --}}
    <div class="pt-12 border-t-2 border-slate-900">
        <div class="flex items-center gap-3 mb-8">
            <h3 class="text-xs font-black uppercase tracking-[0.3em] text-slate-900">Decision Protocol</h3>
            <div class="flex-grow h-[1px] bg-slate-100"></div>
        </div>
        
        <form action="{{ route('admin.fase2.finance.update', $submission->id) }}" method="POST" class="space-y-8">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="space-y-2">
                    <label class="block text-[9px] font-black uppercase tracking-widest text-slate-400 italic">Final Verdict</label>
                    <select name="status" class="w-full border-b border-slate-200 py-3 font-black uppercase text-[11px] tracking-tight text-slate-900 focus:border-red-900 transition-colors bg-transparent outline-none appearance-none">
                        <option value="approved" {{ $submission->status == 'approved' ? 'selected' : '' }}>Setujui (Approved)</option>
                        <option value="revision_required" {{ $submission->status == 'revision_required' ? 'selected' : '' }}>Butuh Revisi</option>
                        <option value="rejected" {{ $submission->status == 'rejected' ? 'selected' : '' }}>Tolak (Rejected)</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="block text-[9px] font-black uppercase tracking-widest text-slate-400 italic">Authorized Amount (Rp)</label>
                    <input type="number" name="amount_approved" value="{{ $submission->amount_approved ?? $submission->total_requested }}" 
                           class="w-full border-b border-slate-200 py-3 font-black text-xs text-slate-900 focus:border-red-900 transition-colors bg-transparent outline-none">
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-[9px] font-black uppercase tracking-widest text-slate-400 italic">Audit Notes / Reason for Revision</label>
                <textarea name="admin_note" rows="2" placeholder="Input audit clarification..."
                          class="w-full border-b border-slate-200 py-3 text-xs font-bold text-slate-900 focus:border-red-900 transition-colors bg-transparent outline-none resize-none uppercase">{{ $submission->admin_note }}</textarea>
            </div>

            <div class="flex justify-end pt-6">
                <button type="submit" class="group flex items-center gap-4 bg-slate-900 text-white px-8 py-4 text-[10px] font-black uppercase tracking-[0.3em] hover:bg-red-900 transition-all">
                    Commit Decision
                    <i class="fa-solid fa-arrow-right-long text-[10px] group-hover:translate-x-1 transition-transform"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    body { background-color: #ffffff; }
    /* Menghilangkan tanda panah bawaan select untuk estetika minimalis */
    select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%230f172a'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0 center;
        background-size: 1em;
    }
</style>
@endsection