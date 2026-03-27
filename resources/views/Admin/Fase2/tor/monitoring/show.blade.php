@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-10">
    {{-- HEADER --}}
    <div class="mb-10 flex justify-between items-end border-b-4 border-slate-900 pb-6">
        <div>
            <a href="{{ route('admin.fase2.monitoring.index', $template->id) }}" class="text-[10px] font-black uppercase text-slate-400 hover:text-red-600 transition-all tracking-widest">
                <i class="fa-solid fa-arrow-left mr-2"></i> Back to Participants
            </a>
            <h1 class="text-4xl font-black text-slate-900 uppercase italic tracking-tighter mt-2">
                Participant <span class="text-red-600">Review</span>
            </h1>
            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest mt-1">
                USER: <span class="bg-yellow-300 px-2 py-0.5 text-slate-900">{{ $user->name }}</span>
            </p>
        </div>

        <div class="flex gap-3">
            {{-- TOMBOL PDF --}}
            <a href="{{ route('admin.fase2.monitoring.pdf', [$template->id, $user->id]) }}" 
               target="_blank"
               class="px-4 py-3 bg-slate-100 text-slate-900 text-[10px] font-black uppercase tracking-widest hover:bg-slate-200 transition-all border-2 border-slate-900 shadow-[4px_4px_0px_0px_rgba(15,23,42,1)]">
                <i class="fa-solid fa-eye mr-1"></i> Preview PDF
            </a>

            <form action="{{ route('admin.fase2.monitoring.reset', [$template->id, $user->id]) }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-3 border-2 border-red-600 text-red-600 text-[10px] font-black uppercase tracking-widest hover:bg-red-600 hover:text-white transition-all shadow-[4px_4px_0px_0px_rgba(153,27,27,1)]">
                    Reset Attempt
                </button>
            </form>
        </div>
    </div>

    {{-- CONTENT LOOP --}}
    <div class="space-y-12">
        @foreach($template->sections as $section)
        <div class="relative pl-10 border-l-4 border-slate-900">
            <div class="absolute -left-[13px] top-0 w-6 h-6 rounded-full bg-slate-900 border-4 border-white"></div>
            
            <h3 class="text-sm font-black uppercase text-slate-900 tracking-widest italic mb-4 bg-slate-100 inline-block px-3 py-1">
                {{ $section->title }}
            </h3>

            <div class="bg-white border-2 border-slate-200 p-8 shadow-[8px_8px_0px_0px_rgba(0,0,0,0.05)]">
                @php $ans = $submissions[$section->id] ?? null; @endphp

                @if(!$ans || (!$ans->content && !$ans->file_path))
                    <p class="text-[10px] font-bold text-slate-300 italic uppercase">No answer submitted.</p>
                @else
                    {{-- TIPE TEXT / TEXTAREA (Dukungan CKEditor) --}}
                    @if($section->type == 'text' || $section->type == 'textarea')
                        <div class="prose prose-sm max-w-none text-slate-700 font-medium leading-relaxed">
                            {!! $ans->content !!} {{-- Menggunakan {!! !!} agar format CKEditor muncul --}}
                        </div>

                    {{-- TIPE TABLE --}}
                    @elseif($section->type == 'table' && is_array($ans->content))
                        <div class="overflow-x-auto border-2 border-slate-900">
                            <table class="w-full text-left text-[11px]">
                                <thead>
                                    <tr class="bg-slate-900 text-white uppercase italic">
                                        @foreach($section->config['columns'] as $col)
                                            <th class="p-3 border-r border-slate-700">{{ $col }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    @foreach($ans->content as $row)
                                        <tr class="hover:bg-slate-50">
                                            @foreach($row as $cell)
                                                <td class="p-3 font-bold text-slate-700 border-r border-slate-100">{{ $cell }}</td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    {{-- TIPE IMAGE --}}
                    @elseif($section->type == 'image' && $ans->file_path)
                        <div class="bg-slate-100 p-4 inline-block border-2 border-slate-200">
                            <img src="{{ asset('storage/' . $ans->file_path) }}" class="max-w-xl shadow-xl border-4 border-white">
                        </div>
                    @endif
                @endif
            </div>
        </div>
        @endforeach
    </div>

    {{-- DECISION PANEL --}}

</div>
<div class="mt-12 bg-white border-4 border-slate-900 p-8 shadow-[12px_12px_0px_0px_rgba(0,0,0,1)]">
    <h3 class="text-lg font-black uppercase italic mb-4">Admin Decision Panel</h3>
    
    <form action="{{ route('admin.fase2.monitoring.status', [$template->id, $user->id]) }}" method="POST">
        @csrf
        <div class="mb-6">
            <label class="block text-[10px] font-black uppercase mb-2">Catatan / Feedback untuk User:</label>
            <textarea name="admin_note" rows="4" 
                class="w-full border-2 border-slate-900 p-4 font-bold text-sm bg-slate-50 focus:bg-white outline-none"
                placeholder="Tulis alasan jika revisi, atau selamat jika approve...">{{ $progress->admin_note }}</textarea>
        </div>

        <div class="flex gap-4">
            {{-- Tombol Approve --}}
            <button type="submit" name="status" value="approved" 
                class="flex-1 bg-green-500 text-white py-4 font-black uppercase tracking-widest border-2 border-slate-900 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:bg-green-600 transition-all">
                <i class="fa-solid fa-check mr-2"></i> Approve TOR
            </button>

            {{-- Tombol Revisi --}}
            <button type="submit" name="status" value="revision_required" 
                class="flex-1 bg-orange-500 text-white py-4 font-black uppercase tracking-widest border-2 border-slate-900 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:bg-orange-600 transition-all">
                <i class="fa-solid fa-rotate mr-2"></i> Request Revision
            </button>
        </div>
    </form>
</div>
<style>
    /* Mengatasi style CKEditor agar tidak berantakan di monitoring admin */
    .prose ul { list-style-type: disc; padding-left: 1.5rem; margin-bottom: 1rem; }
    .prose ol { list-style-type: decimal; padding-left: 1.5rem; margin-bottom: 1rem; }
    .prose p { margin-bottom: 1rem; }
</style>
@endsection