@extends('admin_program.layouts.app')

@section('content')
<div class="py-10 px-6">
    {{-- Header Section --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-12">
        <div>
            <div class="flex items-center gap-3 mb-3">
                <span class="w-10 h-1 bg-red-600 rounded-full"></span>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.4em]">Configuration Mode</span>
            </div>
            <h2 class="text-4xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">
                Screening <span class="text-red-600">Onboarding</span>
            </h2>
            <p class="text-[11px] text-slate-400 font-bold uppercase tracking-widest mt-3 italic">
                Manage participant flow and logic sequences
            </p>
        </div>
        
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.pertanyaan.list_peserta') }}" 
               class="group flex items-center gap-3 px-6 py-4 bg-white border border-slate-100 text-slate-500 rounded-[1.5rem] shadow-sm hover:shadow-xl hover:border-red-100 transition-all active:scale-95">
                <div class="w-8 h-8 rounded-xl bg-slate-50 flex items-center justify-center group-hover:bg-red-50 group-hover:text-red-600 transition-colors">
                    <i class="fa-solid fa-clipboard-list text-xs"></i>
                </div>
                <span class="text-[9px] font-black uppercase tracking-[0.2em]">Review Answers</span>
            </a>

            <a href="{{ route('admin.pertanyaan.create') }}" 
               class="flex items-center gap-3 px-8 py-4 bg-slate-900 text-white rounded-[1.5rem] shadow-2xl shadow-slate-300 hover:bg-red-600 hover:shadow-red-200 transition-all active:scale-95">
                <i class="fa-solid fa-plus text-xs"></i>
                <span class="text-[9px] font-black uppercase tracking-[0.3em]">Add Question</span>
            </a>
        </div>
    </div>

    {{-- Alert Section --}}
    @if(session('success'))
        <div class="mb-8 p-5 bg-white border-l-4 border-green-500 rounded-2xl shadow-sm flex items-center justify-between animate-fade-in">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-green-50 text-green-600 rounded-full flex items-center justify-center">
                    <i class="fa-solid fa-check text-sm"></i>
                </div>
                <div>
                    <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest">System Notification</p>
                    <p class="text-xs text-slate-700 font-bold mt-0.5">{{ session('success') }}</p>
                </div>
            </div>
            <button onclick="this.parentElement.remove()" class="text-slate-300 hover:text-slate-500"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif

    {{-- Table Container --}}
    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/40 overflow-hidden">
        <div class="overflow-x-auto no-scrollbar">
            <table class="w-full text-left border-separate border-spacing-0">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-8 py-6 text-[9px] font-black uppercase tracking-[0.3em] text-slate-400 border-b border-slate-100 w-24 text-center">Order</th>
                        <th class="px-8 py-6 text-[9px] font-black uppercase tracking-[0.3em] text-slate-400 border-b border-slate-100">Question Details</th>
                        <th class="px-8 py-6 text-[9px] font-black uppercase tracking-[0.3em] text-slate-400 border-b border-slate-100 text-center">Visibility</th>
                        <th class="px-8 py-6 text-[9px] font-black uppercase tracking-[0.3em] text-slate-400 border-b border-slate-100 text-center">Manage</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($pertanyaans as $item)
                    <tr class="hover:bg-slate-50/30 transition-all group">
                        <td class="px-8 py-8 text-center">
                            <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-slate-50 text-[11px] font-black text-slate-400 group-hover:bg-slate-900 group-hover:text-white transition-all duration-300">
                                {{ str_pad($item->urutan, 2, '0', STR_PAD_LEFT) }}
                            </span>
                        </td>
                        
                        <td class="px-8 py-8">
                            <div class="flex items-center gap-6">
                                <div class="relative shrink-0">
                                    @if($item->gambar)
                                        <img src="{{ asset('storage/' . $item->gambar) }}" class="h-16 w-16 object-cover rounded-[1.25rem] border border-slate-100 shadow-sm group-hover:scale-110 transition-transform duration-500">
                                    @else
                                        <div class="h-16 w-16 bg-slate-50 rounded-[1.25rem] flex items-center justify-center text-slate-200 border border-dashed border-slate-200 group-hover:border-red-200 group-hover:bg-red-50 transition-colors">
                                            <i class="fa-solid fa-paragraph text-lg"></i>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <h4 class="text-[13px] font-black text-slate-800 uppercase italic tracking-tight group-hover:text-red-600 transition-colors">
                                        {{ $item->judul_pertanyaan }}
                                    </h4>
                                    <div class="flex flex-wrap items-center gap-2 mt-3">
                                        @if($item->tipe_input == 'text')
                                            <span class="text-[8px] font-black text-blue-600 bg-blue-50 px-3 py-1 rounded-lg uppercase tracking-widest border border-blue-100">Essay Mode</span>
                                        @elseif($item->tipe_input == 'radio')
                                            <span class="text-[8px] font-black text-purple-600 bg-purple-50 px-3 py-1 rounded-lg uppercase tracking-widest border border-purple-100">Single Choice ({{ $item->opsi->count() }})</span>
                                        @else
                                            <span class="text-[8px] font-black text-amber-600 bg-amber-50 px-3 py-1 rounded-lg uppercase tracking-widest border border-amber-100">Multi Choice ({{ $item->opsi->count() }})</span>
                                        @endif

                                        @if($item->dengan_text_box)
                                            <span class="text-[8px] font-black text-slate-400 bg-slate-100 px-3 py-1 rounded-lg uppercase tracking-widest">+ Narrative Box</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td class="px-8 py-8 text-center">
                            <div class="flex justify-center">
                                @if($item->is_active ?? true) {{-- Asumsi field is_active ada --}}
                                    <div class="flex items-center gap-2 px-4 py-1.5 bg-green-50 text-green-600 rounded-full border border-green-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                        <span class="text-[8px] font-black uppercase tracking-[0.2em]">Published</span>
                                    </div>
                                @else
                                    <div class="flex items-center gap-2 px-4 py-1.5 bg-slate-50 text-slate-400 rounded-full border border-slate-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                                        <span class="text-[8px] font-black uppercase tracking-[0.2em]">Draft</span>
                                    </div>
                                @endif
                            </div>
                        </td>

                        <td class="px-8 py-8">
                            <div class="flex justify-center items-center gap-2">
                                <a href="{{ route('admin.pertanyaan.edit', $item->id) }}" 
                                   class="w-10 h-10 flex items-center justify-center bg-white border border-slate-100 text-slate-400 hover:text-blue-600 hover:border-blue-100 hover:shadow-lg hover:shadow-blue-100 rounded-xl transition-all">
                                    <i class="fa-solid fa-pen-nib text-xs"></i>
                                </a>

                                <form action="{{ route('admin.pertanyaan.destroy', $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete(this)"
                                        class="w-10 h-10 flex items-center justify-center bg-white border border-slate-100 text-slate-400 hover:text-red-600 hover:border-red-100 hover:shadow-lg hover:shadow-red-100 rounded-xl transition-all">
                                        <i class="fa-solid fa-trash-can text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-40 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-24 h-24 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mb-6 border border-dashed border-slate-200">
                                    <i class="fa-solid fa-wind text-3xl text-slate-200"></i>
                                </div>
                                <h3 class="text-sm font-black text-slate-400 uppercase tracking-[0.3em]">No Questions Found</h3>
                                <p class="text-[10px] text-slate-300 mt-2">Start by creating your first onboarding flow</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(button) {
        Swal.fire({
            title: 'Hapus Pertanyaan?',
            text: "Seluruh jawaban peserta terkait pertanyaan ini mungkin akan ikut terpengaruh.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            borderRadius: '2rem',
            customClass: {
                title: 'font-black uppercase tracking-tight italic',
                popup: 'rounded-[2rem] shadow-2xl border-none',
                confirmButton: 'rounded-xl px-6 py-3 text-[10px] font-black uppercase tracking-widest',
                cancelButton: 'rounded-xl px-6 py-3 text-[10px] font-black uppercase tracking-widest'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                button.closest('form').submit();
            }
        })
    }
</script>

<style>
    body { background-color: #fcfcfc; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fade-in 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
</style>
@endsection