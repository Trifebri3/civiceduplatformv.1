@extends('user.layouts.app')

@section('content')
<div class="py-12 max-w-4xl mx-auto px-6">
    <div class="mb-12">
        <a href="{{ route('user.class.show', $relation->relatable_id) }}" class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 hover:text-indigo-600 transition-all flex items-center gap-2 mb-6">
            <i class="fa-solid fa-arrow-left-long"></i> Back to Class
        </a>
        <div class="inline-block px-4 py-1 bg-indigo-50 text-indigo-600 rounded-full text-[9px] font-black uppercase tracking-widest mb-4">
            {{ $module->type }}
        </div>
        <h2 class="text-5xl font-black text-slate-900 uppercase tracking-tighter italic leading-tight">
            {{ $module->title }}
        </h2>
    </div>

    <div class="bg-white rounded-[4rem] p-12 md:p-20 border border-slate-100 shadow-2xl shadow-slate-200/40 prose prose-indigo max-w-none">
        {!! $module->content !!}
    </div>

    <div class="mt-12 flex justify-between items-center border-t border-slate-100 pt-10">
        <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest italic">
            Harap selesaikan modul ini sebelum lanjut ke materi berikutnya.
        </p>
        <a href="{{ route('user.class.show', $relation->relatable_id) }}" class="px-10 py-5 bg-slate-900 text-white rounded-[2rem] font-black uppercase text-[10px] tracking-widest shadow-xl">
            I've Finished This
        </a>
    </div>
</div>
@endsection