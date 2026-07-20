# Panduan Integrasi Flutter — Zenius E-Learning API

Dokumen ini dibuat untuk mempermudah transisi pengerjaan saat berpindah ke project **Flutter (Mobile App)**. Ini berisi daftar lengkap API Endpoint yang telah dikembangkan di Laravel Backend beserta format request/response-nya.

---

## 1. Konfigurasi Awal
* **Base URL**: `http://<domain-atau-ip-laravel>/api`
* **Headers Default**:
  ```json
  {
    "Accept": "application/json",
    "Content-Type": "application/json",
    "Authorization": "Bearer <token_sanctum_setelah_login>"
  }
  ```

---

## 2. API Endpoints

### A. Autentikasi Siswa
* **Registrasi Akun Baru** (Otomatis mendapatkan role siswa/non-admin)
  * **POST** `/register`
  * **Request Body**:
    ```json
    {
      "name": "Nama Siswa",
      "email": "siswa@example.com",
      "password": "password123",
      "password_confirmation": "password123"
    }
    ```
  * **Response (201)**:
    ```json
    {
      "success": true,
      "token": "1|xxxxxxxxxxxxxxxxxxxxxxxx",
      "user": { "id": 2, "name": "Nama Siswa", "email": "siswa@example.com" }
    }
    ```

* **Login Siswa**
  * **POST** `/login`
  * **Request Body**:
    ```json
    {
      "email": "siswa@example.com",
      "password": "password123"
    }
    ```
  * **Response (200)**:
    ```json
    {
      "success": true,
      "token": "1|xxxxxxxxxxxxxxxxxxxxxxxx",
      "user": { "id": 2, "name": "Nama Siswa", "email": "siswa@example.com" }
    }
    ```

---

### B. Paket Kursus & Hak Akses
* **Ambil Semua Paket Kursus**
  * **GET** `/packages`
  * **Response (200)**: List paket kursus dengan detail harga dan deskripsi.

* **Cek Status Akses Paket** (Apakah siswa sudah bayar & disetujui admin?)
  * **GET** `/access-check?package_id=1`
  * **Response jika belum membeli / belum disetujui**:
    ```json
    {
      "status": "payment_required",
      "message": "Silakan lakukan pembayaran terlebih dahulu."
    }
    ```
  * **Response jika pembayaran sedang diverifikasi**:
    ```json
    {
      "status": "payment_pending",
      "message": "Pembayaran Anda sedang diverifikasi oleh admin."
    }
    ```
  * **Response jika sudah memiliki akses**:
    ```json
    {
      "status": "granted",
      "message": "Akses diberikan."
    }
    ```

---

### C. Pembayaran (Transaksi)
* **Kirim Bukti Pembayaran**
  * **POST** `/payments`
  * **Request Body** (Gunakan Multipart Form jika mengirim gambar):
    ```json
    {
      "package_id": 1,
      "amount": 150000,
      "payment_method": "transfer_bank",
      "proof_image": "file_gambar_bukti_pembayaran"
    }
    ```
  * **Response (201)**: Detail pembayaran yang berhasil disimpan dengan status `pending`.

---

### D. Kuis (Quiz)
* **Ambil Soal Kuis berdasarkan Paket Kursus**
  * **GET** `/packages/{packageId}/quiz`
  * **Response (200)**:
    ```json
    {
      "success": true,
      "data": {
        "id": 1,
        "title": "Ujian Akhir Speak & Shine",
        "description": "Evaluasi kemampuan public speaking dan first impression Anda.",
        "passing_score": 70,
        "questions": [
          {
            "id": 1,
            "question": "Apa kunci utama dalam membangun first impression saat public speaking?",
            "options": {
              "a": "Membaca teks secara lengkap sepanjang waktu",
              "b": "Kontak mata, postur tegak, dan senyuman tulus",
              "c": "Berbicara secepat mungkin agar cepat selesai",
              "d": "Mengabaikan audiens dan fokus pada slide presentasi"
            }
          }
        ]
      }
    }
    ```

