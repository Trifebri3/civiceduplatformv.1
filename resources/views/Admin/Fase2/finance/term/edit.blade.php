@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-12" x-data="rabManager({{ json_encode($term->rab_config ?? []) }})">
    
    {{-- Header & Navigation --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-6 border-b border-slate-100 pb-8">
        <div>
            <div class="flex items-center gap-2 mb-3">
                <span class="w-8 h-[2px] bg-red-900"></span>
                <p class="text-[9px] font-black text-red-900 uppercase tracking-[0.3em]">Update Protocol</p>
            </div>
            <h1 class="text-4xl font-black text-slate-900 uppercase tracking-tighter leading-none">
                Update <span class="text-slate-300 italic">Finance Term</span>
            </h1>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-4">
                Currently Editing: {{ $term->title }}
            </p>
        </div>

        <a href="{{ route('admin.fase2.finance.term.index', $term->tor_template_id) }}" class="px-4 py-2 text-[9px] font-black uppercase tracking-widest text-slate-400 hover:text-red-900 transition-colors border border-slate-200">
            Back to List
        </a>
    </div>

    <form action="{{ route('admin.fase2.finance.term.update', $term->id) }}" method="POST" class="space-y-12">
        @csrf
        @method('PUT')

        {{-- Section 1: Core Configuration --}}
        <div class="space-y-8">
            <div class="flex items-center gap-3">
                <h2 class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-900">Phase Information</h2>
                <div class="flex-grow h-[1px] bg-slate-100"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="md:col-span-2 space-y-2">
                    <label class="block text-[9px] font-black uppercase tracking-widest text-slate-400 italic">Phase Title</label>
                    <input type="text" name="title" value="{{ $term->title }}" required 
                           class="w-full border-b border-slate-200 py-3 font-black uppercase text-[11px] tracking-tight text-slate-900 focus:border-red-900 transition-colors bg-transparent outline-none">
                </div>
                <div class="space-y-2">
                    <label class="block text-[9px] font-black uppercase tracking-widest text-slate-400 italic">Commencement Date</label>
                    <input type="datetime-local" name="start_at" value="{{ $term->start_at->format('Y-m-d\TH:i') }}" required 
                           class="w-full border-b border-slate-200 py-3 font-black text-xs text-slate-900 focus:border-red-900 transition-colors bg-transparent outline-none">
                </div>
                <div class="space-y-2">
                    <label class="block text-[9px] font-black uppercase tracking-widest text-slate-400 italic">Termination Deadline</label>
                    <input type="datetime-local" name="end_at" value="{{ $term->end_at->format('Y-m-d\TH:i') }}" required 
                           class="w-full border-b border-slate-200 py-3 font-black text-xs text-slate-900 focus:border-red-900 transition-colors bg-transparent outline-none">
                </div>
            </div>
        </div>

        {{-- Section 2: RAB Logic Configuration --}}
        <div class="space-y-8 pt-6">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 flex-grow">
                    <h2 class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-900 whitespace-nowrap">RAB Logic Rules</h2>
                    <div class="flex-grow h-[1px] bg-slate-100"></div>
                </div>
                <button type="button" @click="addItem()" 
                        class="text-[9px] font-black uppercase tracking-widest text-red-900 border border-red-900 px-4 py-2 hover:bg-red-900 hover:text-white transition-all">
                    Add Logic Node
                </button>
            </div>

            <div class="space-y-2">
                <template x-for="(item, index) in items" :key="index">
                    <div class="group border border-slate-100 p-5 hover:border-red-900 transition-all bg-white flex flex-col md:flex-row gap-6 relative">
                        {{-- Delete Trigger --}}
                        <button type="button" @click="removeItem(index)" 
                                class="absolute top-4 right-4 text-slate-300 hover:text-red-900 transition-colors">
                            <i class="fa-solid fa-xmark text-[10px]"></i>
                        </button>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 flex-grow">
                            <div class="md:col-span-2">
                                <label class="text-[8px] font-black uppercase tracking-widest text-slate-400 mb-1 block">Item Designation</label>
                                <input type="text" x-model="item.item" :name="`items[${index}][item]`" required 
                                       class="w-full border-b border-slate-100 py-1 text-[11px] font-black uppercase text-slate-900 focus:border-red-900 transition-colors bg-transparent outline-none">
                            </div>
                            <div>
                                <label class="text-[8px] font-black uppercase tracking-widest text-slate-400 mb-1 block">Max Qty (0=Free)</label>
                                <input type="number" x-model="item.max_qty" :name="`items[${index}][max_qty]`"
                                       class="w-full border-b border-slate-100 py-1 text-[11px] font-mono font-black text-slate-900 focus:border-red-900 transition-colors bg-transparent outline-none">
                            </div>
                            <div>
                                <label class="text-[8px] font-black uppercase tracking-widest text-slate-400 mb-1 block">Max Unit Price</label>
                                <input type="number" x-model="item.max_amount" :name="`items[${index}][max_amount]`"
                                       class="w-full border-b border-slate-100 py-1 text-[11px] font-mono font-black text-slate-900 focus:border-red-900 transition-colors bg-transparent outline-none">
                            </div>
                        </div>

                        <div class="flex items-center gap-2 md:pt-4 border-t md:border-t-0 md:border-l border-slate-50 md:pl-6">
                            <input type="checkbox" x-model="item.is_locked" :name="`items[${index}][is_locked]`" value="1"
                                   class="w-3 h-3 border border-slate-300 text-red-900 focus:ring-0 rounded-none cursor-pointer">
                            <label class="text-[8px] font-black uppercase tracking-widest text-slate-500 italic">Mandatory</label>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- Global Actions --}}
        <div class="flex justify-end pt-12 border-t border-slate-100">
            <button type="submit" 
                    class="group flex items-center gap-4 bg-slate-900 text-white px-10 py-5 text-[10px] font-black uppercase tracking-[0.3em] hover:bg-red-900 transition-all">
                Commit Phase Updates
                <i class="fa-solid fa-arrow-right-long text-[10px] group-hover:translate-x-1 transition-transform"></i>
            </button>
        </div>
    </form>
</div>

<script>
    function rabManager(initialData) {
        return {
            items: initialData || [],
            addItem() {
                this.items.push({
                    item: '',
                    max_qty: '',
                    max_amount: '',
                    is_locked: false
                });
            },
            removeItem(index) {
                if(confirm('Acknowledge deletion of logic node?')) {
                    this.items.splice(index, 1);
                }
            }
        }
    }
</script>

<style>
    body { background-color: #ffffff; }
    input[type="datetime-local"]::-webkit-calendar-picker-indicator {
        filter: invert(0);
        cursor: pointer;
    }
</style>
@endsection