# Panduan Testing Website Enkripsi & Dekripsi

## Cara Menjalankan Aplikasi

1. Pastikan Anda sudah menginstall dependencies:
   ```bash
   composer install
   ```

2. Jalankan server development CodeIgniter:
   ```bash
   php spark serve
   ```

3. Buka browser dan akses:
   ```
   http://localhost:8080/crypto
   ```

## Fitur yang Diimplementasikan

### 1. Enkripsi Teks
- **Algoritma**: AES-256-CBC (Advanced Encryption Standard)
- **Input**: 
  - Teks yang ingin dienkripsi
  - Kunci enkripsi (password)
- **Output**: Teks terenkripsi dalam format Base64

### 2. Dekripsi Teks
- **Input**:
  - Teks terenkripsi (hasil dari enkripsi)
  - Kunci dekripsi (harus sama dengan kunci enkripsi)
- **Output**: Teks asli yang telah didekripsi

## Skenario Testing

### Test 1: Enkripsi Teks Sederhana
1. Buka halaman `/crypto`
2. Di panel **Enkripsi**:
   - Masukkan teks: `Halo, ini adalah pesan rahasia!`
   - Masukkan kunci: `kuncirahasia123`
   - Klik tombol **Enkripsi**
3. **Expected Result**: 
   - Muncul alert sukses "Teks berhasil dienkripsi!"
   - Hasil enkripsi muncul di bawah form dalam format Base64
   - Tombol copy tersedia untuk menyalin hasil

### Test 2: Dekripsi Teks
1. Copy hasil enkripsi dari Test 1
2. Di panel **Dekripsi**:
   - Paste teks terenkripsi
   - Masukkan kunci yang sama: `kuncirahasia123`
   - Klik tombol **Dekripsi**
3. **Expected Result**:
   - Muncul alert sukses "Teks berhasil didekripsi!"
   - Hasil dekripsi menampilkan teks asli: `Halo, ini adalah pesan rahasia!`

### Test 3: Dekripsi dengan Kunci Salah
1. Gunakan teks terenkripsi dari Test 1
2. Di panel **Dekripsi**:
   - Paste teks terenkripsi
   - Masukkan kunci yang berbeda: `kuncisalah456`
   - Klik tombol **Dekripsi**
3. **Expected Result**:
   - Muncul alert error dengan pesan "Kunci dekripsi salah atau teks terenkripsi tidak valid"

### Test 4: Validasi Input Kosong
1. Di panel **Enkripsi**:
   - Biarkan field kosong
   - Klik tombol **Enkripsi**
2. **Expected Result**:
   - Muncul alert error "Teks dan kunci enkripsi harus diisi!"

### Test 5: Copy to Clipboard
1. Setelah melakukan enkripsi/dekripsi
2. Klik tombol copy (icon copy di sebelah hasil)
3. **Expected Result**:
   - Muncul alert "Teks berhasil disalin ke clipboard!"
   - Teks tersalin ke clipboard (bisa di-paste di tempat lain)

### Test 6: Clear Form
1. Isi form enkripsi atau dekripsi
2. Klik tombol trash (icon tempat sampah)
3. **Expected Result**:
   - Form dikosongkan
   - Hasil enkripsi/dekripsi disembunyikan

### Test 7: Enkripsi Teks Panjang
1. Di panel **Enkripsi**:
   - Masukkan teks panjang (lebih dari 500 karakter)
   - Masukkan kunci
   - Klik **Enkripsi**
2. **Expected Result**:
   - Enkripsi berhasil
   - Hasil ditampilkan dengan scrollbar jika terlalu panjang

### Test 8: Responsive Design
1. Buka halaman di berbagai ukuran layar:
   - Desktop (1920x1080)
   - Tablet (768x1024)
   - Mobile (375x667)
2. **Expected Result**:
   - Layout menyesuaikan dengan baik
   - Semua elemen tetap dapat diakses
   - Tidak ada overflow horizontal

## UI/UX Features

### Visual Design
- ✅ Gradient background yang menarik
- ✅ Card-based layout dengan shadow dan border radius
- ✅ Color scheme konsisten (purple gradient untuk enkripsi, green gradient untuk dekripsi)
- ✅ Icons dari Tabler Icons untuk visual yang lebih baik
- ✅ Hover effects pada buttons
- ✅ Smooth animations (fade in, slide down)

### User Experience
- ✅ Loading state saat proses enkripsi/dekripsi
- ✅ Alert notifications untuk feedback
- ✅ Copy to clipboard functionality
- ✅ Clear form buttons
- ✅ Password input untuk kunci (tersembunyi)
- ✅ Helpful hints di bawah input fields
- ✅ Responsive design untuk semua device

### Information Section
- ✅ 3 info cards menjelaskan keunggulan:
  1. Keamanan Tinggi (AES-256-CBC)
  2. Kunci Pribadi (privacy)
  3. Cepat & Mudah (user-friendly)

## Technical Details

### Controller: `app/Controllers/Crypto/CryptoController.php`
- Method `index()`: Menampilkan halaman crypto
- Method `encrypt()`: Handle enkripsi (POST request)
- Method `decrypt()`: Handle dekripsi (POST request)

### View: `app/Views/crypto/index.php`
- Extends `layouts/home_layout`
- Menggunakan AJAX untuk komunikasi dengan controller
- JavaScript untuk interaktivitas (copy, clear, alerts)

### Styling: `public/assets/css/crypto.css`
- Custom CSS untuk crypto page
- Responsive breakpoints
- Animations dan transitions
- Custom scrollbar styling

### Routes: `app/Config/Routes.php`
```php
$routes->get('crypto', 'Crypto\\CryptoController::index');
$routes->post('crypto/encrypt', 'Crypto\\CryptoController::encrypt');
$routes->post('crypto/decrypt', 'Crypto\\CryptoController::decrypt');
```

## Security Notes

1. **AES-256-CBC**: Algoritma enkripsi yang sangat aman, digunakan oleh militer dan pemerintah
2. **IV (Initialization Vector)**: Setiap enkripsi menggunakan IV random untuk keamanan tambahan
3. **Key Hashing**: Kunci di-hash menggunakan SHA-256 sebelum digunakan
4. **Base64 Encoding**: Hasil enkripsi di-encode ke Base64 untuk kemudahan transfer

## Troubleshooting

### Error: "Kunci dekripsi salah"
- Pastikan menggunakan kunci yang sama persis dengan saat enkripsi
- Kunci bersifat case-sensitive

### Error: "Format teks terenkripsi tidak valid"
- Pastikan teks yang di-paste adalah hasil enkripsi yang valid
- Jangan mengubah atau memotong teks terenkripsi

### Halaman tidak muncul
- Pastikan routes sudah ditambahkan di `app/Config/Routes.php`
- Clear cache CodeIgniter: `php spark cache:clear`

## Kesimpulan

Website Enkripsi & Dekripsi ini menyediakan:
- ✅ Interface yang modern dan user-friendly
- ✅ Enkripsi yang aman menggunakan AES-256-CBC
- ✅ Responsive design untuk semua device
- ✅ Feedback yang jelas untuk setiap aksi
- ✅ Copy to clipboard untuk kemudahan
- ✅ Error handling yang baik

Cocok untuk tugas kuliah dengan UI/UX yang proporsional dan profesional!
