# Panduan Pembuatan PDF Lokal di Flutter (Client-Side PDF)

Panduan ini ditujukan bagi Developer **Flutter** untuk mengimplementasikan pembuatan sertifikat PDF secara lokal pada aplikasi Mobile. 

Dengan pendekatan ini, Flutter memanggil **API JSON** dari Laravel untuk mengambil data kelulusan, lalu merancang dan menghasilkan dokumen PDF secara instan di dalam HP menggunakan library **`pdf`** dan **`printing`**. Cara ini menjamin tampilan sertifikat di Android & iOS **100% konsisten, tajam, dan tidak bergeser**.

---

## 1. Spesifikasi API Endpoint (Laravel Backend)

Gunakan endpoint berikut untuk mengambil data sertifikat kelulusan dalam format JSON:

* **Method**: `GET`
* **URL**: `http://<your-laravel-host>/api/certificates/{attemptId}/data`
* **Headers**:
  ```json
  {
    "Accept": "application/json",
    "Authorization": "Bearer <token_sanctum_siswa>"
  }
  ```
* **Contoh Response (200 OK)**:
  ```json
  {
    "success": true,
    "data": {
      "attempt_id": 12,
      "user_name": "Luthfi",
      "course_name": "Speak & Shine",
      "score": 100,
      "passed": true,
      "date": "15 July 2026",
      "verification_no": "ZEN-000010"
    }
  }
  ```

---

## 2. Persiapan Dependensi di Flutter

Tambahkan dependensi berikut pada berkas **`pubspec.yaml`** di project Flutter Anda:

```yaml
dependencies:
  flutter:
    sdk: flutter
  http: ^1.1.0          # Untuk memanggil REST API
  path_provider: ^2.1.0 # Untuk menentukan lokasi penyimpanan lokal
  pdf: ^3.10.8          # Core library pembuat PDF
  printing: ^5.11.0     # Untuk preview dan cetak/simpan PDF
```

Jalankan perintah berikut di terminal Flutter Anda:
```bash
flutter pub get
```

---

## 3. Implementasi Model & Service di Flutter

### A. Model Sertifikat (`certificate_model.dart`)
Buat berkas model untuk memparsing JSON response dari API Laravel:

```dart
class CertificateModel {
  final int attemptId;
  final String userName;
  final String courseName;
  final int score;
  final bool passed;
  final String date;
  final String verificationNo;

  CertificateModel({
    required this.attemptId,
    required this.userName,
    required this.courseName,
    required this.score,
    required this.passed,
    required this.date,
    required this.verificationNo,
  });

  factory CertificateModel.fromJson(Map<String, dynamic> json) {
    final data = json['data'] as Map<String, dynamic>;
    return CertificateModel(
      attemptId: data['attempt_id'] as int,
      userName: data['user_name'] as String,
      courseName: data['course_name'] as String,
      score: data['score'] as int,
      passed: data['passed'] as bool,
      date: data['date'] as String,
      verificationNo: data['verification_no'] as String,
    );
  }
}
```

### B. Service API (`certificate_service.dart`)
Buat fungsi untuk memanggil API Laravel:

```dart
import 'dart:convert';
import 'package:http/http.dart' as http;
import 'certificate_model.dart';

class CertificateService {
  static const String baseUrl = "http://<your-laravel-host>/api";

  static Future<CertificateModel?> getCertificateData(int attemptId, String token) async {
    try {
      final response = await http.get(
        Uri.parse('$baseUrl/certificates/$attemptId/data'),
        headers: {
          'Accept': 'application/json',
          'Authorization': 'Bearer $token',
        },
      );

      if (response.statusCode == 200) {
        final decoded = json.decode(response.body) as Map<String, dynamic>;
        if (decoded['success'] == true) {
          return CertificateModel.fromJson(decoded);
        }
      }
    } catch (e) {
      print("Error fetching certificate: $e");
    }
    return null;
  }
}
```

---

## 4. Pembuatan Layout PDF & Cetak di Flutter

Buat fungsi pembantu untuk mendesain layout sertifikat menggunakan syntax **`pdf/widgets.dart`** (berorientasi Landscape A4) dan menampilkannya sebagai berkas siap cetak atau simpan:

