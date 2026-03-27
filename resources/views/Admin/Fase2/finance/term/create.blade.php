@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-12" x-data="rabManager()">
    
    {{-- Header & Navigation --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-6 border-b border-slate-100 pb-8">
        <div>
            <div class="flex items-center gap-2 mb-3">
                <span class="w-8 h-[2px] bg-red-900"></span>
                <p class="text-[9px] font-black text-red-900 uppercase tracking-[0.3em]">Creation Protocol</p>
            </div>
            <h1 class="text-4xl font-black text-slate-900 uppercase tracking-tighter leading-none">
                Setup <span class="text-slate-300 italic">Finance Term</span>
            </h1>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-4">
                Program Context: {{ $template->title }}
            </p>
        </div>

        <a href="{{ route('admin.fase2.finance.term.index', $template->id) }}" class="px-4 py-2 text-[9px] font-black uppercase tracking-widest text-slate-400 hover:text-red-900 transition-colors border border-slate-200">
            Back to Terms
        </a>
    </div>

    <form action="{{ route('admin.fase2.finance.term.store', $template->id) }}" method="POST" class="space-y-12">
        @csrf

        {{-- Section 1: Basic Information --}}
        <div class="space-y-8">
            <div class="flex items-center gap-3">
                <h2 class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-900">General Parameters</h2>
                <div class="flex-grow h-[1px] bg-slate-100"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="space-y-2">
                    <label class="block text-[9px] font-black uppercase tracking-widest text-slate-400 italic">Term Designation</label>
                    <input type="text" name="title" required placeholder="E.G. TERMIN 1 (70%)" 
                           class="w-full border-b border-slate-200 py-3 font-black uppercase text-[11px] tracking-tight text-slate-900 focus:border-red-900 transition-colors bg-transparent outline-none">
                </div>
                <div class="space-y-2">
                    <label class="block text-[9px] font-black uppercase tracking-widest text-slate-400 italic">Execution Order</label>
                    <input type="number" name="order" value="1" required 
                           class="w-full border-b border-slate-200 py-3 font-black text-xs text-slate-900 focus:border-red-900 transition-colors bg-transparent outline-none">
                </div>
                <div class="space-y-2">
                    <label class="block text-[9px] font-black uppercase tracking-widest text-slate-400 italic">Opening Date</label>
                    <input type="datetime-local" name="start_at" required 
                           class="w-full border-b border-slate-200 py-3 font-black text-xs text-slate-900 focus:border-red-900 transition-colors bg-transparent outline-none">
                </div>
                <div class="space-y-2">
                    <label class="block text-[9px] font-black uppercase tracking-widest text-slate-400 italic">Closing Deadline</label>
                    <input type="datetime-local" name="end_at" required 
                           class="w-full border-b border-slate-200 py-3 font-black text-xs text-slate-900 focus:border-red-900 transition-colors bg-transparent outline-none">
                </div>
            </div>
        </div>

        {{-- Section 2: RAB Configuration --}}
        <div class="space-y-8 pt-6">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 flex-grow">
                    <h2 class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-900 whitespace-nowrap">Budget Logic Nodes</h2>
                    <div class="flex-grow h-[1px] bg-slate-100"></div>
                </div>
                <button type="button" @click="addItem()" 
                        class="text-[9px] font-black uppercase tracking-widest text-red-900 border border-red-900 px-4 py-2 hover:bg-red-900 hover:text-white transition-all">
                    Initialize Node
                </button>
            </div>

            <div class="space-y-2">
                <template x-for="(item, index) in items" :key="index">
                    <div class="group border border-slate-100 p-5 hover:border-red-900 transition-all bg-white flex flex-col md:flex-row gap-6 relative">
                        <button type="button" @click="removeItem(index)" 
                                class="absolute top-4 right-4 text-slate-300 hover:text-red-900 transition-colors">
                            <i class="fa-solid fa-xmark text-[10px]"></i>
                        </button>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 flex-grow">
                            <div class="md:col-span-2">
                                <label class="text-[8px] font-black uppercase tracking-widest text-slate-400 mb-1 block">Item Identity</label>
                                <input type="text" :name="`items[${index}][item]`" required placeholder="UNIT DESCRIPTION"
                                       class="w-full border-b border-slate-100 py-1 text-[11px] font-black uppercase text-slate-900 focus:border-red-900 transition-colors bg-transparent outline-none">
                            </div>
                            <div>
                                <label class="text-[8px] font-black uppercase tracking-widest text-slate-400 mb-1 block">Max Qty</label>
                                <input type="number" :name="`items[${index}][max_qty]`" placeholder="0 = INF"
                                       class="w-full border-b border-slate-100 py-1 text-[11px] font-mono font-black text-slate-900 focus:border-red-900 transition-colors bg-transparent outline-none">
                            </div>
                            <div>
                                <label class="text-[8px] font-black uppercase tracking-widest text-slate-400 mb-1 block">Unit Cap</label>
                                <input type="number" :name="`items[${index}][max_amount]`" placeholder="0 = INF"
                                       class="w-full border-b border-slate-100 py-1 text-[11px] font-mono font-black text-slate-900 focus:border-red-900 transition-colors bg-transparent outline-none">
                            </div>
                        </div>

                        <div class="flex items-center gap-2 md:pt-4 border-t md:border-t-0 md:border-l border-slate-50 md:pl-6">
                            <input type="checkbox" :name="`items[${index}][is_locked]`" value="1"
                                   class="w-3 h-3 border border-slate-300 text-red-900 focus:ring-0 rounded-none cursor-pointer">
                            <label class="text-[8px] font-black uppercase tracking-widest text-slate-500 italic">Fixed</label>
                        </div>
                    </div>
                </template>

                <div x-show="items.length === 0" class="py-16 text-center border border-dashed border-slate-100">
                    <p class="text-[9px] font-black text-slate-300 uppercase tracking-[0.4em] italic">No budget logic nodes initialized</p>
                </div>
            </div>
        </div>

        {{-- Global Actions --}}
        <div class="flex justify-end pt-12 border-t border-slate-100">
            <button type="submit" 
                    class="group flex items-center gap-4 bg-slate-900 text-white px-10 py-5 text-[10px] font-black uppercase tracking-[0.3em] hover:bg-red-900 transition-all">
                Initialize Term Configuration
                <i class="fa-solid fa-arrow-right-long text-[10px] group-hover:translate-x-1 transition-transform"></i>
            </button>
        </div>
    </form>
</div>

<script>
    function rabManager() {
        return {
            items: [],
            addItem() {
                this.items.push({
                    item: '',
                    max_qty: '',
                    max_amount: '',
                    is_locked: false
                });
            },
            removeItem(index) {
                this.items.splice(index, 1);
            }
        }
    }
</script>

<style>
    body { background-color: #ffffff; }
    input::placeholder { color: #cbd5e1; font-weight: 400; font-style: italic; font-size: 10px; }
</style>
@endsection