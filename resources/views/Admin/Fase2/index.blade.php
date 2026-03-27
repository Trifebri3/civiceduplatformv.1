@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12" x-data="{ selectedUsers: [] }">
    
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
        <div>
            <span class="text-[9px] font-black tracking-[0.4em] text-red-900 uppercase">Phase 02 / Access Management</span>
            <h1 class="text-4xl font-black text-slate-900 uppercase tracking-tighter leading-none mt-2">
                User <span class="italic text-slate-400">Privileges</span>
            </h1>
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-3">Node: {{ $program->nama_program }}</p>
        </div>
        
        <a href="{{ route('admin.fase2.index') }}" class="text-[9px] font-black uppercase tracking-widest text-slate-400 hover:text-red-900 transition-colors border-b border-slate-200 pb-1">
            Back to Master List
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
        
        <div class="lg:col-span-5">
            <div class="flex items-center justify-between mb-8 pb-4 border-b-2 border-slate-900">
                <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-900">Available Candidates</h3>
                
                <template x-if="selectedUsers.length > 0">
                    <form action="{{ route('admin.fase2.invitation.process', $program->id) }}" method="POST">
                        @csrf
                        <template x-for="userId in selectedUsers">
                            <input type="hidden" name="user_ids[]" :value="userId">
                        </template>
                        <button type="submit" class="text-[9px] font-black uppercase tracking-[0.3em] bg-red-900 text-white px-5 py-2 hover:bg-black transition-all">
                            Grant Access (<span x-text="selectedUsers.length"></span>)
                        </button>
                    </form>
                </template>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100">
                            <th class="py-4 w-10">
                                <input type="checkbox" @click="if($el.checked) { selectedUsers = @json($eligibleUsers->pluck('id')) } else { selectedUsers = [] }" class="w-3 h-3 border-slate-300 text-red-900 focus:ring-0 rounded-none cursor-pointer">
                            </th>
                            <th class="py-4 text-[9px] font-black uppercase tracking-widest text-slate-400 italic">Identity Label</th>
                            <th class="py-4 text-[9px] font-black uppercase tracking-widest text-slate-400 text-right italic">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($eligibleUsers as $user)
                        <tr class="group hover:bg-slate-50 transition-all">
                            <td class="py-5">
                                <input type="checkbox" value="{{ $user->id }}" x-model="selectedUsers" class="w-3 h-3 border-slate-200 text-red-900 focus:ring-0 rounded-none cursor-pointer">
                            </td>
                            <td class="py-5">
                                <p class="text-[11px] font-black text-slate-900 uppercase tracking-tight">{{ $user->name }}</p>
                                <p class="text-[8px] text-slate-400 font-mono mt-0.5 tracking-widest">{{ $user->nomor_induk }}</p>
                            </td>
                            <td class="py-5 text-right">
                                <span class="text-[8px] font-black text-slate-300 uppercase tracking-[0.2em] group-hover:text-red-900 transition-colors">Eligible</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="py-20 text-center text-[9px] font-bold text-slate-300 uppercase tracking-[0.3em] italic">No active candidates detected</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-8 pt-6 border-t border-slate-100">
                {{ $eligibleUsers->links('pagination::simple-tailwind') }}
            </div>
        </div>

        <div class="lg:col-span-7">
            <div class="flex items-center justify-between mb-8 pb-4 border-b-2 border-slate-100">
                <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 italic">Provisioned Access</h3>
                <span class="text-[9px] font-bold text-slate-300 uppercase tracking-widest">{{ $invitedUsers->total() }} Members Total</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400">
                            <th class="py-4 text-[9px] font-black uppercase tracking-widest italic">Authorized User</th>
                            <th class="py-4 text-[9px] font-black uppercase tracking-widest italic text-center">Protocol</th>
                            <th class="py-4 text-[9px] font-black uppercase tracking-widest italic text-right">Operational Control</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($invitedUsers as $invite)
                        <tr class="group hover:bg-slate-50 transition-colors">
                            <td class="py-5">
                                <p class="text-[11px] font-black text-slate-900 uppercase tracking-tight">{{ $invite->user->name }}</p>
                                <p class="text-[8px] text-slate-400 font-bold uppercase tracking-[0.1em] mt-0.5 italic">Registered {{ $invite->invited_at->format('M d, Y') }}</p>
                            </td>
                            <td class="py-5 text-center">
                                <div class="inline-flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $invite->status == 'pending' ? 'bg-amber-400 animate-pulse' : 'bg-red-900' }}"></span>
                                    <span class="text-[9px] font-black uppercase tracking-widest {{ $invite->status == 'pending' ? 'text-amber-600' : 'text-slate-900' }}">
                                        {{ $invite->status == 'pending' ? 'Locked' : 'Active' }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-5 text-right">
                                <div class="flex items-center justify-end gap-6">
                                    @if($invite->status == 'pending')
                                    <form action="{{ route('admin.fase2.unlock', $invite->id) }}" method="POST">
                                        @csrf
                                        <button class="text-[8px] font-black uppercase tracking-widest text-slate-900 border-b border-slate-900 pb-0.5 hover:text-red-900 hover:border-red-900 transition-all">Authorize</button>
                                    </form>
                                    @endif
                                    
                                    <form action="{{ route('admin.fase2.revoke', $invite->id) }}" method="POST" onsubmit="return confirm('Confirm Access Revocation?')">
                                        @csrf @method('DELETE')
                                        <button class="text-slate-300 hover:text-red-900 transition-colors">
                                            <i class="fa-solid fa-xmark text-[10px]"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="py-20 text-center text-[9px] font-bold text-slate-300 uppercase tracking-[0.3em] italic">No active authorizations found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-8 pt-6 border-t border-slate-100">
                {{ $invitedUsers->links('pagination::simple-tailwind') }}
            </div>
        </div>

    </div>
</div>

<style>
    body { 
        background-color: #ffffff; 
        font-family: 'Inter', sans-serif;
    }
    /* Simple custom pagination style */
    .pagination a, .pagination span { @apply text-[10px] font-black uppercase tracking-widest px-3 py-1 border border-slate-100; }
</style>
@endsection