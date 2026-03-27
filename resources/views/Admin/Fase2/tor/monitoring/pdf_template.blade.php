
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>TOR - {{ $user->name }}</title>
    <style>
        /* Setup Font & Page */
        @page { margin: 2cm; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 11px; line-height: 1.5; color: #1a1a1a; }
        
        /* Header Style */
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 15px; margin-bottom: 25px; }
        .header h1 { margin: 0; font-size: 18px; text-transform: uppercase; letter-spacing: 1px; }
        .header p { margin: 2px 0; color: #555; }
        
        /* Info Participant */
        .info-box { width: 100%; margin-bottom: 20px; background: #f9f9f9; padding: 10px; border: 1px solid #ddd; }
        
        /* Section Style */
        .section { margin-bottom: 30px; }
        .section-title { 
            background: #2d3748; 
            color: #ffffff; 
            padding: 6px 12px; 
            font-weight: bold; 
            text-transform: uppercase; 
            margin-bottom: 10px; 
            font-size: 12px;
        }
        
        /* Content Formatting */
        .content { padding: 0 5px; }
        .content p { margin-bottom: 10px; }
        
        /* Table Style */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; table-layout: fixed; }
        table, th, td { border: 1px solid #333; }
        th { background-color: #edf2f7; padding: 8px; text-align: left; font-size: 10px; text-transform: uppercase; }
        td { padding: 8px; vertical-align: top; word-wrap: break-word; }
        
        /* Image Preview */
        .img-container { text-align: center; margin-top: 10px; }
        .img-preview { max-width: 100%; height: auto; border: 1px solid #ccc; padding: 5px; }

        /* Helpers */
        .italic-muted { color: #999; font-style: italic; }
        .page-break { page-break-after: always; }
    </style>
</head>
<body>

    {{-- Masukkan Cover --}}
    @include('Admin.Fase2.tor.monitoring.pdf_parts.cover')

    {{-- Paksa pindah halaman --}}
    <div class="page-break"></div>

    {{-- Masukkan Isi --}}
    @include('Admin.Fase2.tor.monitoring.pdf_parts.content')

</body>
</html>