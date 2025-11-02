# Fitur Enkripsi & Dekripsi

## Deskripsi
Website untuk enkripsi dan dekripsi teks dengan berbagai metode kriptografi yang terintegrasi dalam sistem BookTrack.

## Fitur yang Tersedia

### 1. **Base64 Encoding**
- Encoding sederhana untuk mengkonversi data binary ke format teks
- Cocok untuk transfer data atau penyimpanan sementara
- Dapat di-decode kembali dengan mudah

### 2. **Caesar Cipher**
- Metode enkripsi substitusi klasik
- Menggeser setiap huruf dengan nilai tertentu (1-25)
- Dapat dikustomisasi nilai pergeserannya
- Contoh: A → D (shift 3)

### 3. **ROT13**
- Variasi khusus dari Caesar Cipher dengan shift 13
- Digunakan untuk menyembunyikan teks sederhana
- Enkripsi dan dekripsi menggunakan algoritma yang sama

### 4. **AES-256**
- Enkripsi tingkat militer yang sangat aman
- Menggunakan Advanced Encryption Standard 256-bit
- Direkomendasikan untuk data sensitif
- Memerlukan konfigurasi encryption key di CodeIgniter

## Cara Menggunakan

### Enkripsi:
1. Pilih metode enkripsi yang diinginkan
2. Masukkan teks yang ingin dienkripsi
3. Untuk Caesar Cipher, atur nilai shift (opsional)
4. Klik tombol "Enkripsi Sekarang"
5. Hasil enkripsi akan muncul dan dapat disalin

### Dekripsi:
1. Pilih metode dekripsi yang sama dengan saat enkripsi
2. Masukkan teks terenkripsi
3. Untuk Caesar Cipher, gunakan nilai shift yang sama
4. Klik tombol "Dekripsi Sekarang"
5. Hasil dekripsi akan muncul dan dapat disalin

## Akses Halaman
URL: `/admin/crypto`

Menu tersedia di sidebar bagian **Tools** → **Enkripsi & Dekripsi**

## Teknologi yang Digunakan
- **Backend**: CodeIgniter 4
- **Frontend**: Bootstrap 5, JavaScript (Vanilla)
- **Icons**: Tabler Icons
- **Encryption Library**: CodeIgniter Encryption Service

## Konfigurasi (Untuk AES-256)

Jika menggunakan AES-256, pastikan encryption key sudah dikonfigurasi di file `.env`:

```env
encryption.key = your-encryption-key-here
encryption.driver = OpenSSL
```

Untuk generate encryption key baru:
```bash
php spark key:generate
```

## File yang Dibuat

1. **Controller**: `/app/Controllers/Tools/CryptoController.php`
2. **View**: `/app/Views/tools/crypto/index.php`
3. **Routes**: Ditambahkan di `/app/Config/Routes.php`
4. **Sidebar Menu**: Dimodifikasi di `/app/Views/layouts/sidebar.php`

## UI/UX Features

- **Responsive Design**: Tampilan optimal di desktop dan mobile
- **Interactive Cards**: Hover effects dan animasi smooth
- **Color-coded Methods**: Setiap metode memiliki warna identitas
- **Copy to Clipboard**: Tombol copy untuk hasil enkripsi/dekripsi
- **Real-time Alerts**: Notifikasi sukses/error dengan auto-dismiss
- **Method Badges**: Visual indicator untuk metode yang dipilih
- **Gradient Results**: Hasil ditampilkan dengan background gradient menarik

## Browser Support
- Chrome (recommended)
- Firefox
- Safari
- Edge

## Catatan Keamanan

⚠️ **Penting**:
- Base64 bukan enkripsi yang aman, hanya encoding
- Caesar Cipher dan ROT13 mudah di-crack, gunakan untuk pembelajaran
- AES-256 adalah satu-satunya metode yang aman untuk data sensitif
- Jangan gunakan untuk menyimpan password atau data kritis (gunakan hashing)

## Demo Screenshots

Interface terdiri dari:
- Panel Enkripsi (hijau) di sebelah kiri
- Panel Dekripsi (orange) di sebelah kanan
- Info cards untuk setiap metode di bagian bawah
- Sidebar menu yang mudah diakses

## Dibuat Untuk
Tugas Kuliah - Website Enkripsi & Dekripsi
