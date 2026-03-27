@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">
    <div class="mb-10">
        <a href="{{ route('admin.fase2.tor.index') }}" class="text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-slate-900 transition-colors">
            <i class="fa-solid fa-arrow-left mr-2"></i> Back to List
        </a>
        <h1 class="text-3xl font-black text-slate-900 uppercase italic tracking-tighter mt-4">
            Initialize New <span class="text-red-600">TOR Template</span>
        </h1>
        <p class="text-[11px] font-bold text-slate-400 uppercase mt-1 italic border-l-4 border-red-600 pl-3">
            Definisikan judul dokumen, program terkait, dan periode pengisian sebelum menyusun komponen form.
        </p>
    </div>

    <form action="{{ route('admin.fase2.tor.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            
            <div class="lg:col-span-2">
                <div class="bg-white border-2 border-slate-900 p-8 shadow-[8px_8px_0px_0px_rgba(15,23,42,1)] space-y-8">
                    <h3 class="text-[11px] font-black uppercase tracking-[0.2em] text-red-600 mb-2 italic">
                        <i class="fa-solid fa-pen-nib mr-2"></i> Core Configuration
                    </h3>

                    <div class="space-y-6">
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-900 mb-2 italic">
                                Target Program <span class="text-red-600">*</span>
                            </label>
                            <select name="program_id" required class="w-full bg-slate-50 border-2 border-slate-100 p-4 text-xs font-bold focus:border-red-600 focus:ring-0 transition-all outline-none">
                                <option value="" disabled selected>-- PILIH PROGRAM --</option>
                                @foreach($programs as $program)
                                    <option value="{{ $program->id }}" {{ old('program_id') == $program->id ? 'selected' : '' }}>
                                        {{ strtoupper($program->nama_program) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('program_id') <p class="text-red-600 text-[10px] mt-1 font-bold italic">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-900 mb-2 italic">
                                Template Title / Document Name <span class="text-red-600">*</span>
                            </label>
                            <input type="text" name="title" value="{{ old('title') }}" required 
                                   class="w-full bg-slate-50 border-2 border-slate-100 p-4 text-xs font-bold focus:border-red-600 focus:ring-0 transition-all outline-none"
                                   placeholder="CONTOH: TOR LAPORAN AKHIR PENGEMBANGAN">
                            @error('title') <p class="text-red-600 text-[10px] mt-1 font-bold italic">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-900 mb-2 italic">
                                General Description (Optional)
                            </label>
                            <textarea name="description" rows="5" 
                                      class="w-full bg-slate-50 border-2 border-slate-100 p-4 text-xs font-bold focus:border-red-600 focus:ring-0 transition-all outline-none"
                                      placeholder="Berikan penjelasan singkat mengenai dokumen ini...">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                        <button type="reset" class="text-[10px] font-black uppercase text-slate-400 hover:text-red-600 transition-colors">
                            Reset Form
                        </button>
                        <button type="submit" class="px-10 py-4 bg-slate-900 text-white text-[11px] font-black uppercase tracking-[0.2em] hover:bg-red-600 transition-all shadow-[6px_6px_0px_0px_rgba(220,38,38,1)] active:translate-y-1 active:shadow-none">
                            Initialize Template <i class="fa-solid fa-chevron-right ml-2"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="sticky top-10 space-y-6">
                    {{-- Sertakan Komponen Timeline dengan template kosong (new) --}}
                    @include('Admin.components.admin-period-settings', ['template' => new \App\Models\Fase2TorTemplate(['max_attempts' => 1, 'is_active' => 1])])

                    <div class="p-5 bg-red-600 text-white shadow-[6px_6px_0px_0px_rgba(15,23,42,1)]">
                        <h4 class="text-[10px] font-black uppercase flex items-center gap-2">
                            <i class="fa-solid fa-rocket"></i> Next Step
                        </h4>
                        <p class="text-[9px] font-bold mt-2 leading-relaxed uppercase opacity-90">
                            Setelah klik <span class="underline">Initialize</span>, sistem akan membuat master data dan Anda bisa langsung menyusun variabel form di halaman Builder.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>
@endsection