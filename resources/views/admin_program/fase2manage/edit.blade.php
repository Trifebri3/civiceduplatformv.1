@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12" x-data="fase2Manager()">

    <form action="{{ route('admin.fase2.update', $identity->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        {{-- Tactical Header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 pb-8 border-b-4 border-slate-900">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <span class="px-3 py-1 bg-red-900 text-white text-[9px] font-black uppercase tracking-[0.2em]">Phase 02</span>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">System Configuration</span>
                </div>
                <h1 class="text-5xl font-black text-slate-900 uppercase tracking-tighter leading-none">
                    Identity <span class="text-red-900 italic">Setup</span>
                </h1>
                <p class="text-[11px] text-slate-400 font-bold uppercase tracking-[0.3em] mt-4 flex items-center">
                    <i class="fa-solid fa-link mr-2 text-slate-900"></i> Attached to: {{ $identity->program->nama_program }}
                </p>
            </div>
            <div class="flex gap-4 mt-8 md:mt-0">
                <a href="{{ route('admin.fase2.index') }}" class="group px-8 py-4 border-2 border-slate-900 text-[10px] font-black uppercase tracking-widest hover:bg-slate-900 hover:text-white transition-all rounded-xl">
                    <i class="fa-solid fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i> Abort
                </a>
                <button type="submit" class="px-10 py-4 bg-slate-900 text-white text-[10px] font-black uppercase tracking-widest hover:bg-red-900 transition-all rounded-xl shadow-[8px_8px_0px_0px_rgba(127,29,29,0.3)] active:translate-y-1 active:shadow-none">
                    <i class="fa-solid fa-floppy-disk mr-2"></i> Deploy Changes
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
            
            {{-- Left Sidebar: Media & Status --}}
            <div class="lg:col-span-4 space-y-10">
                
                {{-- Banner Upload --}}
                <div class="group">
                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 block mb-4 italic">
                        01. Visual Environment <span class="text-red-900">*</span>
                    </label>
                    <div class="border-4 border-slate-900 p-4 bg-white hover:shadow-[12px_12px_0px_0px_rgba(241,245,249,1)] transition-all relative rounded-[2rem] overflow-hidden">
                        @if($identity->banner_path)
                            <div class="relative mb-6 overflow-hidden rounded-2xl border-2 border-slate-100">
                                <img src="{{ asset('storage/'.$identity->banner_path) }}" class="w-full aspect-video object-cover grayscale group-hover:grayscale-0 transition-all duration-700 scale-105 group-hover:scale-100">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/40 to-transparent"></div>
                            </div>
                        @else
                            <div class="w-full aspect-video bg-slate-50 flex flex-col items-center justify-center border-2 border-dashed border-slate-200 mb-6 rounded-2xl">
                                <i class="fa-solid fa-cloud-arrow-up text-slate-200 text-4xl mb-4"></i>
                                <span class="text-[9px] font-black text-slate-300 uppercase tracking-widest">No Media Detected</span>
                            </div>
                        @endif
                        <input type="file" name="banner" class="w-full text-[9px] font-mono text-slate-400 file:mr-4 file:py-2 file:px-4 file:border-0 file:text-[9px] file:font-black file:uppercase file:bg-slate-900 file:text-white file:rounded-lg cursor-pointer hover:file:bg-red-900 transition-all">
                    </div>
                </div>

                {{-- Publication Title --}}
                <div class="p-8 bg-slate-900 rounded-[2rem] shadow-xl shadow-slate-200">
                    <label class="text-[9px] font-black uppercase tracking-[0.3em] text-slate-500 block mb-4">02. Publication Header</label>
                    <input type="text" name="judul_fase" value="{{ $identity->judul_fase }}" 
                        class="w-full bg-transparent border-b-2 border-slate-800 focus:border-red-500 outline-none py-3 font-black text-lg text-white uppercase tracking-tighter placeholder:text-slate-700 transition-all"
                        placeholder="PHASE TITLE...">
                </div>

                {{-- Visibility Indicator --}}
                <div class="p-8 border-4 border-slate-100 rounded-[2rem] flex items-center justify-between group hover:border-slate-900 transition-all">
                    <div>
                        <label class="text-[9px] font-black uppercase tracking-[0.3em] text-slate-400 block mb-2">03. Deployment Status</label>
                        <span class="text-xs font-black uppercase tracking-tight text-slate-900">
                            {{ $identity->is_active ? 'Public Access Live' : 'Encryption Active (Draft)' }}
                        </span>
                    </div>
                    <div class="w-12 h-12 rounded-2xl {{ $identity->is_active ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600' }} flex items-center justify-center border-2 border-current">
                        <i class="fa-solid {{ $identity->is_active ? 'fa-tower-broadcast animate-pulse' : 'fa-lock' }}"></i>
                    </div>
                </div>
            </div>

            {{-- Right Content: Main Strategy --}}
            <div class="lg:col-span-8 space-y-16">
                
                {{-- Timeline Section --}}
                <section>
                    <div class="flex items-center justify-between mb-8 border-b-4 border-slate-900 pb-4">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-slate-900 text-white flex items-center justify-center rounded-xl rotate-3">
                                <i class="fa-solid fa-timeline"></i>
                            </div>
                            <h3 class="text-lg font-black uppercase italic tracking-tighter text-slate-900">
                                Strategic Timeline Planner
                            </h3>
                        </div>
                        <button type="button" @click="addTimeline()" class="group px-6 py-2 bg-slate-50 border-2 border-slate-900 text-[10px] font-black uppercase tracking-widest hover:bg-slate-900 hover:text-white transition-all rounded-xl shadow-[4px_4px_0px_0px_rgba(15,23,42,1)] hover:shadow-none">
                            <i class="fa-solid fa-plus mr-2 group-hover:rotate-90 transition-transform"></i> Add Event
                        </button>
                    </div>

                    <div class="space-y-6">
                        <template x-for="(tm, index) in timelines" :key="index">
                            <div class="p-8 border-2 border-slate-100 bg-white rounded-[2rem] hover:border-slate-900 hover:shadow-2xl hover:shadow-slate-100 transition-all relative group/item overflow-hidden">
                                <button type="button" @click="removeTimeline(index)" class="absolute top-0 right-0 bg-red-900 text-white px-6 py-2 text-[9px] font-black uppercase tracking-widest opacity-0 group-hover/item:opacity-100 transition-all hover:bg-black rounded-bl-2xl">
                                    Terminate Record
                                </button>

                                <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
                                    {{-- Date Picker --}}
                                    <div class="md:col-span-4 space-y-6 border-r-2 border-slate-50 pr-6">
                                        <div class="space-y-2">
                                            <span class="text-[9px] font-black uppercase text-slate-400 tracking-widest block">Operational Start</span>
                                            <input type="date" name="t_start[]" x-model="tm.start" class="w-full text-xs border-2 border-slate-100 rounded-xl font-bold uppercase py-3 px-4 focus:border-slate-900 outline-none transition-all">
                                        </div>
                                        <div class="space-y-2">
                                            <span class="text-[9px] font-black uppercase text-slate-400 tracking-widest block">Operational End</span>
                                            <input type="date" name="t_end[]" x-model="tm.end" class="w-full text-xs border-2 border-slate-100 rounded-xl font-bold uppercase py-3 px-4 focus:border-slate-900 outline-none transition-all">
                                        </div>
                                    </div>

                                    {{-- Info Input --}}
                                    <div class="md:col-span-8 space-y-6">
                                        <div class="space-y-2">
                                            <span class="text-[9px] font-black uppercase text-slate-400 tracking-widest block">Mission Name</span>
                                            <input type="text" name="t_event[]" x-model="tm.event" placeholder="E.G. TECHNICAL DEPLOYMENT" class="w-full text-sm font-black border-b-2 border-slate-100 py-3 focus:border-red-900 outline-none transition-all uppercase tracking-tight">
                                        </div>
                                        <div class="space-y-2">
                                            <span class="text-[9px] font-black uppercase text-slate-400 tracking-widest block">Briefing Notes</span>
                                            <textarea name="t_desc[]" x-model="tm.desc" rows="2" class="w-full text-xs font-medium border-2 border-slate-50 bg-slate-50/30 rounded-xl italic p-4 outline-none focus:border-red-900 focus:bg-white transition-all" placeholder="Provide event context..."></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </section>

                {{-- Agenda Section --}}
                <section>
                    <div class="flex items-center justify-between mb-8 border-b-4 border-slate-900 pb-4">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-red-900 text-white flex items-center justify-center rounded-xl -rotate-3">
                                <i class="fa-solid fa-list-ul"></i>
                            </div>
                            <h3 class="text-lg font-black uppercase italic tracking-tighter text-slate-900">
                                Core Agenda Protocols
                            </h3>
                        </div>
                        <button type="button" @click="addAgenda()" class="px-6 py-2 bg-slate-900 text-white text-[10px] font-black uppercase tracking-widest hover:bg-red-900 transition-all rounded-xl">
                            New Protocol
                        </button>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <template x-for="(ag, index) in agendas" :key="index">
                            <div class="flex items-center gap-4 bg-white p-5 border-2 border-slate-100 rounded-[1.5rem] hover:border-slate-900 transition-all group/ag">
                                <span class="w-8 h-8 rounded-lg bg-slate-900 text-white text-[10px] font-black flex items-center justify-center" x-text="index + 1"></span>
                                <input type="text" name="agenda_item[]" x-model="agendas[index]" placeholder="Set protocol..." class="flex-1 bg-transparent border-none text-[11px] font-black uppercase outline-none focus:ring-0 placeholder:text-slate-200">
                                <button type="button" @click="removeAgenda(index)" class="text-slate-200 hover:text-red-900 transition-colors opacity-0 group-hover/ag:opacity-100">
                                    <i class="fa-solid fa-circle-xmark text-lg"></i>
                                </button>
                            </div>
                        </template>
                    </div>
                </section>

                {{-- Execution Notes --}}
                <section>
                    <div class="p-10 bg-slate-50 border-4 border-slate-900 rounded-[3rem] relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-6 opacity-5">
                            <i class="fa-solid fa-terminal text-8xl text-slate-900"></i>
                        </div>
                        <label class="text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 block mb-6 italic">
                            04. Technical Execution Terminal <span class="text-slate-900">(Location / Virtual Link / Rules)</span>
                        </label>
                        <textarea name="catatan_pelaksanaan" rows="6" 
                            class="w-full text-xs font-mono p-6 bg-white border-2 border-slate-200 rounded-2xl outline-none focus:border-red-900 focus:ring-4 focus:ring-red-50/50 transition-all shadow-inner" 
                            placeholder="// Root@system: Input terminal command / Technical instructions here...">{{ $identity->catatan_pelaksanaan }}</textarea>
                    </div>
                </section>

            </div>
        </div>
    </form>
</div>

<style>
    body { background-color: #FDFDFD; }
    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(0.5) sepia(1) saturate(5) hue-rotate(320deg);
        cursor: pointer;
    }
</style>

<script>
    function fase2Manager() {
        return {
            timelines: @json($identity->timeline_data ?? []),
            agendas: @json($identity->agenda_penting ?? []),

            init() {
                if(this.timelines.length === 0) this.addTimeline();
                if(this.agendas.length === 0) this.addAgenda();
            },

            addTimeline() {
                this.timelines.push({ start: '', end: '', event: '', desc: '' });
            },
            removeTimeline(index) {
                this.timelines.splice(index, 1);
            },

            addAgenda() {
                this.agendas.push('');
            },
            removeAgenda(index) {
                this.agendas.splice(index, 1);
            }
        }
    }
</script>
@endsection