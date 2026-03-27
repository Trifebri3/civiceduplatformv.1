@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-6 py-24">
    
    {{-- Decorative Terminal Header --}}
    <div class="text-center mb-16 relative">
        <div class="absolute -top-10 left-1/2 -translate-x-1/2 opacity-5 pointer-events-none">
            <i class="fa-solid fa-microchip text-[120px] text-slate-900"></i>
        </div>
        
        <div class="inline-flex items-center gap-3 mb-6 px-4 py-1.5 bg-slate-900 rounded-full">
            <span class="w-1.5 h-1.5 rounded-full bg-red-600 animate-pulse"></span>
            <span class="text-[9px] font-black text-white uppercase tracking-[0.4em]">Initialize New Protocol</span>
        </div>
        
        <h1 class="text-5xl font-black text-slate-900 uppercase tracking-tighter italic leading-none">
            Register <span class="text-red-900">Fase 2</span>
        </h1>
        <p class="text-[11px] text-slate-400 font-bold uppercase tracking-[0.3em] mt-4">
            Creating Core Identity for Program Extension
        </p>
    </div>

    {{-- Initialization Form --}}
    <form action="{{ route('admin.fase2.store') }}" method="POST" 
          class="bg-white border-4 border-slate-900 p-12 shadow-[20px_20px_0px_0px_rgba(241,245,249,1)] rounded-[2.5rem] relative overflow-hidden group">
        
        @csrf

        {{-- Accent Corner --}}
        <div class="absolute top-0 right-0 w-24 h-24 bg-slate-50 -rotate-45 translate-x-12 -translate-y-12 border-b-2 border-slate-200"></div>

        <div class="space-y-12 relative z-10">
            
            {{-- Program Selection --}}
            <div class="group/field">
                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 block mb-6 italic group-hover/field:text-red-900 transition-colors">
                    01. Link to Parent Program <span class="text-red-900">*</span>
                </label>
                <div class="relative">
                    <select name="program_id" required
                        class="w-full bg-transparent border-b-4 border-slate-100 focus:border-slate-900 outline-none py-4 font-black text-lg uppercase appearance-none cursor-pointer transition-all tracking-tighter text-slate-900">
                        <option value="" disabled selected>-- SELECT ACTIVE NODE --</option>
                        @foreach($availablePrograms as $prog)
                            <option value="{{ $prog->id }}" class="font-sans font-bold py-4">
                                {{ $prog->nama_program }}
                            </option>
                        @endforeach
                    </select>
                    <div class="absolute right-0 top-1/2 -translate-y-1/2 pointer-events-none text-slate-300">
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </div>
                </div>
            </div>

            {{-- Phase Title --}}
            <div class="group/field">
                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 block mb-6 italic group-hover/field:text-red-900 transition-colors">
                    02. Identity Designation (Customizable)
                </label>
                <input type="text" name="judul_fase" required
                       placeholder="E.G. FASE 2: TECHNICAL IMPLEMENTATION" 
                       class="w-full bg-transparent border-b-4 border-slate-100 focus:border-slate-900 outline-none py-4 font-black text-lg uppercase transition-all tracking-tighter placeholder:text-slate-100 text-slate-900">
            </div>

            {{-- Action Buttons --}}
            <div class="pt-8 space-y-6">
                <button type="submit" 
                        class="w-full bg-slate-900 text-white py-6 rounded-2xl text-[11px] font-black uppercase tracking-[0.4em] hover:bg-red-900 transition-all shadow-2xl shadow-slate-200 flex items-center justify-center gap-4 group/btn active:scale-95">
                    <span>Initialize & Launch Setup</span>
                    <i class="fa-solid fa-bolt-lightning text-red-500 group-hover/btn:text-white transition-colors"></i>
                </button>
                
                <a href="{{ route('admin.fase2.index') }}" 
                   class="flex items-center justify-center gap-2 text-[10px] font-black uppercase text-slate-300 hover:text-slate-900 tracking-[0.3em] transition-all">
                    <i class="fa-solid fa-xmark text-[8px]"></i> 
                    Cancel Operation
                </a>
            </div>
        </div>
    </form>

    {{-- System Disclaimer --}}
    <div class="mt-12 text-center">
        <p class="text-[9px] font-bold text-slate-300 uppercase tracking-widest leading-loose">
            Note: Registering a new phase will enable Phase 2 modules <br>
            for the selected program. Final thesis and internship logic will be activated.
        </p>
    </div>

</div>

<style>
    body { background-color: #FAFAFA; }
    select option:checked { background: #0F172A; color: white; }
</style>
@endsection