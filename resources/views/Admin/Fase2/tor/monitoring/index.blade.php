@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">
    <div class="mb-10 pb-6 border-b-2 border-slate-900 flex justify-between items-end">
        <div>
            <a href="{{ route('admin.fase2.tor.index') }}" class="text-[10px] font-black uppercase text-slate-400 hover:text-red-600 transition-all tracking-widest">
                <i class="fa-solid fa-arrow-left mr-2"></i> Back to Builder
            </a>
            <h1 class="text-3xl font-black text-slate-900 uppercase italic tracking-tighter mt-2">
                Submission <span class="text-red-600">Monitoring</span>
            </h1>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">
                Template: {{ $template->title }}
            </p>
        </div>
        <div class="bg-slate-900 text-white px-4 py-2 text-[10px] font-black uppercase tracking-widest italic">
            Total Participants: {{ $participants->count() }}
        </div>
    </div>

    <div class="bg-white border-2 border-slate-900 shadow-[8px_8px_0px_0px_rgba(15,23,42,1)] overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b-2 border-slate-900">
                    <th class="p-4 text-[10px] font-black uppercase tracking-widest text-slate-400">Participant Name</th>
                    <th class="p-4 text-[10px] font-black uppercase tracking-widest text-slate-400">Progress</th>
                    <th class="p-4 text-[10px] font-black uppercase tracking-widest text-slate-400 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($participants as $user)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-slate-900 text-white flex items-center justify-center text-[10px] font-black italic">
                                {{ substr($user->name, 0, 2) }}
                            </div>
                            <div>
                                <p class="text-xs font-black uppercase text-slate-900">{{ $user->name }}</p>
                                <p class="text-[9px] font-bold text-slate-400">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="p-4">
                        <div class="w-full bg-slate-100 h-2 border border-slate-200">
                            @php 
                                $percent = ($user->total_answered / max(1, $template->sections->count())) * 100;
                            @endphp
                            <div class="bg-red-600 h-full transition-all" style="width: {{ $percent }}%"></div>
                        </div>
                        <p class="text-[8px] font-black uppercase text-slate-400 mt-1 italic">
                            {{ $user->total_answered }} / {{ $template->sections->count() }} Sections Completed
                        </p>
                    </td>
                    <td class="p-4 text-center">
                        <a href="{{ route('admin.fase2.monitoring.show', [$template->id, $user->id]) }}" 
                           class="px-4 py-2 bg-slate-900 text-white text-[9px] font-black uppercase tracking-widest hover:bg-red-600 transition-all">
                            Review Answers
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection