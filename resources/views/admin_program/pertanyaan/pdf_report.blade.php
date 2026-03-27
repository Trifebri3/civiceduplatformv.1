<!DOCTYPE html>
<html>
<head>
    <title>Laporan Screening - {{ $user->name }}</title>
    <style>
        /* Konfigurasi Halaman */
        @page { 
            margin: 0cm; /* Kita atur margin manual di body untuk header background */
        }
        
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            font-size: 11px; 
            color: #1a1a1a; 
            line-height: 1.6; 
            margin: 0;
            padding: 0;
        }

        /* Dekorasi Header Merah */
        .top-bar {
            background-color: #CC0000;
            height: 8px;
            width: 100%;
        }

        .container {
            padding: 1.5cm 2cm;
        }
        
        /* Header Section */
        .header { 
            margin-bottom: 40px; 
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 20px;
            position: relative;
        }

        .logo-wrapper {
            float: left;
            width: 150px;
        }

        .logo-placeholder {
            /* Placeholder jika logo belum diupload */
            background: #CC0000;
            color: white;
            padding: 10px;
            font-weight: 900;
            text-align: center;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .header-text { 
            float: right;
            text-align: right; 
        }

        .header-text h1 { 
            color: #CC0000; 
            margin: 0; 
            font-size: 26px; 
            font-weight: 900;
            text-transform: uppercase; 
            letter-spacing: -1px; 
        }

        .header-text p { 
            margin: 2px 0 0; 
            font-size: 9px; 
            color: #888; 
            font-weight: bold; 
            text-transform: uppercase; 
            letter-spacing: 2px;
        }

        .clearfix { clear: both; }

        /* User Info Card */
        .user-card { 
            margin-bottom: 35px; 
            background: #f9f9f9; 
            padding: 20px; 
            border-radius: 12px;
            border: 1px solid #eee;
        }

        .user-card table { width: 100%; border-collapse: collapse; }
        .user-card td { padding: 6px 0; vertical-align: top; }
        .label { width: 110px; font-weight: bold; color: #777; text-transform: uppercase; font-size: 8px; letter-spacing: 1px; }
        .value { font-weight: bold; color: #1a1a1a; font-size: 11px; }

        /* Question Content */
        .question-item { margin-bottom: 30px; page-break-inside: avoid; }
        
        .q-number {
            display: inline-block;
            background: #CC0000;
            color: white;
            padding: 2px 8px;
            border-radius: 4px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .q-title { 
            font-weight: 900; 
            font-size: 13px; 
            color: #1a1a1a;
            text-transform: uppercase;
            margin-bottom: 8px;
            display: block;
        }
        
        .story-box { 
            padding: 12px; 
            background: #fffafa;
            border-left: 3px solid #ffcccc;
            margin-bottom: 15px; 
            color: #555; 
            font-style: italic; 
            font-size: 10px; 
        }
        
        /* Answers Styling */
        .answer-label { 
            font-size: 8px; 
            font-weight: 900; 
            color: #bbb; 
            text-transform: uppercase; 
            margin-bottom: 5px;
            letter-spacing: 1px;
        }

        .badge-list { margin-bottom: 10px; }
        .badge { 
            display: inline-block; 
            background: #1a1a1a; 
            color: white; 
            padding: 5px 12px; 
            border-radius: 5px; 
            font-weight: bold; 
            font-size: 10px; 
            margin-right: 4px;
            margin-bottom: 4px;
        }
        
        .essay-box { 
            background: #ffffff; 
            border: 1px solid #e5e5e5; 
            padding: 15px; 
            border-radius: 8px; 
            color: #333; 
            white-space: pre-line;
            font-size: 10.5px;
        }

        /* Footer */
        .footer { 
            position: fixed; 
            bottom: 0.5cm; 
            left: 2cm; 
            right: 2cm; 
            text-align: center; 
            font-size: 8px; 
            color: #aaa; 
            border-top: 1px solid #eee; 
            padding-top: 10px; 
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    <div class="top-bar"></div>

    <div class="container">
        <div class="header">
            <div class="logo-wrapper">
                {{-- Cek apakah logo ada, jika tidak gunakan placeholder --}}
                {{-- Ganti 'path/to/logo.png' dengan path absolut atau base64 logo Anda --}}
                <div class="logo-placeholder">CIVIC EDUCATION</div>
                {{-- <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('img/logo.png'))) }}" width="120"> --}}
            </div>
            
            <div class="header-text">
                <h1>REPORT</h1>
                <p>Onboarding Screening Result</p>
            </div>
            <div class="clearfix"></div>
        </div>

        <div class="user-card">
            <table>
                <tr>
                    <td class="label">Nama Peserta</td>
                    <td class="value">: {{ $user->name }}</td>
                    <td class="label">Nomor Induk</td>
                    <td class="value">: {{ $user->nomor_induk }}</td>
                </tr>
                <tr>
                    <td class="label">Email Address</td>
                    <td class="value">: {{ $user->email }}</td>
                    <td class="label">Timestamp</td>
                    <td class="value">: {{ $user->updated_at->format('d/m/Y - H:i') }} WIB</td>
                </tr>
            </table>
        </div>

        @foreach($jawabans as $index => $item)
        <div class="question-item">
            <span class="q-number">Quest {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
            <span class="q-title">{{ $item->pertanyaan->judul_pertanyaan }}</span>
            
            @if($item->pertanyaan->storytelling)
            <div class="story-box">
                {!! $item->pertanyaan->storytelling !!}
            </div>
            @endif

            <div style="padding-left: 5px;">
                {{-- Opsi Terpilih --}}
                @if($item->opsi_id)
                    <div class="answer-label">Selected Option:</div>
                    <div class="badge-list">
                        @php
                            $selectedLabels = \App\Models\OpsiPertanyaan::whereIn('id', (array)$item->opsi_id)->pluck('label');
                        @endphp
                        @foreach($selectedLabels as $lbl)
                            <span class="badge">{{ $lbl }}</span>
                        @endforeach
                    </div>
                @endif

                {{-- Jawaban Uraian --}}
                @if($item->jawaban)
                    <div class="answer-label">Narrative Answer:</div>
                    <div class="essay-box">
                        {{ $item->jawaban }}
                    </div>
                @endif

                @if(!$item->opsi_id && !$item->jawaban)
                    <div class="essay-box" style="color: #ccc; font-style: italic;">No data submitted.</div>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    <div class="footer">
        Official Document - Generated by Civic Education System on {{ date('d F Y') }}
        <br>Page {PAGENO} / {PAGETOTAL}
    </div>
</body>
</html>