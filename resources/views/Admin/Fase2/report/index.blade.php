@extends('admin_program.layouts.app')

@section('content')

@php
    $templates = $templates ?? \App\Models\Fase2ReportTemplate::with('term')->get();
@endphp



<div class="max-w-7xl mx-auto px-6 py-10">
    <div class="mb-10">
        <h1 class="text-4xl font-black text-slate-900 uppercase italic tracking-tighter">
            Report <span class="text-blue-600 underline">Management</span>
        </h1>
        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">
            Atur parameter laporan dan verifikasi kiriman user.
        </p>
    </div>
<div class="mb-12">
        <div class="flex justify-between items-end mb-6">
            <h2 class="text-sm font-black uppercase flex items-center gap-2">
                <i class="fa-solid fa-gear text-blue-600 animate-spin-slow"></i> Konfigurasi Aturan Laporan Per Termin
            </h2>
            {{-- TOMBOL CREATE BARU --}}
            <a href="{{ route('admin.fase2.report.template.create') }}" class="bg-blue-600 text-white px-4 py-2 text-[10px] font-black uppercase border-2 border-slate-900 shadow-[4px_4px_0px_0px_rgba(15,23,42,1)] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition-all">
                + Template Baru
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
@foreach($templates as $template)
    {{-- Isi card template kamu tetap sama --}}
    <div class="bg-white border-4 border-slate-900 p-5 shadow-[6px_6px_0px_0px_rgba(15,23,42,1)] flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start mb-1">
                        <p class="text-[10px] font-black uppercase text-blue-600">
    {{ $template->term->title ?? 'Termin Tidak Ditemukan' }}
