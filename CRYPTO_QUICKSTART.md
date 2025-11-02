# 🚀 Quick Start - Website Enkripsi & Dekripsi

## ⚡ 3 Langkah Mudah

### 1️⃣ Jalankan Server
```bash
php spark serve
```

### 2️⃣ Buka Browser
```
http://localhost:8080/crypto
```

### 3️⃣ Mulai Enkripsi!
- Masukkan teks
- Masukkan kunci
- Klik "Enkripsi"
- Done! ✅

---

## 📋 Checklist Sebelum Mulai

- ✅ PHP 8.1+ terinstall
- ✅ Composer terinstall
- ✅ Dependencies sudah di-install (`composer install`)
- ✅ Server CodeIgniter berjalan (`php spark serve`)

---

## 🎯 Akses Cepat

### URL Utama
```
http://localhost:8080/crypto
```

### API Endpoints
```
POST http://localhost:8080/crypto/encrypt
POST http://localhost:8080/crypto/decrypt
```

---

## 💡 Contoh Cepat

### Enkripsi
```
Teks: "Hello World"
Kunci: "test123"
→ Klik "Enkripsi"
→ Copy hasil
```

### Dekripsi
```
Teks: (paste hasil enkripsi)
Kunci: "test123"
→ Klik "Dekripsi"
→ Lihat hasil: "Hello World"
```

---

## 🔧 Troubleshooting Cepat

### Server tidak jalan?
```bash
# Cek port 8080 sudah dipakai?
php spark serve --port=8081
```

### Halaman tidak muncul?
```bash
# Clear cache
php spark cache:clear
```

### Error 404?
```bash
# Cek routes
grep -A 3 "Crypto Routes" app/Config/Routes.php
```

---

## 📁 File Penting

```
app/Controllers/Crypto/CryptoController.php  ← Backend
app/Views/crypto/index.php                   ← Frontend
public/assets/css/crypto.css                 ← Styling
app/Config/Routes.php                        ← Routes
```

---

## 🎓 Untuk Tugas Kuliah

### Presentasi 5 Menit:
1. **Demo Enkripsi** (1 menit)
2. **Demo Dekripsi** (1 menit)
3. **Tunjukkan UI/UX** (1 menit)
4. **Jelaskan Keamanan** (1 menit)
5. **Q&A** (1 menit)

### Poin Penting:
- ✅ AES-256-CBC (standar militer)
- ✅ UI/UX modern & responsive
- ✅ Error handling yang baik
- ✅ Copy to clipboard
- ✅ Loading states

---

## 📚 Dokumentasi Lengkap

- **CRYPTO_README.md** - Dokumentasi fitur lengkap
- **CRYPTO_TESTING_GUIDE.md** - Panduan testing detail
- **CRYPTO_EXAMPLES.md** - Contoh penggunaan
- **CRYPTO_SUMMARY.md** - Summary implementasi

---

## 🎉 Selamat Mencoba!

Jika ada pertanyaan, lihat dokumentasi lengkap di file-file di atas.

**Happy Encrypting! 🔐**
