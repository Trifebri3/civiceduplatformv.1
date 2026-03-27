<div class="cover-page">
    <div class="logo-container">
        <div class="logo-placeholder">LOGO</div>
    </div>

    <div class="cover-title">TERM OF REFERENCE</div>
    <div class="cover-subtitle">{{ $template->title }}</div>

    <div class="profile-box">
        <table>
            <tr>
                <td width="35%">NAMA LENGKAP</td>
                <td>: {{ strtoupper($user->name) }}</td>
            </tr>
            <tr>
                <td>NOMOR INDUK</td>
                <td>: {{ $user->nomor_induk ?? '-' }}</td> 
            </tr>
            <tr>
                <td>ASAL INSTANSI</td>
                <td>: {{ $user->asal_instansi ?? 'INSTITUT HIJAU INDONESIA' }}</td>
            </tr>
            <tr>
                <td>LOKASI</td>
                <td>: {{ $user->lokasi ?? 'BANDUNG, JAWA BARAT' }}</td>
            </tr>
        </table>
    </div>

    <div class="location-footer">
        DITERBITKAN PADA: {{ date('d F Y') }}
    </div>
</div>