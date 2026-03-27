@extends('user.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    {{-- Header Section --}}
    <div class="mb-10 text-center md:text-left">
        <h1 class="text-4xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">
            Final <span class="text-blue-600">Report</span>
        </h1>
        <p class="mt-3 text-[10px] font-bold text-slate-400 uppercase tracking-[0.3em] italic leading-relaxed">
            Laporan Pertanggungjawaban & Realisasi Dana
        </p>
        <div class="h-1.5 w-24 bg-red-600 mt-4 rounded-full mx-auto md:mx-0"></div>
    </div>

    <form action="{{ route('user.fase2.report.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        <input type="hidden" name="finance_submission_id" value="{{ $finance->id }}">

        {{-- Main Report Section --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="md:col-span-2 space-y-8">
                {{-- Ringkasan --}}
                <div class="bg-white border border-slate-200 rounded-[2rem] p-8 shadow-xl shadow-slate-200/50">
                    <label class="block text-[10px] font-black uppercase text-slate-400 tracking-widest mb-4">
                        <i class="fa-solid fa-align-left mr-2 text-blue-600"></i> Ringkasan Penggunaan Dana
                    </label>
                    <textarea name="content_data" rows="6" 
                              class="w-full bg-slate-50 border-none rounded-2xl p-5 text-xs font-bold text-slate-700 outline-none focus:ring-2 focus:ring-blue-500/20 transition-all placeholder:text-slate-300" 
                              placeholder="Jelaskan secara detail namun ringkas mengenai realisasi kegiatan dan penggunaan dana..."></textarea>
                </div>

                {{-- Dynamic Form (Jika Ada) --}}
                @if($template->is_form_required && $template->form_structure)
                    <div class="bg-white border border-slate-200 rounded-[2rem] p-8 shadow-xl shadow-slate-200/50">
                        <h4 class="text-[10px] font-black uppercase text-blue-600 tracking-widest mb-6 border-b border-slate-50 pb-4">
                            Isian Laporan Khusus
                        </h4>
                        
                        <div class="space-y-6">
                            @foreach($template->form_structure as $field)
                                <div>
                                    <label class="block text-[9px] font-black uppercase text-slate-400 mb-2 ml-1">
                                        {{ $field['label'] }}
                                    </label>
                                    
                                    @if($field['type'] == 'textarea')
                                        <textarea name="dynamic_form[{{ $field['name'] }}]" 
                                                  class="w-full bg-slate-50 border-none rounded-xl p-4 text-xs font-bold text-slate-700 focus:ring-2 focus:ring-blue-500/20 transition-all" 
                                                  rows="3"></textarea>
                                    @else
                                        <input type="{{ $field['type'] }}" 
                                               name="dynamic_form[{{ $field['name'] }}]" 
                                               class="w-full bg-slate-50 border-none rounded-xl px-4 py-3 text-xs font-bold text-slate-700 focus:ring-2 focus:ring-blue-500/20 transition-all">
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Sidebar Attachment --}}
            <div class="md:col-span-1">
                <div class="sticky top-8 space-y-6">
                    <div class="bg-slate-900 rounded-[2rem] p-8 text-white shadow-2xl shadow-slate-400">
                        <label class="block text-[9px] font-black uppercase text-slate-400 tracking-widest mb-4">
                            Upload Bukti (PDF/JPG)
                        </label>
                        
                        <div class="relative group cursor-pointer border-2 border-dashed border-slate-700 rounded-2xl p-6 text-center hover:border-blue-500 transition-all">
                            <input type="file" name="file_path" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <i class="fa-solid fa-file-invoice text-3xl text-slate-600 group-hover:text-blue-500 transition-colors mb-3"></i>
                            <p class="text-[8px] font-bold text-slate-500 uppercase leading-relaxed">
                                Klik untuk pilih berkas <br> kwitansi / dokumentasi
                            </p>
                        </div>
                        
                        <div class="mt-8 pt-6 border-t border-slate-800">
                            <p class="text-[8px] font-bold text-slate-500 uppercase italic">
                                * Pastikan seluruh bukti bayar terlihat jelas dan tidak terpotong.
                            </p>
                        </div>
                    </div>

                    <button type="submit" class="group w-full py-5 bg-blue-600 text-white rounded-2xl shadow-xl shadow-blue-500/30 flex items-center justify-center gap-3 hover:bg-red-600 transition-all active:scale-95">
                        <span class="text-[10px] font-black uppercase tracking-widest">Kirim Laporan</span>
                        <i class="fa-solid fa-paper-plane text-[10px] group-hover:translate-x-1 transition-transform"></i>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection