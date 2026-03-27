<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Storytelling | Civic Education</title>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        /* Menghilangkan scrollbar */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        /* Animasi Transisi */
        .fade-enter { opacity: 0; transform: translateY(15px); }
        .fade-enter-active { opacity: 1; transform: translateY(0); transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1); }

        /* Custom Radio & Checkbox */
        .custom-option:checked + .option-card {
            border-color: #ef4444;
            background-color: #fef2f2;
            transform: scale(1.02);
            box-shadow: 0 10px 15px -3px rgba(239, 68, 68, 0.1);
        }
    </style>
</head>
<body class="bg-white antialiased overflow-hidden">

<form method="POST" action="{{ route('screening.store') }}" 
      class="fixed inset-0 flex flex-col lg:flex-row" 
      x-data="{ step: 1, total: {{ $pertanyaans->count() }} }">
    @csrf

    @foreach($pertanyaans as $index => $item)
    <div x-show="step == {{ $index + 1 }}" 
         x-transition:enter="fade-enter-active"
         x-transition:enter-start="fade-enter"
         class="w-full h-full flex flex-col lg:flex-row"
         style="display: none;">

        <div class="relative w-full lg:w-1/2 h-[35%] lg:h-full bg-slate-950 flex items-end p-8 lg:p-20 overflow-hidden">
            @if($item->gambar)
                <img src="{{ asset('storage/' . $item->gambar) }}" 
                     class="absolute inset-0 w-full h-full object-cover opacity-40 grayscale-[20%] transition-transform duration-[2000ms]">
            @endif
            
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>

            <div class="relative z-10 max-w-xl">
                <div class="mb-6">
                    <span class="text-[10px] font-black text-red-500 uppercase tracking-[0.4em]">Bagian {{ $index + 1 }}</span>
                    <div class="h-[2px] w-8 bg-red-600 mt-2"></div>
                </div>
                <div class="prose prose-invert prose-sm md:prose-lg italic text-slate-300 font-light leading-relaxed max-w-md">
                    {!! $item->storytelling !!}
                </div>
            </div>
            
            <div class="absolute bottom-0 left-0 w-full h-1 bg-white/10">
                <div class="h-full bg-red-600 transition-all duration-700 ease-out" 
                     :style="`width: ${(step/total)*100}%` shadow: '0 0 15px rgba(239,68,68,0.5)'"></div>
            </div>
        </div>

        <div class="w-full lg:w-1/2 h-[65%] lg:h-full flex flex-col justify-center p-8 lg:p-24 bg-[#FCFCFC] overflow-y-auto no-scrollbar">
            <div class="max-w-xl w-full mx-auto">

                <h2 class="text-3xl lg:text-5xl font-extrabold uppercase tracking-tighter leading-tight text-slate-900 mb-2">
                    {{ $item->judul_pertanyaan }}
                </h2>
                
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-8 flex items-center gap-2">
                    <span class="w-4 h-[1px] bg-slate-200"></span>
                    {{ $item->contoh_jawaban ?? 'Berikan perspektif jujur Anda' }}
                </p>

                <div class="space-y-8">
                    
                    @if($item->tipe_input == 'radio' || $item->tipe_input == 'checkbox')
                        <div class="grid grid-cols-1 gap-3">
                            @foreach($item->opsi as $opsi)
                                <label class="relative cursor-pointer">
                                    <input type="{{ $item->tipe_input }}" 
                                           name="opsi[{{ $item->id }}]{{ $item->tipe_input == 'checkbox' ? '[]' : '' }}" 
                                           value="{{ $opsi->id }}" 
                                           class="peer hidden custom-option"
                                           {{ $item->tipe_input == 'radio' ? 'required' : '' }}>
                                    <div class="option-card flex items-center p-5 rounded-2xl bg-white border border-gray-100 shadow-sm transition-all duration-300 peer-hover:border-red-200">
                                        <div class="w-5 h-5 rounded-full border-2 border-gray-200 flex items-center justify-center mr-4 transition-all group-hover:border-red-500">
                                            <div class="w-2.5 h-2.5 rounded-full bg-red-600 opacity-0 transition-opacity"></div>
                                        </div>
                                        <span class="text-sm font-bold text-slate-700">{{ $opsi->label }}</span>
                                    </div>
                                    <style>
                                        .custom-option:checked + .option-card div div { opacity: 1; }
                                    </style>
                                </label>
                            @endforeach
                        </div>
                    @endif

                    @if($item->tipe_input == 'text' || $item->dengan_text_box)
                        <div class="relative group">
                            <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-3 ml-1">
                                {{ $item->tipe_input == 'text' ? 'Tulis Jawaban' : 'Keterangan Tambahan (Opsional)' }}
                            </label>
                            <textarea 
                                name="jawaban[{{ $item->id }}]" 
                                class="w-full bg-slate-100/60 rounded-[2rem] p-6 lg:p-8 text-lg text-slate-700 placeholder:text-slate-300 focus:bg-white focus:ring-4 focus:ring-red-50 border-none min-h-[150px] transition-all duration-500 shadow-inner"
                                placeholder="Ketik di sini..."
                                {{ $item->tipe_input == 'text' ? 'required' : '' }}
                            >{{ old('jawaban.'.$item->id) }}</textarea>
                        </div>
                    @endif

                    <div class="flex items-center gap-6 pt-4">
                        <template x-if="step < total">
                            <button type="button" @click="step++" 
                                    class="bg-red-600 text-white px-10 py-5 rounded-full text-[10px] font-black uppercase tracking-[0.3em] hover:bg-red-700 active:scale-95 transition-all shadow-xl shadow-red-600/20">
                                Lanjutkan <i class="fa-solid fa-chevron-right ml-2"></i>
                            </button>
                        </template>

                        <template x-if="step == total">
                            <button type="submit" 
                                    class="bg-slate-900 text-white px-10 py-5 rounded-full text-[10px] font-black uppercase tracking-[0.3em] hover:bg-black active:scale-95 transition-all shadow-xl shadow-slate-900/20">
                                Kirim Jawaban <i class="fa-solid fa-paper-plane ml-2"></i>
                            </button>
                        </template>

                        <template x-if="step > 1">
                            <button type="button" @click="step--" 
                                    class="text-slate-300 text-[10px] font-black uppercase tracking-[0.3em] hover:text-red-600 transition-colors py-5">
                                Kembali
                            </button>
                        </template>
                    </div>

                </div>
            </div>
        </div>

    </div>
    @endforeach
</form>

<script>
    // Autofocus textarea saat step berubah (Opsional untuk UX)
    document.addEventListener('alpine:init', () => {
        Alpine.effect(() => {
            // Logika tambahan jika diperlukan saat step berubah
        })
    })
</script>

</body>
</html>