* **Kirim Jawaban Kuis (Submit)**
  * **POST** `/quizzes/{quizId}/submit`
  * **Request Body**:
    ```json
    {
      "answers": {
        "1": "b",
        "2": "a",
        "3": "c"
      }
    }
    ```
  * **Response (200)**:
    ```json
    {
      "success": true,
      "data": {
        "attempt_id": 12,
        "score": 100,
        "passed": true,
        "correct": 3,
        "total": 3,
        "passing_score": 70
      },
      "message": "Selamat! Anda lulus quiz!"
    }
    ```

* **Ambil Semua Riwayat Ujian (Attempts) Siswa**
  * **GET** `/attempts`
  * **Response (200)**:
    ```json
    {
      "success": true,
      "data": [
        {
          "id": 12,
          "user_id": 2,
          "quiz_id": 1,
          "score": 100,
          "passed": true,
          "created_at": "2026-07-15T08:37:49.000000Z",
          "quiz": {
            "id": 1,
            "title": "Ujian Akhir Speak & Shine",
            "package": {
              "id": 1,
              "name": "speak-and-shine",
              "display_name": "Speak & Shine"
            }
          }
        }
      ]
    }
    ```

---

## 3. Integrasi Sertifikat Kelulusan di Flutter

Sertifikat menggunakan desain berbasis web (`blade` file) dengan aksen warna premium Zenius (`#0f2f24` dan emas `#b28a30`). **Untuk menampilkannya di Flutter, gunakan Webview.**

### Langkah-langkah di Flutter:
1. Tambahkan package webview pada `pubspec.yaml` Flutter:
   ```yaml
   dependencies:
     webview_flutter: ^4.0.0
   ```
2. Dari data riwayat ujian (endpoint `/attempts`), saring item yang bernilai `"passed": true`.
3. Buat tombol "Lihat Sertifikat" yang akan mengarahkan pengguna ke URL sertifikat dengan format:
   `http://<your-laravel-host>/certificates/{attempt_id}`
4. Muat URL tersebut di dalam widget `WebViewWidget` di Flutter.
5. Halaman web sertifikat tersebut sudah dilengkapi dengan tombol cetak/simpan PDF (`window.print()`) yang ramah printer dalam mode landscape.

### 4. Fitur Download File PDF Langsung (Flutter/Siswa)
Siswa juga dapat langsung mengunduh file PDF fisik dari sertifikat mereka untuk disimpan di perangkat melalui API endpoint:
* **GET** `/api/certificates/{attemptId}/download`

#### Cara Implementasi Unduh PDF di Flutter:
1. Tambahkan package berikut pada `pubspec.yaml` Flutter:
   ```yaml
   dependencies:
     path_provider: ^2.1.0
     dio: ^5.4.0
     open_file: ^3.3.2  # Opsional, untuk langsung membuka file PDF setelah diunduh
   ```
2. Gunakan fungsi Dart berikut untuk mendownload file dan menyimpannya di direktori perangkat:
   ```dart
   import 'dart:io';
   import 'package:dio/dio.dart';
   import 'package:path_provider/path_provider.dart';
   import 'package:open_file/open_file.dart';

   Future<void> downloadCertificatePdf(int attemptId, String userName) async {
     try {
       // 1. Tentukan lokasi penyimpanan lokal
       Directory? appDocDir;
       if (Platform.isAndroid) {
         appDocDir = Directory('/storage/emulated/0/Download');
         if (!await appDocDir.exists()) {
           appDocDir = await getExternalStorageDirectory();
         }
       } else {
         appDocDir = await getApplicationDocumentsDirectory();
       }

       String savePath = "${appDocDir!.path}/Sertifikat_Zenius_${userName.replaceAll(' ', '_')}_$attemptId.pdf";

       // 2. Download File dengan Dio via API Endpoint
       Dio dio = Dio();
       await dio.download(
         "http://<your-laravel-host>/api/certificates/$attemptId/download",
         savePath,
         onReceiveProgress: (received, total) {
           if (total != -1) {
             print("Unduh: ${(received / total * 100).toStringAsFixed(0)}%");
           }
         },
       );

       print("File berhasil disimpan di: $savePath");
       
       // 3. Buka file PDF secara otomatis
       await OpenFile.open(savePath);
     } catch (e) {
       print("Gagal mengunduh sertifikat: $e");
     }
   }
   ```

---
*Dokumen ini diperbarui secara otomatis setelah fitur PDF download & Admin Panel ditambahkan.*
