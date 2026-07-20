# Panduan Resolusi Perbedaan Hasil Cetak/Download PDF (Web vs Flutter)

Dokumen ini menjelaskan **mengapa** hasil unduh/cetak PDF di Web Browser Desktop berbeda dengan hasil unduhan di aplikasi Flutter Mobile, serta memberikan **panduan solusi** untuk menyamakan tampilannya agar presisi dan profesional di kedua platform.

---

## 1. Penyebab Utama Perbedaan (Root Cause)

Perbedaan ini terjadi karena **Engine Rendering** yang digunakan untuk membuat PDF di Web dan Flutter berbeda secara arsitektur:

| Kategori | Di Web Browser (Chrome/Edge/Safari) | Di Flutter Mobile (via API `/download`) |
| :--- | :--- | :--- |
| **Engine Rendering** | **Blink / WebKit (Browser Engine Resmi)** | **DomPDF (PHP HTML-to-PDF Library)** |
| **Sifat Rendering** | Client-Side (Proses dilakukan oleh browser pengguna) | Server-Side (Proses dilakukan di backend Laravel) |
| **Dukungan CSS** | Sangat Lengkap (Mendukung CSS Grid, Flexbox, Filter, Transform, Web Fonts, dll.) | Sangat Terbatas (Hanya mendukung tabel HTML tradisional, CSS 2.1, posisi absolut terbatas) |
| **Hasil Layout** | Mengikuti desain responsive web dengan presisi tinggi. | Rentan bergeser atau pecah jika menggunakan properti CSS modern. |

### Mengapa Hasil di Web Terlihat Sempurna?
Saat Anda membuka sertifikat di web dan menekan tombol cetak (`window.print()`), browser desktop menggunakan mesin render internalnya (seperti Blink milik Google Chrome) yang sangat modern. Mesin ini memahami CSS Grid, Flexbox, efek transparansi penuh, dan font web secara sempurna untuk menghasilkan berkas PDF.

### Mengapa Hasil Unduhan di Flutter/Backend Awalnya Berbeda?
Backend Laravel menggunakan package **DomPDF** (`barryvdh/laravel-dompdf`) untuk merubah HTML menjadi PDF. DomPDF **tidak memiliki engine browser**. Ia membaca baris kode HTML/CSS secara sekuensial dan mencoba menggambarnya secara manual. DomPDF memiliki keterbatasan:
* **TIDAK MENDUKUNG** Flexbox (`display: flex`, `justify-between`, `items-center`).
* **TIDAK MENDUKUNG** CSS Grid (`display: grid`, `grid-cols-3`).
* **TIDAK MENDUKUNG** Transformasi CSS (`transform: translate(-50%, -50%)`).
* **TIDAK MENDUKUNG** Unit ukuran viewport (`vh`, `vw`, `vmin`).

---

## 2. Solusi yang Telah Kita Terapkan

Untuk memastikan hasil cetak PDF dari server (DomPDF) tetap rapi dan menyerupai versi web browser, kita telah menerapkan beberapa strategi khusus pada file `show_pdf.blade.php`:

1. **Menggunakan Tabel untuk Layout (Table-Based Layout)**:
   * Menggantikan struktur Flexbox dan Grid dengan elemen `<table>`, `<tr>`, dan `<td>` dengan persentase lebar (`width: 30%`, `width: 40%`) karena tabel adalah elemen yang paling stabil dibaca oleh DomPDF.
2. **Posisi Absolut Manual**:
   * Penempatan stempel dan tanda tangan yang saling menumpuk diselesaikan menggunakan koordinat `position: absolute` dengan offset `top` dan `left` manual (dalam unit `px` atau `mm`), bukan menggunakan persentase dinamis atau flexbox.
3. **Penyematan Gambar Secara Offline (Base64 Encoding)**:
   * Seluruh aset gambar seperti tanda tangan (`sign.png`), medali emas (`medali.png`), dan tekstur kertas (`cream-paper.png`) diubah menjadi string **Base64** secara dinamis di server agar DomPDF tidak perlu melakukan request HTTP eksternal yang lambat dan rentan gagal memuat gambar.

---

## 3. Cara Memperbaiki / Menyamakan di Sisi Flutter WebView

Jika tombol di aplikasi Flutter Anda memicu download dengan memanggil API `/download` secara langsung (menghasilkan cetakan DomPDF) sementara Anda ingin hasil cetak yang **sama persis 100% seperti rendering web**, Anda dapat menggunakan salah satu metode di bawah ini:

### METODE A: Memicu Cetak Bawaan OS Melalui WebView (Sangat Direkomendasikan)
Daripada mendownload file biner PDF mentah dari Laravel, Anda dapat menggunakan kemampuan cetak bawaan WebView Android/iOS. Ini akan merender halaman HTML sertifikat (`/certificates/{id}`) menggunakan engine browser seluler internal HP yang modern (Blink/WebKit), menghasilkan PDF yang 100% identik dengan web desktop.

#### Implementasi di Flutter (`sertifikat_webview_page.dart`):
Gunakan package popular **`printing`** bersama dengan controller WebView untuk mencetak halaman HTML langsung ke PDF:

1. Tambahkan package pada `pubspec.yaml`:
   ```yaml
   dependencies:
     printing: ^5.11.0
   ```

2. Buat fungsi cetak di halaman WebView Flutter Anda:
   ```dart
   import 'package:printing/printing.dart';
   import 'package:webview_flutter/webview_flutter.dart';

   // Di dalam State class Anda:
   Future<void> _printCertificateFromWebView() async {
     final String url = await _controller.currentUrl() ?? "";
     if (url.isNotEmpty) {
       // Membuka dialog cetak sistem operasi (Android/iOS)
       // Ini akan memicu render halaman web dan mencetaknya sebagai dokumen landscape PDF resmi
       await Printing.layoutPdf(
         onLayout: (PdfPageFormat format) async => await Printing.convertHtml(
           format: format.copyWith(
             width: 297 * PdfPageFormat.mm,
             height: 210 * PdfPageFormat.mm,
             marginLeft: 0,
             marginTop: 0,
             marginRight: 0,
             marginBottom: 0,
           ),
           html: await _controller.runJavaScriptReturningResult("document.documentElement.outerHTML") as String,
         ),
       );
     }
   }
   ```

3. Ganti tombol cetak WebView Anda untuk memanggil fungsi di atas:
   ```dart
   floatingActionButton: FloatingActionButton.extended(
     onPressed: _printCertificateFromWebView,
     backgroundColor: const Color(0xFFb28a30),
     icon: const Icon(Icons.picture_as_pdf_rounded),
     label: const Text('Simpan Ke PDF (Kualitas Web)'),
   )
   ```

---

### METODE B: Sinkronisasi Kode Template
Jika Anda tetap ingin menggunakan download backend (Metode Offline / Server-side PDF), pastikan Anda **selalu menyalin perubahan tata letak** dari file web ke file PDF:
* Jika mengubah tata letak footer di `show.blade.php`, sesuaikan juga di `show_pdf.blade.php`.
* Pastikan semua gambar kustom menggunakan pengecekan file seperti `@if(file_exists(public_path('medali.png')))` dan di-encode ke Base64 menggunakan helper PHP agar tidak blank saat dirender oleh server Laravel.
