@extends('user.layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-12 px-4">
    {{-- Header --}}
    <div class="mb-12">
        <div class="flex items-center gap-3 mb-2">
            <span class="px-3 py-1 bg-red-600 text-white text-[10px] font-black uppercase tracking-[0.2em] rounded-md">Draft Mode</span>
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic">Dokumen TOR v2.1</span>
        </div>
        <h1 class="text-4xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">
            Pengisian <span class="text-blue-600">Dokumen</span>
        </h1>
        <p class="mt-3 text-xs font-bold text-slate-500 max-w-2xl leading-relaxed">
            Silakan lengkapi seluruh rincian kegiatan di bawah ini. Pastikan data tabel terisi dengan benar. Sistem akan menyimpan progres Anda secara otomatis saat tombol simpan ditekan.
        </p>
    </div>

    <form action="{{ route('user.fase2.tor.store', $template->id) }}" method="POST" enctype="multipart/form-data" id="torForm">
        @csrf
        <div class="space-y-12">
            @foreach($template->sections as $section)
                <div class="group bg-white border border-slate-200 rounded-[2.5rem] p-8 shadow-xl shadow-slate-200/50 hover:border-blue-600/20 transition-all">
                    {{-- Section Title --}}
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-10 h-10 bg-slate-900 text-white rounded-2xl flex items-center justify-center font-black italic shadow-lg shadow-slate-200">
                            {{ $loop->iteration }}
                        </div>
                        <label class="text-sm font-black text-slate-900 uppercase tracking-widest">
                            {{ $section->title }}
                        </label>
                    </div>

                    {{-- TYPE: TEXT / TEXTAREA --}}
                    @if($section->type == 'text' || $section->type == 'textarea')
                        <div class="rounded-2xl overflow-hidden border border-slate-100 shadow-inner">
                            <textarea name="answers[{{ $section->id }}][content]" id="editor-{{ $section->id }}" class="rich-editor">
                                {{ $submissions[$section->id]->content ?? '' }}
                            </textarea>
                        </div>

                    {{-- TYPE: TABLE (DINAMIS) --}}
                    @elseif($section->type == 'table')
                        <div class="overflow-hidden border border-slate-100 rounded-2xl bg-slate-50">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse" id="table-{{ $section->id }}">
                                    <thead>
                                        <tr class="bg-slate-900 text-white">
                                            @foreach($section->config['columns'] as $col)
                                                <th class="p-4 text-[10px] font-black uppercase tracking-widest border-r border-slate-800">{{ $col }}</th>
                                            @endforeach
                                            <th class="w-12 p-4 text-center">#</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-200">
                                        @php 
                                            $oldData = $submissions[$section->id]->content ?? [[]]; 
                                            if(!is_array($oldData)) $oldData = [[]];
                                        @endphp

                                        @foreach($oldData as $rowIndex => $row)
                                        <tr class="row-item bg-white hover:bg-slate-50 transition-colors">
                                            @foreach($section->config['columns'] as $colIndex => $col)
                                                <td class="p-0 border-r border-slate-100 last:border-r-0">
                                                    <input type="text" 
                                                           name="answers[{{ $section->id }}][table][{{ $rowIndex }}][]" 
                                                           value="{{ $row[$colIndex] ?? '' }}"
                                                           class="w-full p-4 text-xs font-bold text-slate-700 bg-transparent focus:bg-blue-50/30 focus:ring-0 border-none transition-all placeholder:text-slate-300"
                                                           placeholder="Input data...">
                                                </td>
                                            @endforeach
                                            <td class="text-center p-2 bg-slate-50/50">
                                                <button type="button" class="w-8 h-8 rounded-full text-slate-300 hover:text-red-600 hover:bg-red-50 transition-all remove-row font-black">×</button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            {{-- Add Row Footer --}}
                            <div class="p-3 bg-slate-50 border-t border-slate-100">
                                <button type="button" onclick="addRow('table-{{ $section->id }}', {{ $section->id }})" 
                                        class="flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 rounded-xl text-[10px] font-black uppercase tracking-widest text-slate-600 hover:text-blue-600 hover:border-blue-600 transition-all shadow-sm">
                                    <i class="fa-solid fa-plus text-[8px]"></i> Tambah Baris
                                </button>
                            </div>
                        </div>

                    {{-- TYPE: IMAGE (PREVIEW) --}}
                    @elseif($section->type == 'image')
                        <div class="relative group/upload flex flex-col items-center justify-center border-2 border-dashed border-slate-200 p-12 rounded-[2rem] bg-slate-50 hover:bg-blue-50/30 hover:border-blue-300 transition-all overflow-hidden">
                            <input type="file" name="answers[{{ $section->id }}][file]" 
                                   onchange="previewImg(this, 'prev-{{ $section->id }}')" 
                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            
                            <div id="prev-{{ $section->id }}" class="relative z-0">
                                @if(isset($submissions[$section->id]->file_path))
                                    <img src="{{ asset('storage/'.$submissions[$section->id]->file_path) }}" class="max-h-56 rounded-2xl shadow-2xl border-4 border-white">
                                @else
                                    <div class="text-center">
                                        <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center shadow-sm mb-4 mx-auto text-slate-400 group-hover/upload:text-blue-600 transition-colors">
                                            <i class="fa-solid fa-cloud-arrow-up text-2xl"></i>
                                        </div>
                                        <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Pilih berkas atau tarik ke sini</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Submit Button --}}
        <div class="mt-16 sticky bottom-8 z-30">
            <button type="submit" class="group w-full py-6 bg-slate-900 text-white rounded-[2rem] shadow-2xl shadow-blue-500/20 flex items-center justify-center gap-4 hover:bg-blue-600 transition-all active:scale-95 overflow-hidden">
                <span class="text-xs font-black uppercase tracking-[0.3em] italic">Simpan Seluruh Dokumen</span>
                <i class="fa-solid fa-chevron-right text-xs group-hover:translate-x-2 transition-transform"></i>
            </button>
            <div class="absolute inset-0 bg-blue-600 -z-10 blur-xl opacity-20 rounded-[2rem]"></div>
        </div>
    </form>
