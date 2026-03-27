@extends('user.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    {{-- Header & Navigation --}}
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <a href="{{ route('user.fase2.finance.index', $submission->term->tor_template_id) }}" 
               class="text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-red-600 transition-colors flex items-center gap-2 mb-2">
                <i class="fa-solid fa-arrow-left"></i> Dashboard
            </a>
            <h1 class="text-2xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">
                Finance <span class="text-blue-600">Review</span>
            </h1>
            <p class="text-[10px] font-bold text-slate-500 uppercase mt-1">{{ $submission->term->title }}</p>
        </div>
        
        {{-- Badge Status --}}
        <div class="px-4 py-2 rounded-xl border-2 font-black text-[10px] uppercase tracking-tighter
            {{ $submission->status == 'approved' ? 'border-green-500 text-green-600 bg-green-50' : '' }}
            {{ $submission->status == 'revision_required' ? 'border-orange-500 text-orange-600 bg-orange-50 animate-pulse' : '' }}
            {{ $submission->status == 'pending' ? 'border-slate-200 text-slate-400 bg-slate-50' : '' }}">
            Status: {{ str_replace('_', ' ', $submission->status) }}
        </div>
    </div>

    {{-- Alert Section (Hanya jika perlu tindakan) --}}
    @if($submission->status == 'revision_required')
        <div class="mb-6 p-5 bg-slate-900 rounded-2xl shadow-xl border-l-8 border-orange-500">
            <div class="flex items-start gap-4">
                <div class="p-2 bg-orange-500 text-white rounded-lg"><i class="fa-solid fa-comment-dots"></i></div>
                <div class="flex-1">
                    <p class="text-[9px] font-black uppercase text-orange-500 tracking-widest mb-1">Catatan Admin</p>
                    <p class="text-xs font-bold text-white leading-relaxed italic">"{{ $submission->admin_note ?? 'Silakan periksa kembali rincian biaya Anda.' }}"</p>
                </div>
                <a href="{{ route('user.fase2.finance.create', $submission->term_id) }}" 
                   class="shrink-0 bg-orange-500 text-white px-4 py-2 rounded-xl text-[9px] font-black uppercase hover:bg-orange-600 transition-all shadow-lg shadow-orange-500/20">
                    Revisi <i class="fa-solid fa-pen-to-square ml-1"></i>
                </a>
            </div>
        </div>
    @endif

    {{-- Summary Card --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
        <div class="bg-white border border-slate-200 p-5 rounded-2xl">
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Diajukan</p>
            <p class="text-2xl font-black text-slate-900 italic tracking-tighter leading-none">Rp {{ number_format($submission->total_requested) }}</p>
        </div>
        @if($submission->status == 'approved')
        <div class="bg-green-600 p-5 rounded-2xl shadow-lg shadow-green-200">
            <p class="text-[9px] font-black text-green-200 uppercase tracking-widest mb-1">Dana Disetujui (Cair)</p>
            <p class="text-2xl font-black text-white italic tracking-tighter leading-none">Rp {{ number_format($submission->amount_approved) }}</p>
        </div>
        @endif
    </div>

    {{-- Detail Items --}}
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
        <div class="p-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
            <span class="text-[10px] font-black uppercase text-slate-500 tracking-widest">Rincian Penggunaan Dana</span>
            <span class="text-[10px] font-black text-slate-400">{{ count($submission->rab_data) }} Items</span>
        </div>
        <div class="divide-y divide-slate-100 px-4">
            @foreach($submission->rab_data as $row)
            <div class="py-4 flex flex-col sm:flex-row justify-between gap-4">
                <div class="max-w-md">
                    <p class="text-xs font-black text-slate-900 uppercase tracking-tight">{{ $row['item'] }}</p>
                    @if(!empty($row['note']))
                    <p class="text-[10px] text-slate-400 italic mt-1 font-medium">{{ $row['note'] }}</p>
                    @endif
                </div>
                <div class="flex items-center gap-6 sm:text-right shrink-0">
                    <div class="text-center sm:text-right">
                        <p class="text-[8px] font-black text-slate-400 uppercase">Qty</p>
                        <p class="text-xs font-bold text-slate-600">{{ $row['qty'] }}</p>
                    </div>
                    <div class="text-center sm:text-right min-w-[80px]">
                        <p class="text-[8px] font-black text-slate-400 uppercase">Satuan</p>
                        <p class="text-xs font-bold text-slate-600">{{ number_format($row['amount']) }}</p>
                    </div>
                    <div class="text-right min-w-[100px]">
                        <p class="text-[8px] font-black text-slate-400 uppercase">Subtotal</p>
                        <p class="text-sm font-black text-slate-900 italic tracking-tighter">Rp {{ number_format($row['subtotal']) }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        {{-- Final Footer --}}
        <div class="p-4 bg-slate-50 border-t border-slate-100 text-right">
            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest mr-4">Total Akhir:</span>
            <span class="text-lg font-black text-slate-900 italic tracking-tighter">Rp {{ number_format($submission->total_requested) }}</span>
        </div>
    </div>

    {{-- Bottom Note --}}
    <div class="mt-8 text-center">
        <p class="text-[9px] font-bold text-slate-300 uppercase tracking-[0.2em]">Data Pengajuan Tersimpan Secara Digital • {{ date('Y') }}</p>
    </div>
</div>
@endsection