<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat Kelulusan — {{ $attempt->user->name }}</title>
    <!-- Google Fonts for elegant typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;800&family=Great+Vibes&family=Montserrat:wght@405;600&family=Playfair+Display:ital,wght@0,600;1,400&display=swap" rel="stylesheet">
    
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
        .script-font {
            font-family: 'Great Vibes', cursive;
        }
        
        /* Certificate outer border styling */
        .certificate-border {
            border: 15px double #b28a30;
            background-color: #ffffff;
            position: relative;
        }
        .certificate-inner {
            border: 4px solid #b28a30;
            margin: 5px;
            padding: 40px;
            height: calc(100% - 10px);
        }
        .gold-seal {
            border: 2px dashed #b28a30;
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
    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-4 md:p-8">

    <!-- Action Buttons for user (Print / Save as PDF) -->
    <div class="no-print mb-6 flex gap-3">
        <button onclick="window.print()" class="inline-flex items-center gap-2 bg-[#0f2f24] hover:bg-[#164535] text-white font-bold px-5 py-2.5 rounded-lg shadow transition-all cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0a2.25 2.25 0 01-2.24 2.156H8.58A2.25 2.25 0 016.34 18m11.32-4.171a2.18 2.18 0 00-.72-2.25c-.29-.205-.626-.31-1.004-.31H7.36c-.378 0-.714.105-1.004.31a2.18 2.18 0 00-.72 2.25m12.18 0l-.13-1.897a1.5 1.5 0 00-1.49-1.397H7.13a1.5 1.5 0 00-1.49 1.397l-.13 1.897m12.18 0H5.82"/>
            </svg>
            Cetak / Simpan PDF
        </button>
    </div>

    <!-- Certificate Container -->
    <div class="print-container w-full max-w-4xl bg-white shadow-2xl rounded-lg overflow-hidden transition-all duration-300">
        <div class="certificate-border p-3 m-2">
            <div class="certificate-inner flex flex-col items-center justify-between text-center relative overflow-hidden py-12 px-8">
                
                <!-- Elegant Watermark / Background elements -->
                <div class="absolute top-0 left-0 w-24 h-24 border-t-8 border-l-8 border-[#b28a30]/30 m-4"></div>
                <div class="absolute bottom-0 right-0 w-24 h-24 border-b-8 border-r-8 border-[#b28a30]/30 m-4"></div>
                
                <!-- Certificate Header -->
                <div class="space-y-2 mt-4">
                    <h2 class="serif-title text-[#0f2f24] text-xs font-black uppercase tracking-widest">Zenius E-Learning</h2>
                    <h1 class="serif-title text-[#b28a30] text-4xl md:text-5xl font-extrabold uppercase tracking-wide mt-2">Sertifikat</h1>
                    <div class="w-40 h-1 bg-[#b28a30] mx-auto mt-2"></div>
                </div>

                <!-- Recipient Info -->
                <div class="my-6 space-y-2">
                    <p class="text-xs uppercase tracking-widest font-semibold text-gray-400">Diberikan kepada</p>
                    <p class="script-font text-[#0f2f24] text-5xl md:text-6xl font-bold py-2">{{ $attempt->user->name }}</p>
                    <div class="w-64 h-0.5 bg-[#b28a30]/35 mx-auto"></div>
                </div>

                <!-- Accomplishment Text -->
                <div class="space-y-4 max-w-xl mx-auto">
                    <p class="serif-body text-gray-700 leading-relaxed text-base">
                        Telah berhasil menyelesaikan kursus <strong class="text-gray-900 font-bold">"{{ $attempt->quiz->package->display_name }}"</strong> dengan nilai <strong class="text-[#b28a30]">{{ $attempt->score }}%</strong>
                    </p>
                    <div class="text-xs font-semibold text-gray-500 flex justify-center gap-6 mt-2">
                        <span>Skor: <strong>{{ $attempt->score }}/100</strong></span>
                        <span>•</span>
                        <span>Tanggal: <strong>{{ $attempt->created_at->format('d F Y') }}</strong></span>
                    </div>
                </div>

                <!-- Footer Signatures & Seal -->
                <div class="w-full grid grid-cols-3 items-end mt-12 pt-6 border-t border-gray-100">
                    <!-- Left: No. Sertifikat -->
                    <div class="text-left pl-6">
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">No. Sertifikat</p>
                        <p class="text-xs font-bold text-gray-800 tracking-wide mt-1">
                            ZEN-{{ str_pad($attempt->id, 6, '0', STR_PAD_LEFT) }}
                        </p>
                    </div>

                    <!-- Middle: Decorative Seal -->
                    <div class="flex justify-center">
                        <div class="gold-seal w-16 h-16 rounded-full flex items-center justify-center bg-amber-50">
                            <div class="w-12 h-12 rounded-full bg-[#b28a30]/20 flex items-center justify-center text-[#b28a30] font-black text-xs serif-title">
                                ZEN
                            </div>
                        </div>
                    </div>

                    <!-- Right: Signature -->
                    <div class="text-right pr-6 space-y-1">
                        <p class="script-font text-2xl text-[#0f2f24] pr-2">Zenius Team</p>
                        <div class="w-32 h-0.5 bg-gray-300 ml-auto"></div>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Dikeluarkan oleh Zenius</p>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
