<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat Kelulusan — {{ $attempt->user->name }}</title>
    <!-- Google Fonts for elegant typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;800&family=Montserrat:wght@400;600;800&family=Playfair+Display:ital,wght@0,600;1,400&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #f7f5eb;
            font-family: 'Montserrat', sans-serif;
        }
        .serif-title {
            font-family: 'Cinzel', serif;
        }
        .serif-body {
            font-family: 'Playfair Display', serif;
        }
        
        /* Certificate double frame styling */
        .frame-outer {
            border: 4px solid #3b0764; /* Deep Royal Purple */
            background-color: #faf7f2;
            background-image: url('{{ asset('cream-paper.png') }}');
            background-repeat: repeat;
            position: relative;
            box-shadow: inset 0 0 50px rgba(178, 138, 48, 0.08);
        }
        .frame-inner {
            border: 1.5px solid #b28a30; /* Gold */
            margin: 4px;
            padding: 48px;
            position: relative;
            text-align: center;
            background-color: #faf7f2;
            background-image: url('{{ asset('cream-paper.png') }}');
            background-repeat: repeat;
        }

        /* Printable area customization */
        @media print {
            body {
                background-color: #ffffff;
                margin: 0;
                padding: 0;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print {
                display: none !important;
            }
            .print-container {
                width: 100%;
                max-width: 100%;
                padding: 0;
                margin: 0;
                box-shadow: none;
                border-radius: 0;
            }
            @page {
                size: landscape;
                margin: 0.5cm;
            }
        }
        
        /* Realistic Embossed Gold Seal Styles */
        .seal-container {
            text-align: center;
            position: relative;
            width: 100%;
            height: 64px;
        }
        .seal-ring-1 {
            position: absolute;
            left: 50%;
            top: 50%;
            margin-left: -32px;
            margin-top: -32px;
            width: 64px;
            height: 64px;
            border-radius: 50%;
            border: 1.5px solid #b28a30;
            background-color: transparent;
        }
        .seal-ring-2 {
            position: absolute;
            left: 50%;
            top: 50%;
            margin-left: -28px;
            margin-top: -28px;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            border: 1px dashed #b28a30;
        }
        .seal-ring-3 {
            position: absolute;
            left: 50%;
            top: 50%;
            margin-left: -24px;
            margin-top: -24px;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 1px solid #b28a30;
            background: transparent;
        }
        .seal-ring-4 {
            position: absolute;
            left: 50%;
            top: 50%;
            margin-left: -20px;
            margin-top: -20px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid rgba(178, 138, 48, 0.4);
        }
        .seal-text {
            position: absolute;
            left: 0;
            top: 50%;
            margin-top: -6px;
            width: 100%;
            text-align: center;
            color: #b28a30;
            font-weight: bold;
            font-size: 8px;
            line-height: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-4 md:p-8">

    <!-- Action Buttons for user (Print / Save as PDF) -->
    <div class="no-print mb-6 flex gap-3">
        <button onclick="window.print()" class="inline-flex items-center gap-2 bg-[#7B2FBE] hover:bg-[#6624a3] text-white font-bold px-5 py-2.5 rounded-lg shadow transition-all cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0a2.25 2.25 0 01-2.24 2.156H8.58A2.25 2.25 0 016.34 18m11.32-4.171a2.18 2.18 0 00-.72-2.25c-.29-.205-.626-.31-1.004-.31H7.36c-.378 0-.714.105-1.004.31a2.18 2.18 0 00-.72 2.25m12.18 0l-.13-1.897a1.5 1.5 0 00-1.49-1.397H7.13a1.5 1.5 0 00-1.49 1.397l-.13 1.897m12.18 0H5.82"/>
            </svg>
            Cetak / Simpan PDF
        </button>
    </div>

    <!-- Certificate Container -->
    <div class="print-container w-full max-w-4xl bg-white shadow-2xl rounded-lg overflow-hidden transition-all duration-300">
        <div class="frame-outer p-2 m-2">
            <div class="frame-inner flex flex-col items-center justify-between text-center relative overflow-hidden py-12 px-8">
                
                <!-- Elegant Watermark background element -->
                @if(file_exists(public_path('image.png')))
                    <img class="absolute top-[25%] left-[37.5%] w-1/4 h-auto opacity-[0.08] pointer-events-none select-none z-0" src="{{ asset('image.png') }}" alt="Watermark">
                @endif
                
                <!-- Complex Grid Watermark Security Pattern -->
                <div class="absolute inset-0 z-0 pointer-events-none select-none overflow-hidden grid grid-cols-6 grid-rows-5 gap-4 p-8">
                    @for ($i = 0; $i < 30; $i++)
                        <div class="flex flex-col items-center justify-center opacity-[0.035]">
                            <span class="text-[8px] font-bold text-[#3b0764] tracking-widest uppercase">ZENIUS</span>
                            <span class="text-[6px] text-[#b28a30] mt-0.5">♦</span>
                        </div>
                    @endfor
                </div>
                
                <!-- Corner Ornaments (Lines) -->
                <div class="absolute top-2 left-2 w-8 h-8 border-t-2 border-l-2 border-[#b28a30]"></div>
                <div class="absolute top-2 right-2 w-8 h-8 border-t-2 border-r-2 border-[#b28a30]"></div>
                <div class="absolute bottom-2 left-2 w-8 h-8 border-b-2 border-l-2 border-[#b28a30]"></div>
                <div class="absolute bottom-2 right-2 w-8 h-8 border-b-2 border-r-2 border-[#b28a30]"></div>

                <!-- Corner Ornaments (Dots) -->
                <div class="absolute top-3.5 left-3.5 w-2 h-2 bg-[#3b0764] rounded-full"></div>
                <div class="absolute top-3.5 right-3.5 w-2 h-2 bg-[#3b0764] rounded-full"></div>
                <div class="absolute bottom-3.5 left-3.5 w-2 h-2 bg-[#3b0764] rounded-full"></div>
                <div class="absolute bottom-3.5 right-3.5 w-2 h-2 bg-[#3b0764] rounded-full"></div>
                
                <!-- Certificate Header -->
                <div class="flex flex-col items-center space-y-2 mt-4 z-10">
                    <!-- Logo -->
                    <div class="logo-container mb-1">
                        <img src="{{ asset('image.png') }}" class="h-16 mx-auto" alt="Zenius Logo">
                    </div>
                    <h2 class="serif-title text-[#3b0764] text-xs font-bold uppercase tracking-[0.3em]">Zenius E-Learning</h2>
                    <h1 class="serif-title text-[#b28a30] text-4xl md:text-5xl font-extrabold uppercase tracking-widest mt-3">Sertifikat Kelulusan</h1>
                    
                    <!-- Luxury Divider -->
                    <div class="flex items-center justify-center w-72 h-4 my-2">
                        <div class="w-24 h-[1px] bg-[#b28a30]"></div>
                        <div class="w-3.5 h-3.5 bg-[#b28a30] rotate-45 mx-2"></div>
                        <div class="w-24 h-[1px] bg-[#b28a30]"></div>
                    </div>
                </div>

                <!-- Recipient Info -->
                <div class="my-6 space-y-2 z-10">
                    <p class="text-xs uppercase tracking-[0.25em] font-semibold text-gray-400">Sertifikat ini dengan bangga diberikan kepada</p>
                    <p class="serif-body text-[#3b0764] text-4xl md:text-5xl font-bold italic py-2">{{ $attempt->user->name }}</p>
                    <div class="w-80 h-[1px] bg-[#b28a30]/30 mx-auto"></div>
                </div>

                <!-- Accomplishment Text -->
                <div class="space-y-4 max-w-2xl mx-auto z-10">
                    <p class="serif-body text-gray-600 leading-relaxed text-base">
                        Atas kelulusan dan pencapaian luar biasa dalam menyelesaikan seluruh rangkaian materi dan ujian kompetensi pada program kursus:
                    </p>
                    
                    <!-- Course Badge -->
                    <div class="inline-block bg-[#3b0764]/5 border border-[#b28a30]/35 rounded px-6 py-2 my-2">
                        <span class="font-bold text-lg text-[#3b0764]">"{{ $attempt->quiz->package->display_name }}"</span>
                    </div>

                    <div class="text-xs font-semibold text-gray-500 flex justify-center gap-6 mt-3">
                        <span>Predikat: <strong>Sangat Memuaskan (Skor: {{ $attempt->score }}/100)</strong></span>
                        <span>•</span>
                        <span>Tanggal Kelulusan: <strong>{{ $attempt->created_at->format('d F Y') }}</strong></span>
                    </div>
                </div>

                <!-- Footer Signatures & Seal -->
                <div class="w-full grid grid-cols-3 items-end mt-12 pt-6 border-t border-gray-100 z-10">
                    <!-- Left: No. Sertifikat -->
                    <div class="text-left pl-6">
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-[0.15em]">No. Verifikasi</p>
                        <p class="text-xs font-bold text-[#3b0764] tracking-wide mt-1">
                            ZEN-{{ str_pad($attempt->id, 6, '0', STR_PAD_LEFT) }}
                        </p>
                    </div>

                    <!-- Middle: Verified Medallion -->
                    <div class="flex justify-center pb-2">
                        <div class="text-center">
                            @if(file_exists(public_path('medali.png')))
                                <img src="{{ asset('medali.png') }}" class="h-[100px] w-auto mx-auto mb-[6px] block" alt="Medal" />
                            @endif
                            <p class="text-[8px] text-[#3b0764] font-bold tracking-[0.15em] uppercase m-0">Secured & Verified</p>
                        </div>
                    </div>

                    <!-- Right: Signature & Seal Area (Combined Right) -->
                    <div class="flex justify-end items-end pr-6">
                        <div class="relative w-[220px] h-[95px] text-right">
                            <!-- Signature Box -->
                            <div class="relative inline-block w-[180px] h-[95px] vertical-align-bottom">
                                @if(file_exists(public_path('sign.png')))
                                    <img class="absolute -top-[65px] left-[10px] h-[140px] z-20 pointer-events-none select-none" src="{{ asset('sign.png') }}" alt="Signature">
                                @endif
                                <div class="absolute bottom-0 left-0 w-full">
                                    <div class="w-[160px] h-[1px] bg-[#b28a30] mx-auto mb-1"></div>
                                    <p class="serif-body text-sm font-bold italic text-[#3b0764] m-0">Zenius Academic Team</p>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-[0.15em] m-0">Otoritas Penerbit</p>
                                </div>
                            </div>

                            <!-- Seal Container (Enlarged and shifted to overlap the signature) -->
                            <div class="seal-container absolute top-[-15px] left-[55%] z-10 w-[80px] h-[80px]">
                                <div class="seal-ring-1" style="width: 80px; height: 80px; margin-left: -40px; margin-top: -40px;"></div>
                                <div class="seal-ring-2" style="width: 72px; height: 72px; margin-left: -36px; margin-top: -36px;"></div>
                                <div class="seal-ring-3" style="width: 64px; height: 64px; margin-left: -32px; margin-top: -32px;"></div>
                                <div class="seal-ring-4" style="width: 54px; height: 54px; margin-left: -27px; margin-top: -27px;"></div>
                                <div class="seal-text" style="font-size: 10px; line-height: 12px; margin-top: -6px;">ZENIUS</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
