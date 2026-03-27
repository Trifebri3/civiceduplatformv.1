<x-mail::message>
# Undangan Khusus Fase 2 🚀

Halo **{{ $user->name }}**,

Anda telah terpilih oleh sistem untuk melanjutkan ke **Fase 2 (Program Khusus)** dalam program **{{ $program->nama_program }}**.

Akses ini memberikan Anda fitur tambahan yang tidak dimiliki oleh peserta reguler, termasuk sistem presensi lanjutan dan materi eksklusif.

<x-mail::panel>
Status Akses Anda saat ini: **Tertutup (Gembok)**.
Silahkan klik tombol di bawah untuk membuka akses penuh.
</x-mail::panel>

<x-mail::button :url="route('user.program.index')" color="success">
Buka Gembok Fase 2
</x-mail::button>

*Catatan: Segera klik tombol di atas untuk sinkronisasi data aktivitas Anda.*

Terima kasih,<br>
**Manajemen Platform YOTA**
</x-mail::message>