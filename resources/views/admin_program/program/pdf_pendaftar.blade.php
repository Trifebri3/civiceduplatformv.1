<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pendaftar {{ $program->nama_program }}</title>
    <style>
        @page { margin: 1cm; }
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            font-size: 11px; 
            color: #1a1a1a; 
            margin: 0; 
            padding: 0;
            line-height: 1.5;
        }
        
        /* Header Section */
        .header { 
            margin-bottom: 40px; 
            border-bottom: 4px solid #7f1d1d; /* Deep Crimson */
            padding-bottom: 20px; 
        }
        .header table { border: none; margin-top: 0; }
        .header td { border: none; padding: 0; vertical-align: top; }
        
        .title-main { 
            font-size: 22px; 
            font-weight: 900; 
            text-transform: uppercase; 
            letter-spacing: -1px;
            color: #000;
            margin: 0;
        }
        .title-sub { 
            font-size: 14px; 
            font-weight: 700; 
            color: #7f1d1d; 
            text-transform: uppercase;
            margin-top: 5px;
        }

        /* Info Badge Style */
        .meta-box {
            background-color: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 4px solid #0f172a; /* Slate 900 */
        }
        .meta-box table { border: none; margin: 0; width: auto; }
        .meta-box td { border: none; padding-right: 30px; font-size: 10px; }
        .label { font-weight: 800; text-transform: uppercase; color: #64748b; font-size: 9px; display: block; }
        .value { font-weight: 700; color: #0f172a; font-size: 11px; }

        /* Main Table Style */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table th { 
            background-color: #0f172a; 
            color: #ffffff; 
            font-size: 9px; 
            font-weight: 900; 
            text-transform: uppercase; 
            letter-spacing: 1px;
            padding: 12px 8px;
            border: 1px solid #0f172a;
        }
        table td { 
            border: 1px solid #e2e8f0; 
            padding: 10px 8px; 
            text-align: left; 
            vertical-align: middle;
        }
        tr:nth-child(even) { background-color: #f1f5f9; }
        
        .name-cell { font-weight: 800; text-transform: uppercase; color: #000; }
        .id-cell { font-family: 'Courier', monospace; font-weight: 700; color: #7f1d1d; }
        
        /* Footer */
        .footer { 
            position: fixed; 
            bottom: -10px; 
            left: 0; 
            width: 100%; 
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
            text-align: left; 
            font-size: 8px; 
            font-weight: 700;
            text-transform: uppercase;
            color: #94a3b8; 
            letter-spacing: 1px;
        }
        .page-number:before { content: "Page " counter(page); }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td width="70%">
                    <h1 class="title-main">Registry Report</h1>
                    <div class="title-sub">{{ $program->nama_program }}</div>
                </td>
                <td width="30%" style="text-align: right;">
                    <div style="font-size: 10px; font-weight: 900; text-transform: uppercase;">
                        Confidential <br>
                        <span style="color: #94a3b8;">Ref: #PRG-{{ str_pad($program->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="meta-box">
        <table>
            <tr>
                <td>
                    <span class="label">Print Timestamp</span>
                    <span class="value">{{ date('d M Y / H:i') }} WIB</span>
                </td>
                <td>
                    <span class="label">Deployment Cluster</span>
                    <span class="value">Production Server</span>
                </td>
                <td>
                    <span class="label">Total Captured Data</span>
                    <span class="value" style="color: #7f1d1d;">{{ $program->registrations->count() }} Registrants</span>
                </td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">#</th>
                <th width="35%">Full Legal Name</th>
                <th width="20%">Identity Number</th>
                <th width="25%">Email Address</th>
                <th width="15%">Entry Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($program->registrations as $index => $reg)
            <tr>
                <td style="text-align: center; color: #94a3b8; font-weight: bold;">{{ $index + 1 }}</td>
                <td><span class="name-cell">{{ $reg->user->name }}</span></td>
                <td><span class="id-cell">{{ $reg->nomor_induk }}</span></td>
                <td>{{ $reg->user->email }}</td>
                <td style="text-align: center; font-weight: bold;">{{ $reg->registered_at->format('d.m.Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <table style="width: 100%; border: none;">
            <tr>
                <td style="border: none; padding: 0;">CIVILIANZ SYSTEM / ENCRYPTED CORE REPORT</td>
                <td style="border: none; padding: 0; text-align: right;" class="page-number"></td>
            </tr>
        </table>
    </div>
</body>
</html>