</p>
                        {{-- TOMBOL EDIT DETAIL --}}
                        <a href="{{ route('admin.fase2.report.template.edit', $template->id) }}" class="text-slate-400 hover:text-slate-900 transition-colors">
                            <i class="fa-solid fa-pen-to-square text-xs"></i>
                        </a>
                    </div>
                    <h3 class="text-sm font-black uppercase mb-4 truncate">{{ $template->title }}</h3>
                    
                    <form action="{{ route('admin.fase2.report.update-config', $template->id) }}" method="POST">
                        @csrf
                        <div class="space-y-2 mb-4">
                            {{-- Toggle-toggle cepat --}}
                            <label class="flex items-center justify-between p-2 border-2 border-slate-100 hover:border-slate-900 transition-all cursor-pointer">
                                <span class="text-[9px] font-black uppercase">Wajib Isi Form Teks</span>
                                <input type="checkbox" name="is_form_required" {{ $template->is_form_required ? 'checked' : '' }} class="w-4 h-4 accent-slate-900">
                            </label>
                            <label class="flex items-center justify-between p-2 border-2 border-slate-100 hover:border-slate-900 transition-all cursor-pointer">
                                <span class="text-[9px] font-black uppercase">Wajib Upload File</span>
                                <input type="checkbox" name="is_file_required" {{ $template->is_file_required ? 'checked' : '' }} class="w-4 h-4 accent-slate-900">
                            </label>
                            <label class="flex items-center justify-between p-2 border-2 border-slate-100 hover:border-slate-900 transition-all cursor-pointer">
                                <span class="text-[9px] font-black uppercase">Wajib Link Eksternal</span>
                                <input type="checkbox" name="is_link_required" {{ $template->is_link_required ? 'checked' : '' }} class="w-4 h-4 accent-slate-900">
                            </label>
                        </div>

                        <button type="submit" class="w-full py-2 bg-slate-900 text-white text-[9px] font-black uppercase hover:bg-blue-600 transition-all shadow-[3px_3px_0px_0px_rgba(59,130,246,1)]">
                            Update Cepat <i class="fa-solid fa-sync ml-1"></i>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    <div class="mb-12">
        <h2 class="text-sm font-black uppercase mb-4 flex items-center gap-2">
            <i class="fa-solid fa-gear text-blue-600"></i> Konfigurasi Aturan Laporan Per Termin
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($templates as $template)
            <div class="bg-white border-4 border-slate-900 p-5 shadow-[6px_6px_0px_0px_rgba(15,23,42,1)]">
                <p class="text-[10px] font-black uppercase text-blue-600 mb-1">{{ $template->term->title }}</p>
                <h3 class="text-sm font-black uppercase mb-4 truncate">{{ $template->title }}</h3>
                
                <form action="{{ route('admin.fase2.report.update-config', $template->id) }}" method="POST">
                    @csrf
                    <div class="space-y-2 mb-4">
                        {{-- Toggle Form --}}
                        <label class="flex items-center justify-between p-2 border-2 border-slate-100 hover:border-slate-900 transition-all cursor-pointer">
                            <span class="text-[9px] font-black uppercase">Wajib Isi Form Teks</span>
                            <input type="checkbox" name="is_form_required" {{ $template->is_form_required ? 'checked' : '' }} class="w-4 h-4 accent-slate-900">
                        </label>
                        {{-- Toggle File --}}
                        <label class="flex items-center justify-between p-2 border-2 border-slate-100 hover:border-slate-900 transition-all cursor-pointer">
                            <span class="text-[9px] font-black uppercase">Wajib Upload File</span>
                            <input type="checkbox" name="is_file_required" {{ $template->is_file_required ? 'checked' : '' }} class="w-4 h-4 accent-slate-900">
                        </label>
                        {{-- Toggle Link --}}
                        <label class="flex items-center justify-between p-2 border-2 border-slate-100 hover:border-slate-900 transition-all cursor-pointer">
                            <span class="text-[9px] font-black uppercase">Wajib Link Eksternal</span>
                            <input type="checkbox" name="is_link_required" {{ $template->is_link_required ? 'checked' : '' }} class="w-4 h-4 accent-slate-900">
                        </label>
                    </div>

                    <button type="submit" class="w-full py-2 bg-slate-900 text-white text-[9px] font-black uppercase hover:bg-blue-600 transition-all shadow-[3px_3px_0px_0px_rgba(59,130,246,1)]">
                        Update Aturan <i class="fa-solid fa-sync ml-1"></i>
                    </button>
                </form>
            </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white border-4 border-slate-900 shadow-[10px_10px_0px_0px_rgba(15,23,42,1)] overflow-hidden">
        <div class="bg-slate-900 p-4">
            <h3 class="text-white text-xs font-black uppercase tracking-widest">Antrean Verifikasi Laporan</h3>
        </div>
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b-4 border-slate-900">
                    <th class="p-4 text-[10px] font-black uppercase">User & Termin</th>
                    <th class="p-4 text-[10px] font-black uppercase">Konten Laporan</th>
                    <th class="p-4 text-[10px] font-black uppercase">Bukti (File/Link)</th>
                    <th class="p-4 text-[10px] font-black uppercase text-center">Status</th>
                    <th class="p-4 text-[10px] font-black uppercase text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y-2 divide-slate-900">
                @foreach($reports as $report)
                <tr class="hover:bg-blue-50/30 transition-colors">
                    <td class="p-4">
                        <p class="text-xs font-black uppercase">{{ $report->user->name }}</p>
                        <p class="text-[9px] font-bold text-slate-400 uppercase italic">{{ $report->financeSubmission->term->title }}</p>
                    </td>
                    <td class="p-4">
                        <p class="text-[10px] font-medium text-slate-600 line-clamp-2 max-w-xs uppercase">
                            {{ $report->content_data ?? 'N/A' }}
                        </p>
                    </td>
                    <td class="p-4 flex gap-2">
                        @if($report->file_path)
                            <a href="{{ asset('storage/'.$report->file_path) }}" target="_blank" class="p-2 bg-white border-2 border-slate-900 shadow-[2px_2px_0px_0px_rgba(15,23,42,1)] hover:bg-yellow-400 transition-all">
                                <i class="fa-solid fa-file-pdf"></i>
                            </a>
                        @endif
                        @if($report->external_link)
                            <a href="{{ $report->external_link }}" target="_blank" class="p-2 bg-white border-2 border-slate-900 shadow-[2px_2px_0px_0px_rgba(15,23,42,1)] hover:bg-blue-400 transition-all">
                                <i class="fa-solid fa-link"></i>
                            </a>
                        @endif
                    </td>
                    <td class="p-4 text-center">
                        <span class="px-2 py-1 text-[8px] font-black uppercase border-2 border-slate-900 
                            {{ $report->status == 'approved' ? 'bg-green-400' : ($report->status == 'pending' ? 'bg-yellow-400' : 'bg-orange-400') }}">
                            {{ $report->status }}
                        </span>
                    </td>
                    <td class="p-4 text-center">
                        {{-- Tombol untuk buka Modal Verifikasi --}}
                        <button onclick="openVerifyModal({{ $report->id }}, '{{ $report->user->name }}')" class="bg-slate-900 text-white px-4 py-1 text-[9px] font-black uppercase hover:bg-blue-600 shadow-[3px_3px_0px_0px_rgba(59,130,246,1)]">
                            Review & ACC
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div id="verifyModal" class="hidden fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white border-4 border-slate-900 shadow-[15px_15px_0px_0px_rgba(15,23,42,1)] w-full max-w-lg p-6">
        <h3 id="modalTitle" class="text-lg font-black uppercase italic mb-4">Verifikasi Laporan</h3>
        <form id="verifyForm" method="POST">
            @csrf
            <div class="mb-4">
                <label class="text-[10px] font-black uppercase mb-2 block">Keputusan</label>
                <select name="status" class="w-full border-4 border-slate-900 p-3 font-black uppercase text-xs">
                    <option value="approved">Approved (Lanjut ke Fase Berikutnya)</option>
                    <option value="revision_required">Revision Required (Minta Perbaikan)</option>
                    <option value="rejected">Rejected (Tolak)</option>
                </select>
            </div>
            <div class="mb-6">
                <label class="text-[10px] font-black uppercase mb-2 block">Feedback / Catatan Revisi</label>
                <textarea name="admin_feedback" rows="4" class="w-full border-4 border-slate-900 p-3 text-xs font-bold outline-none focus:bg-yellow-50" placeholder="Tulis catatan di sini agar user tahu apa yang harus diperbaiki..."></textarea>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="closeModal()" class="flex-1 py-3 border-4 border-slate-900 font-black uppercase text-xs">Batal</button>
                <button type="submit" class="flex-1 py-3 bg-blue-600 text-white border-4 border-slate-900 font-black uppercase text-xs shadow-[4px_4px_0px_0px_rgba(15,23,42,1)]">Simpan & Kirim</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openVerifyModal(id, name) {
        const modal = document.getElementById('verifyModal');
        const form = document.getElementById('verifyForm');
        const title = document.getElementById('modalTitle');
        
        title.innerText = "Verifikasi Laporan: " + name;
        form.action = "/admin/fase2-report/" + id + "/verify"; // Sesuaikan route
        modal.classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('verifyModal').classList.add('hidden');
    }
</script>
@endsection