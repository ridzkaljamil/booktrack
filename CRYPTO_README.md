# 🔐 Website Enkripsi & Dekripsi

Website untuk mengenkripsi dan mendekripsi teks menggunakan algoritma AES-256-CBC dengan UI/UX yang modern dan proporsional.

## 📸 Preview

![Crypto Tool](screenshots/crypto-preview.png)

## ✨ Fitur Utama

### 🔒 Enkripsi
- Enkripsi teks menggunakan algoritma **AES-256-CBC**
- Input kunci enkripsi yang aman
- Hasil enkripsi dalam format Base64
- Copy to clipboard dengan satu klik

### 🔓 Dekripsi
- Dekripsi teks terenkripsi
- Validasi kunci dekripsi
- Tampilkan teks asli
- Error handling untuk kunci yang salah

### 🎨 UI/UX Modern
- **Gradient Design**: Background dan button dengan gradient yang menarik
- **Card Layout**: Panel terpisah untuk enkripsi dan dekripsi
- **Responsive**: Tampilan optimal di desktop, tablet, dan mobile
- **Animations**: Smooth transitions dan fade effects
- **Icons**: Tabler Icons untuk visual yang lebih baik
- **Loading States**: Indikator loading saat proses
- **Alerts**: Notifikasi sukses/error yang jelas

### 🛡️ Keamanan
- **AES-256-CBC**: Algoritma enkripsi standar militer
- **Random IV**: Initialization Vector random untuk setiap enkripsi
- **SHA-256 Hashing**: Kunci di-hash sebelum digunakan
- **Client-Side Validation**: Validasi input sebelum dikirim ke server

## 🚀 Cara Menggunakan

### 1. Instalasi
```bash
# Install dependencies
composer install

# Jalankan server
php spark serve
```

### 2. Akses Website
Buka browser dan akses:
```
http://localhost:8080/crypto
```

### 3. Enkripsi Teks
1. Masukkan teks yang ingin dienkripsi
2. Masukkan kunci enkripsi (password)
3. Klik tombol **Enkripsi**
4. Copy hasil enkripsi dengan tombol copy

### 4. Dekripsi Teks
1. Paste teks terenkripsi
2. Masukkan kunci dekripsi (sama dengan kunci enkripsi)
3. Klik tombol **Dekripsi**
4. Lihat hasil dekripsi

## 📁 Struktur File

```
/vercel/sandbox/
├── app/
│   ├── Controllers/
│   │   └── Crypto/
│   │       └── CryptoController.php    # Controller untuk enkripsi/dekripsi
│   ├── Views/
│   │   └── crypto/
│   │       └── index.php               # View halaman crypto
│   └── Config/
│       └── Routes.php                  # Routes configuration
├── public/
│   └── assets/
│       └── css/
│           └── crypto.css              # Custom CSS untuk crypto page
└── CRYPTO_TESTING_GUIDE.md            # Panduan testing lengkap
```

## 🎯 Teknologi yang Digunakan

- **Backend**: PHP 8.1+ dengan CodeIgniter 4
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Styling**: Bootstrap 5 + Custom CSS
- **Icons**: Tabler Icons
- **Enkripsi**: OpenSSL (AES-256-CBC)

## 🔧 API Endpoints

### GET `/crypto`
Menampilkan halaman enkripsi dan dekripsi

### POST `/crypto/encrypt`
Enkripsi teks

**Request Body:**
```json
{
  "text": "Teks yang akan dienkripsi",
  "key": "kunci_enkripsi"
}
```

**Response:**
```json
{
  "success": true,
  "result": "base64_encrypted_text",
  "message": "Teks berhasil dienkripsi!"
}
```

### POST `/crypto/decrypt`
Dekripsi teks

**Request Body:**
```json
{
  "text": "base64_encrypted_text",
  "key": "kunci_dekripsi"
}
```

**Response:**
```json
{
  "success": true,
  "result": "Teks asli",
  "message": "Teks berhasil didekripsi!"
}
```

## 🎨 Design Features

### Color Scheme
- **Primary**: Purple gradient (#667eea → #764ba2)
- **Success**: Green gradient (#11998e → #38ef7d)
- **Background**: Light gradient (#f5f7fa → #c3cfe2)

### Typography
- **Headings**: Bold, gradient text
- **Body**: Clean, readable fonts
- **Monospace**: Untuk hasil enkripsi/dekripsi

### Components
- **Cards**: Rounded corners, shadow effects
- **Buttons**: Gradient backgrounds, hover effects
- **Inputs**: Bordered, focus states
- **Alerts**: Auto-dismiss, slide animations

## 📱 Responsive Breakpoints

- **Desktop**: 1200px+
- **Tablet**: 768px - 1199px
- **Mobile**: < 768px

## 🧪 Testing

Lihat [CRYPTO_TESTING_GUIDE.md](CRYPTO_TESTING_GUIDE.md) untuk panduan testing lengkap.

### Quick Test
```bash
# 1. Jalankan server
php spark serve

# 2. Buka browser
http://localhost:8080/crypto

# 3. Test enkripsi
Teks: "Hello World"
Kunci: "test123"

# 4. Test dekripsi
Gunakan hasil enkripsi dan kunci yang sama
```

## 🔒 Keamanan

### Algoritma AES-256-CBC
- **Key Size**: 256 bits
- **Block Size**: 128 bits
- **Mode**: CBC (Cipher Block Chaining)
- **IV**: Random 16 bytes untuk setiap enkripsi

### Best Practices
- ✅ Kunci di-hash dengan SHA-256
- ✅ IV random untuk setiap enkripsi
- ✅ Base64 encoding untuk hasil
- ✅ Validasi input di client dan server
- ✅ Error handling yang aman

## 💡 Tips Penggunaan

1. **Simpan Kunci**: Pastikan menyimpan kunci enkripsi dengan aman
2. **Kunci yang Kuat**: Gunakan kunci yang panjang dan kompleks
3. **Jangan Share**: Jangan bagikan kunci enkripsi ke orang lain
4. **Backup**: Simpan backup teks terenkripsi dan kunci

## 🐛 Troubleshooting

### Error: "Kunci dekripsi salah"
**Solusi**: Pastikan menggunakan kunci yang sama persis dengan saat enkripsi

### Error: "Format teks terenkripsi tidak valid"
**Solusi**: Pastikan teks yang di-paste adalah hasil enkripsi yang valid dan tidak diubah

### Halaman tidak muncul
**Solusi**: 
- Clear cache: `php spark cache:clear`
- Periksa routes di `app/Config/Routes.php`

## 📝 Lisensi

Project ini dibuat untuk keperluan tugas kuliah.

## 👥 Kontributor

Dibuat dengan ❤️ untuk tugas kuliah

## 📞 Support

Jika ada pertanyaan atau masalah, silakan buat issue atau hubungi developer.

---

**Happy Encrypting! 🔐**