```dart
import 'dart:typed_data';
import 'package:flutter/services.dart';
import 'package:pdf/pdf.dart';
import 'package:pdf/widgets.dart' as pw;
import 'package:printing/printing.dart';
import 'certificate_model.dart';

class CertificatePdfGenerator {
  
  static Future<void> generateAndPreview(CertificateModel cert) async {
    final doc = pw.Document();

    // 1. Load Aset Gambar (Tanda Tangan, Medali, & Tekstur Kertas jika ada)
    // Pastikan aset sign.png & medali.png didaftarkan di pubspec.yaml Anda
    final ByteData signData = await rootBundle.load('assets/images/sign.png');
    final Uint8List signBytes = signData.buffer.asUint8List();
    final pw.MemoryImage signImage = pw.MemoryImage(signBytes);

    final ByteData medalData = await rootBundle.load('assets/images/medali.png');
    final Uint8List medalBytes = medalData.buffer.asUint8List();
    final pw.MemoryImage medalImage = pw.MemoryImage(medalBytes);

    // 2. Buat Halaman dengan Desain Landscape A4
    doc.addPage(
      pw.Page(
        pageFormat: PdfPageFormat.a4.copyWith(
          width: 297 * PdfPageFormat.mm,
          height: 210 * PdfPageFormat.mm,
          marginLeft: 0,
          marginTop: 0,
          marginRight: 0,
          marginBottom: 0,
        ),
        build: (pw.Context context) {
          return pw.Container(
            width: double.infinity,
            height: double.infinity,
            decoration: pw.BoxDecoration(
              color: PdfColor.fromHex('#faf7f2'), // Warna latar cream premium
              border: pw.Border.all(
                color: PdfColor.fromHex('#b28a30'), // Border emas luar
                width: 5,
              ),
            ),
            padding: const pw.EdgeInsets.all(24),
            child: pw.Container(
              decoration: pw.BoxDecoration(
                border: pw.Border.all(
                  color: PdfColor.fromHex('#3b0764'), // Border ungu dalam
                  width: 1.5,
                ),
              ),
              padding: const pw.EdgeInsets.symmetric(horizontal: 40, vertical: 24),
              child: pw.Column(
                mainAxisAlignment: pw.MainAxisAlignment.spaceBetween,
                children: [
                  // --- KEPALA SERTIFIKAT ---
                  pw.Column(
                    children: [
                      pw.Text(
                        'SERTIFIKAT KELULUSAN',
                        style: pw.TextStyle(
                          fontSize: 26,
                          fontWeight: pw.FontWeight.bold,
                          color: PdfColor.fromHex('#3b0764'), // Ungu Zenius
                          letterSpacing: 2,
                        ),
                      ),
                      pw.SizedBox(height: 4),
                      pw.Text(
                        'DIBERIKAN KEPADA',
                        style: pw.TextStyle(
                          fontSize: 10,
                          fontWeight: pw.FontWeight.bold,
                          color: PdfColor.fromHex('#b28a30'), // Emas
                          letterSpacing: 1.5,
                        ),
                      ),
                    ],
                  ),

                  // --- NAMA & KURSUS ---
                  pw.Column(
                    children: [
                      pw.Text(
                        cert.userName.toUpperCase(),
                        style: pw.TextStyle(
                          fontSize: 28,
                          fontWeight: pw.FontWeight.bold,
                          color: PdfColor.fromHex('#1a1a1a'),
                        ),
                      ),
                      pw.SizedBox(height: 8),
                      pw.Container(
                        width: 180,
                        height: 1,
                        color: PdfColor.fromHex('#b28a30'),
                      ),
                      pw.SizedBox(height: 8),
                      pw.Text(
                        'Atas keberhasilan menyelesaikan evaluasi kelas',
                        style: pw.TextStyle(
                          fontSize: 10,
                          color: PdfColor.fromHex('#555555'),
                          fontStyle: pw.FontStyle.italic,
                        ),
                      ),
                      pw.SizedBox(height: 6),
                      pw.Text(
                        cert.courseName,
                        style: pw.TextStyle(
                          fontSize: 18,
                          fontWeight: pw.FontWeight.bold,
                          color: PdfColor.fromHex('#3b0764'),
                        ),
                      ),
                    ],
                  ),

                  // --- FOOTER TIGA KOLOM ---
                  pw.Row(
                    mainAxisAlignment: pw.MainAxisAlignment.spaceBetween,
                    cross: pw.CrossAxisAlignment.end,
                    children: [
                      // Kolom Kiri: Nomor Sertifikat
                      pw.Container(
                        width: 150,
                        child: pw.Column(
                          cross: pw.CrossAxisAlignment.start,
                          children: [
                            pw.Text(
                              'NO. VERIFIKASI',
                              style: pw.TextStyle(
                                fontSize: 8,
                                fontWeight: pw.FontWeight.bold,
                                color: PdfColor.fromHex('#888888'),
                              ),
                            ),
                            pw.SizedBox(height: 2),
                            pw.Text(
                              cert.verificationNo,
                              style: pw.TextStyle(
                                fontSize: 10,
                                fontWeight: pw.FontWeight.bold,
                                color: PdfColor.fromHex('#3b0764'),
                              ),
                            ),
                          ],
                        ),
                      ),

                      // Kolom Tengah: Medali Emas
                      pw.Column(
                        children: [
                          pw.Image(
                            medalImage,
                            width: 65,
                            height: 65,
                          ),
                          pw.SizedBox(height: 4),
                          pw.Text(
                            'SECURED & VERIFIED',
                            style: pw.TextStyle(
                              fontSize: 7,
                              fontWeight: pw.FontWeight.bold,
                              color: PdfColor.fromHex('#3b0764'),
                              letterSpacing: 1,
                            ),
                          ),
                        ],
                      ),

                      // Kolom Kanan: Tanda Tangan & Stempel
                      pw.Container(
                        width: 150,
                        child: pw.Column(
                          cross: pw.CrossAxisAlignment.center,
                          children: [
                            pw.Stack(
                              alignment: pw.Alignment.center,
                              children: [
                                // Gambar Tanda Tangan
                                pw.Image(
                                  signImage,
                                  width: 90,
                                  height: 60,
                                ),
                              ],
                            ),
                            pw.Container(
                              width: 120,
                              height: 1,
                              color: PdfColor.fromHex('#b28a30'),
                            ),
                            pw.SizedBox(height: 2),
                            pw.Text(
                              'Zenius Academic Team',
                              style: pw.TextStyle(
                                fontSize: 9,
                                fontWeight: pw.FontWeight.bold,
                                color: PdfColor.fromHex('#3b0764'),
                              ),
                            ),
                            pw.Text(
                              'OTORITAS PENERBIT',
                              style: pw.TextStyle(
                                fontSize: 7,
                                color: PdfColor.fromHex('#888888'),
                                fontWeight: pw.FontWeight.bold,
                              ),
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          );
        },
      ),
    );

    // 3. Tampilkan Dialog Cetak / Simpan PDF
    await Printing.layoutPdf(
      onLayout: (PdfPageFormat format) async => doc.save(),
      name: 'Sertifikat_${cert.userName.replaceAll(' ', '_')}.pdf',
    );
  }
}
```

---

## 5. Alur Navigasi Lengkap di Halaman Flutter

Di halaman riwayat ujian Anda, kaitkan tombol **"Unduh Sertifikat"** dengan pemanggilan service dan generator PDF di atas:

```dart
ElevatedButton(
  onPressed: () async {
    // 1. Dapatkan token otentikasi aktif
    final String? token = AuthService.currentUser?.token;
    
    if (token != null) {
      // Tampilkan loading spinner dialog
      showDialog(
        context: context,
        barrierDismissible: false,
        builder: (c) => const Center(child: CircularProgressIndicator()),
      );

      // 2. Ambil data dari API
      final certData = await CertificateService.getCertificateData(attempt.id, token);
      
      // Tutup loading spinner
      Navigator.of(context).pop();

      if (certData != null) {
        // 3. Generate dan tampilkan PDF
        await CertificatePdfGenerator.generateAndPreview(certData);
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Gagal mengambil data sertifikat.')),
        );
      }
    }
  },
  child: const Text('Unduh Sertifikat (PDF)'),
);
```