</div>

<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    // Inisialisasi CKEditor Modern
    document.querySelectorAll('.rich-editor').forEach(el => {
        CKEDITOR.replace(el.id, {
            uiColor: '#ffffff',
            height: 300,
            removeButtons: 'About,NewPage,Print,Save',
            allowedContent: true,
            on: { change: function() { this.updateElement(); } }
        });
    });

    // Tambah Baris dengan Indexing yang benar
    function addRow(tableId, sectionId) {
        const tableBody = document.querySelector(`#${tableId} tbody`);
        const rowCount = tableBody.rows.length;
        const firstRow = tableBody.rows[0];
        const newRow = firstRow.cloneNode(true);
        
        const inputs = newRow.getElementsByTagName('input');
        for (let i = 0; i < inputs.length; i++) {
            inputs[i].value = '';
            inputs[i].name = `answers[${sectionId}][table][${rowCount}][]`;
        }
        
        // Animasi masuk (opsional)
        newRow.style.opacity = '0';
        tableBody.appendChild(newRow);
        setTimeout(() => { newRow.style.opacity = '1'; newRow.classList.add('transition-all', 'duration-500'); }, 10);
    }

    // Hapus Baris Event Delegation
    document.addEventListener('click', (e) => {
        if(e.target.classList.contains('remove-row')){
            const row = e.target.closest('tr');
            if(row.parentElement.rows.length > 1) {
                row.classList.add('opacity-0', 'scale-95');
                setTimeout(() => row.remove(), 200);
            }
        }
    });

    // Preview Gambar Modern
    function previewImg(input, targetId) {
        const target = document.getElementById(targetId);
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = (e) => {
                target.innerHTML = `<img src="${e.target.result}" class="max-h-56 rounded-2xl shadow-2xl border-4 border-white animate-in zoom-in duration-300">`;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Submit Sync
    document.getElementById('torForm').addEventListener('submit', function() {
        for (var instanceName in CKEDITOR.instances) {
            CKEDITOR.instances[instanceName].updateElement();
        }
        return true;
    });
</script>
@endsection