<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat Kelulusan — {{ $attempt->user->name }}</title>
    <style>
        @page {
            size: a4 landscape;
            margin: 0;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            background-color: #fdfbfa;
            margin: 0;
            padding: 0;
            color: #2d3748;
            width: 297mm;
            height: 210mm;
            overflow: hidden;
        }
        .certificate-page {
            width: 297mm;
            height: 210mm;
            position: relative;
            background-color: #fcfaf7;
            page-break-inside: avoid;
        }
        
        /* Premium Background Watermark Logo */
        .watermark {
            position: absolute;
            top: 55mm;
            left: 103mm;
            width: 90mm;
            height: auto;
            opacity: 0.07;
            z-index: 1;
        }

        /* Complex Grid Watermark Security Pattern */
        .watermark-grid {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }
        .watermark-grid table {
            width: 100%;
            height: 100%;
            border-collapse: collapse;
        }
        .watermark-grid td {
            text-align: center;
            vertical-align: middle;
            opacity: 0.035; /* Clearly visible security pattern */
            padding: 5mm;
        }
        .watermark-text-repeat {
            font-size: 7px;
            font-weight: bold;
            color: #3b0764;
            letter-spacing: 2px;
            display: block;
        }
        .watermark-diamond-repeat {
            font-size: 5px;
            color: #b28a30;
            margin-top: 1px;
            display: block;
        }

        /* Frame - Outer purple, inner gold */
        .frame-outer {
            position: absolute;
            top: 8mm;
            left: 8mm;
            width: 265mm; /* 297mm - 16mm (offsets) - 16mm (padding + border) */
            height: 178mm; /* 210mm - 16mm (offsets) - 16mm (padding + border) */
            padding: 4mm;
            border: 4px solid #3b0764; /* Deep Royal Purple */
            background-color: #faf7f2;
            background-image: url('data:image/png;base64,{{ base64_encode(file_get_contents(public_path('cream-paper.png'))) }}');
            background-repeat: repeat;
            box-shadow: inset 0 0 40px rgba(178, 138, 48, 0.05);
        }
        .frame-inner {
            border: 1.5px solid #b28a30; /* Gold */
            width: 251mm; /* 265mm - 8mm (padding) - 6mm (borders) */
            height: 164mm; /* 178mm - 8mm (padding) - 6mm (borders) */
            padding: 3mm;
            position: relative;
            text-align: center;
            background-color: #faf7f2;
            background-image: url('data:image/png;base64,{{ base64_encode(file_get_contents(public_path('cream-paper.png'))) }}');
            background-repeat: repeat;
        }
        
        /* Intricate Corner Ornaments */
        .corner-line {
            position: absolute;
            width: 8mm;
            height: 8mm;
            border-color: #b28a30;
            border-style: solid;
            border-width: 0;
        }
        .ctl { top: 3mm; left: 3mm; border-top-width: 2px; border-left-width: 2px; }
        .ctr { top: 3mm; right: 3mm; border-top-width: 2px; border-right-width: 2px; }
        .cbl { bottom: 3mm; left: 3mm; border-bottom-width: 2px; border-left-width: 2px; }
        .cbr { bottom: 3mm; right: 3mm; border-bottom-width: 2px; border-right-width: 2px; }

        .corner-dot {
            position: absolute;
            width: 2.5mm;
            height: 2.5mm;
            background-color: #3b0764;
            border-radius: 50%;
        }
        .dtl { top: 5mm; left: 5mm; }
        .dtr { top: 5mm; right: 5mm; }
        .dbl { bottom: 5mm; left: 5mm; }
        .dbr { bottom: 5mm; right: 5mm; }

        /* Header Elements */
        .header {
            margin-top: 5mm;
            z-index: 10;
            position: relative;
        }
        .logo-box {
            margin-bottom: 2mm;
            height: 14mm;
        }
        .logo {
            height: 14mm;
        }
        .brand {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 5px;
            color: #3b0764;
            margin: 0;
        }
        .title {
            font-size: 32px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 4px;
            color: #b28a30;
            margin: 3mm 0 1mm 0;
            font-family: 'Georgia', serif;
        }
        
        /* Luxury Divider */
        .divider-wrapper {
            margin: 2mm auto 0 auto;
            width: 80mm;
            height: 4mm;
            position: relative;
            text-align: center;
        }
        .line-left, .line-right {
            position: absolute;
            top: 2mm;
            width: 32mm;
            height: 1px;
            background-color: #b28a30;
        }
        .line-left { left: 0; }
        .line-right { right: 0; }
        .diamond-center {
            display: inline-block;
            width: 4mm;
            height: 4mm;
            background-color: #b28a30;
            transform: rotate(45deg);
            margin-top: 0.3mm;
        }

        /* Recipient Section */
        .given-to {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: #718096;
            margin-top: 5mm;
            margin-bottom: 1mm;
            font-weight: bold;
        }
        .name {
            font-size: 34px;
            font-weight: bold;
            color: #3b0764;
            margin: 2mm 0;
            font-family: 'Georgia', 'Times New Roman', serif;
            font-style: italic;
        }
        .name-underline {
            width: 100mm;
            height: 1px;
            background-color: rgba(178, 138, 48, 0.3);
            margin: 0 auto;
        }

        /* Description & Course Badge */
        .description {
            font-size: 13.5px;
            color: #4a5568;
            margin: 5mm auto 2mm auto;
            max-width: 200mm;
            line-height: 1.6;
            font-family: 'Georgia', serif;
        }
        
        .course-badge {
            display: inline-block;
            background-color: rgba(59, 7, 100, 0.05);
            border: 1px solid rgba(178, 138, 48, 0.3);
            border-radius: 4px;
            padding: 2mm 8mm;
            font-weight: bold;
            font-size: 15px;
            color: #3b0764;
            margin: 2mm 0;
        }
        
        .meta-info {
            font-size: 11px;
            color: #4a5568;
            font-weight: bold;
            margin-top: 1mm;
        }
        
        /* Elegant Footer layout */
        .footer-container {
            position: absolute;
            bottom: 6mm;
            left: 6mm;
            width: 239mm; /* 251mm - 12mm */
            z-index: 10;
        }
        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }
        .footer-col {
            width: 33.33%;
            vertical-align: bottom;
        }
        .cert-no-label {
            font-size: 8px;
            color: #a0aec0;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: bold;
            margin: 0 0 2px 0;
        }
        .cert-no-val {
            font-size: 11px;
            font-weight: bold;
            color: #3b0764;
            letter-spacing: 1px;
            margin: 0;
        }
        .seal-container {
            text-align: center;
            position: relative;
            width: 100%;
            height: 60px;
        }
        
        .seal-ring-1 {
            position: absolute;
            left: 50%;
            top: 50%;
            margin-left: -29px;
            margin-top: -29px;
            width: 58px;
            height: 58px;
            border-radius: 50%;
            border: 1.5px solid #b28a30;
            background-color: transparent;
        }
        .seal-ring-2 {
            position: absolute;
            left: 50%;
            top: 50%;
            margin-left: -26px;
            margin-top: -26px;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            border: 1px dashed #b28a30;
        }
        .seal-ring-3 {
            position: absolute;
            left: 50%;
            top: 50%;
            margin-left: -23px;
            margin-top: -23px;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            border: 1px solid #b28a30;
            background: transparent;
        }
        .seal-ring-4 {
            position: absolute;
            left: 50%;
            top: 50%;
            margin-left: -19px;
            margin-top: -19px;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid rgba(178, 138, 48, 0.4);
        }
        .seal-text {
            position: absolute;
            left: 0;
            top: 50%;
            margin-top: -5px;
            width: 100%;
            text-align: center;
            color: #b28a30;
            font-weight: bold;
            font-size: 8px;
            line-height: 10px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        
        .signature-container {
            text-align: right;
        }
        .signature-name {
            font-family: 'Georgia', 'Times New Roman', serif;
            font-size: 16px;
            font-style: italic;
            color: #3b0764;
            margin: 0 0 2px 0;
            font-weight: bold;
        }
        .signature-line {
            width: 40mm;
            height: 1px;
            background-color: #b28a30;
            margin-left: auto;
            margin-right: 0;
            margin-bottom: 4px;
        }
        .issued-by {
            font-size: 8px;
            color: #a0aec0;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: bold;
            margin: 0;
        }
    </style>
</head>
<body>

    <div class="certificate-page">
        
        <!-- Faint Watermark Logo -->
        @if(file_exists(public_path('image.png')))
            <img class="watermark" src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('image.png'))) }}" alt="Watermark">
        @endif

        <div class="frame-outer">
            <div class="frame-inner">
                
                <!-- Complex Grid Watermark Security Pattern -->
                <div class="watermark-grid">
                    <table>
                        @for ($i = 0; $i < 5; $i++)
                        <tr>
                            @for ($j = 0; $j < 6; $j++)
                            <td>
                                <span class="watermark-text-repeat">ZENIUS</span>
                                <span class="watermark-diamond-repeat">♦</span>
                            </td>
                            @endfor
                        </tr>
                        @endfor
                    </table>
                </div>
                
                <!-- Corner Ornaments (Lines) -->
                <div class="corner-line ctl"></div>
                <div class="corner-line ctr"></div>
                <div class="corner-line cbl"></div>
                <div class="corner-line cbr"></div>

                <!-- Corner Ornaments (Dots) -->
                <div class="corner-dot dtl"></div>
                <div class="corner-dot dtr"></div>
                <div class="corner-dot dbl"></div>
                <div class="corner-dot dbr"></div>
                
                <!-- Header -->
                <div class="header">
                    <div class="logo-box">
                        @if(file_exists(public_path('image.png')))
                            <img class="logo" src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('image.png'))) }}" alt="Logo">
                        @endif
                    </div>
                    <p class="brand">Zenius E-Learning</p>
                    <h1 class="title">Sertifikat Kelulusan</h1>
                    
                    <!-- Luxury Divider -->
                    <div class="divider-wrapper">
                        <div class="line-left"></div>
                        <div class="diamond-center"></div>
                        <div class="line-right"></div>
                    </div>
                </div>

                <!-- Recipient Info -->
                <p class="given-to">Sertifikat ini dengan bangga diberikan kepada</p>
                <h2 class="name">{{ $attempt->user->name }}</h2>
                <div class="name-underline"></div>

                <!-- Accomplishment Description -->
                <p class="description">
                    Atas kelulusan dan pencapaian luar biasa dalam menyelesaikan seluruh rangkaian materi dan ujian kompetensi pada program kursus:
                </p>
                
                <div class="course-badge">
                    {{ $attempt->quiz->package->display_name }}
                </div>
                
                <p class="meta-info">
                    Predikat: Sangat Memuaskan (Skor: {{ $attempt->score }}/100) &nbsp;&nbsp;&bull;&nbsp;&nbsp; Tanggal Kelulusan: {{ $attempt->created_at->format('d F Y') }}
                </p>

                <!-- Footer Signatures & Seal -->
                <div class="footer-container">
                    <table class="footer-table" style="width: 100%;">
                        <tr>
                            <!-- Certificate Number (Left) -->
                            <td style="width: 30%; text-align: left; padding-left: 8mm; vertical-align: bottom; padding-bottom: 2mm;">
                                <p class="cert-no-label">No. Verifikasi</p>
                                <p class="cert-no-val">ZEN-{{ str_pad($attempt->id, 6, '0', STR_PAD_LEFT) }}</p>
                            </td>
                            
                            <!-- Verified Medallion (Center) -->
                            <td style="width: 40%; text-align: center; vertical-align: bottom; padding-bottom: 2mm;">
                                <div style="display: inline-block; text-align: center;">
                                    @if(file_exists(public_path('medali.png')))
                                        <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('medali.png'))) }}" style="height: 100px; width: auto; display: block; margin: 0 auto 6px auto;" />
                                    @endif
                                    <p style="font-size: 8px; color: #3b0764; font-weight: bold; letter-spacing: 1.5px; text-transform: uppercase; margin: 0; font-family: 'Montserrat', sans-serif;">Secured & Verified</p>
                                </div>
                            </td>
                            
                            <!-- Signature & Seal Area (Combined Right) -->
                            <td style="width: 30%; text-align: right; vertical-align: bottom;">
                                <div class="sig-seal-wrapper" style="position: relative; width: 220px; height: 95px; margin-left: auto; margin-right: 8mm; text-align: right;">
                                    <!-- Signature Box -->
                                    <div class="signature-box" style="position: relative; display: inline-block; width: 180px; height: 95px; vertical-align: bottom; text-align: center;">
                                        @if(file_exists(public_path('sign.png')))
                                            <img class="signature-img" src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('sign.png'))) }}" style="position: absolute; top: -65px; left: 10px; height: 140px; z-index: 15;" />
                                        @endif
                                        <div style="position: absolute; bottom: 0; left: 0; width: 100%;">
                                            <div class="signature-line" style="width: 160px; height: 1px; background-color: #b28a30; margin: 0 auto 4px auto;"></div>
                                            <p class="signature-name" style="margin: 0; font-family: 'Georgia', serif; font-size: 14px; font-style: italic; color: #3b0764; font-weight: bold;">Zenius Academic Team</p>
                                            <p class="issued-by" style="margin: 0; font-size: 8px; color: #a0aec0; text-transform: uppercase; letter-spacing: 1.5px; font-weight: bold;">Otoritas Penerbit</p>
                                        </div>
                                    </div>

                                    <!-- Seal Container (Enlarged and shifted to overlap the signature) -->
                                    <div class="seal-container" style="position: absolute; top: -15px; left: 55%; z-index: 10; width: 80px; height: 80px;">
                                        <div class="seal-ring-1" style="width: 80px; height: 80px; margin-left: -40px; margin-top: -40px;"></div>
                                        <div class="seal-ring-2" style="width: 72px; height: 72px; margin-left: -36px; margin-top: -36px;"></div>
                                        <div class="seal-ring-3" style="width: 64px; height: 64px; margin-left: -32px; margin-top: -32px;"></div>
                                        <div class="seal-ring-4" style="width: 54px; height: 54px; margin-left: -27px; margin-top: -27px;"></div>
                                        <div class="seal-text" style="font-size: 10px; line-height: 12px; margin-top: -6px;">ZENIUS</div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
