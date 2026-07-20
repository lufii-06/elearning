# Alternatif Pendekatan: Sinkronisasi Tampilan Sertifikat di Web dan Flutter

Jika rendering PDF menggunakan server-side **DomPDF** memiliki keterbatasan (karena DomPDF tidak mendukung CSS modern seperti Grid, Flexbox, dan efek blending), ada beberapa pendekatan alternatif yang jauh lebih kompatibel untuk menyamakan hasil tampilan di Web Browser dan Flutter Mobile.

Berikut adalah **3 Alternatif Pendekatan Terbaik** beserta kelebihan, kekurangan, dan cara implementasinya:

---

## Pendekatan 1: Pengunduhan Sertifikat sebagai Gambar (PNG / JPG)
Alih-alih memaksakan format PDF dari server yang sering bergeser, server atau aplikasi Flutter dapat menghasilkan gambar resolusi tinggi (`.png` atau `.jpg`). Format gambar ini sangat kompatibel, mudah dibagikan ke media sosial (WhatsApp, Instagram), dan layout-nya dijamin 100% konsisten.

### Cara Kerja:
1. **Opsi A (Server-Side)**: Laravel menggunakan library headless browser (seperti `spatie/browsershot` atau Puppeteer) untuk mengambil screenshot halaman sertifikat web dan mengembalikannya sebagai file PNG.
2. **Opsi B (Client-Side Flutter)**: Aplikasi Flutter menampilkan halaman Webview sertifikat, lalu mengambil tangkapan layar (screenshot) dari WebView tersebut dan menyimpannya ke galeri HP sebagai gambar.

### Kelebihan:
* Tampilan 100% sama dengan versi Web karena di-render oleh browser engine asli.
* Sangat mudah dibagikan (*sharing-friendly*) oleh siswa ke media sosial.

### Kekurangan:
* Jika menggunakan Opsi A (Server-side), server Laravel harus diinstal Node.js & Headless Chrome/Chromium.

---

## Pendekatan 2: Cetak PDF Menggunakan Engine WebView bawaan OS (Rekomendasi Utama)
Daripada mendownload file biner PDF mentah hasil DomPDF dari backend, Flutter dapat memerintahkan sistem operasi (Android PrintManager / iOS UIPrintInteractionController) untuk mengonversi halaman web sertifikat yang sedang aktif di WebView menjadi dokumen PDF.

### Cara Kerja:
* Halaman sertifikat dimuat di WebView Flutter (menggunakan browser HP internal yang sudah modern).
* Flutter menggunakan package `printing` untuk menangkap kode HTML halaman web sertifikat tersebut dan mengubahnya menjadi berkas cetak PDF dengan orientasi Landscape.

### Kelebihan:
* **Tanpa Setup Server**: Tidak perlu mengubah konfigurasi server Laravel atau menginstal aplikasi tambahan di server.
* **Hasil 100% Identik dengan Web**: Karena dokumen PDF digenerate langsung oleh browser HP (Chromium di Android, WebKit di iOS) yang memahami CSS Grid, Flexbox, dan font kustom.

### Cara Implementasi di Flutter:
1. Tambahkan package `printing` di Flutter:
   ```yaml
   dependencies:
     printing: ^5.11.0
   ```
2. Gunakan fungsi cetak langsung dari dokumen HTML WebView:
   ```dart
   import 'package:printing/printing.dart';
   import 'package:webview_flutter/webview_flutter.dart';

   Future<void> printWebViewToPdf(WebViewController controller) async {
     // Ambil seluruh struktur HTML dari WebView yang sedang aktif
     final String htmlContent = await controller.runJavaScriptReturningResult(
       "document.documentElement.outerHTML"
     ) as String;

     // Bersihkan tanda kutip string hasil eksekusi JS jika ada
     final cleanHtml = htmlContent.replaceAll(RegExp(r'^"|"$'), '').replaceAll(r'\"', '"');

     // Buka dialog cetak OS secara native dengan ukuran landscape
     await Printing.layoutPdf(
       onLayout: (PdfPageFormat format) async => await Printing.convertHtml(
         format: format.copyWith(
           width: 297 * PdfPageFormat.mm,
           height: 210 * PdfPageFormat.mm,
           marginLeft: 0, marginTop: 0, marginRight: 0, marginBottom: 0
         ),
         html: cleanHtml,
       ),
     );
   }
   ```

---

## Pendekatan 3: Pembuatan PDF Secara Lokal (Client-Side) di Flutter
Sistem backend Laravel hanya bertindak sebagai penyedia data mentah (JSON API). Seluruh proses penggambaran tata letak dan ekspor sertifikat ke PDF dilakukan sepenuhnya secara lokal di dalam aplikasi Flutter menggunakan kode Dart.

### Cara Kerja:
1. Laravel menyediakan API Endpoint data sertifikat kelulusan:
   `GET /api/certificates/{attemptId}/data`
   **Response JSON**:
   ```json
   {
     "name": "Luthfi",
     "course_name": "Speak & Shine",
     "score": 100,
     "date": "15 July 2026",
     "verification_no": "ZEN-000010"
   }
   ```
2. Flutter memanggil API tersebut, mengambil datanya, lalu menggambar layout sertifikat menggunakan widget khusus dari package `pdf/widgets.dart` di Flutter.
3. Flutter menyimpan hasilnya sebagai file PDF lokal.

### Kelebihan:
* Proses pembuatan PDF sangat cepat karena tidak membebani server Laravel.
* Tampilan PDF dijamin sama di semua perangkat HP Android dan iOS karena digambar menggunakan engine layout internal Flutter.
* Bisa bekerja 100% offline setelah data JSON berhasil diunduh.

### Kekurangan:
* Developer harus menulis ulang desain sertifikat (border, font, logo, stempel) menggunakan kode Flutter Dart.

---

## Rekomendasi Solusi:
* Jika ingin **cepat, instan, dan tanpa menulis ulang kode desain**, gunakan **Pendekatan 2 (WebView OS Printing)**. Pendekatan ini memanfaatkan mesin render browser bawaan HP sehingga tampilannya akan sama persis dengan web desktop.
* Jika ingin **kinerja offline terbaik dan dokumen PDF berukuran sangat kecil**, gunakan **Pendekatan 3 (Client-side PDF di Flutter)** dengan backend Laravel sebagai penyedia data JSON saja.
