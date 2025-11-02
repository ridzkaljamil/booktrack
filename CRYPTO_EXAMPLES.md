# 💡 Contoh Penggunaan - Website Enkripsi & Dekripsi

## 📝 Contoh Kasus Penggunaan

### Contoh 1: Pesan Rahasia Sederhana

**Skenario**: Anda ingin mengirim pesan rahasia ke teman

**Input Enkripsi:**
```
Teks: Halo, ini adalah pesan rahasia!
Kunci: kuncirahasia123
```

**Output Enkripsi:**
```
Result: U2FsdGVkX1+8xYz... (Base64 encoded)
```

**Input Dekripsi:**
```
Teks: U2FsdGVkX1+8xYz... (hasil enkripsi)
Kunci: kuncirahasia123
```

**Output Dekripsi:**
```
Result: Halo, ini adalah pesan rahasia!
```

---

### Contoh 2: Password atau Kredensial

**Skenario**: Menyimpan password dengan aman

**Input Enkripsi:**
```
Teks: username: admin, password: P@ssw0rd123!
Kunci: masterkey2024
```

**Output Enkripsi:**
```
Result: aGVsbG93b3JsZA... (Base64 encoded)
```

**Kegunaan**: 
- Simpan hasil enkripsi di file atau database
- Hanya yang punya kunci yang bisa membaca

---

### Contoh 3: Informasi Pribadi

**Skenario**: Enkripsi data pribadi

**Input Enkripsi:**
```
Teks: NIK: 1234567890123456
      Nama: John Doe
      Alamat: Jl. Contoh No. 123
Kunci: datapribadi2024
```

**Output Enkripsi:**
```
Result: VGhpcyBpcyBhIHRl... (Base64 encoded)
```

---

### Contoh 4: Pesan Panjang

**Skenario**: Enkripsi dokumen atau artikel

**Input Enkripsi:**
```
Teks: Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
      Sed do eiusmod tempor incididunt ut labore et dolore magna 
      aliqua. Ut enim ad minim veniam, quis nostrud exercitation 
      ullamco laboris nisi ut aliquip ex ea commodo consequat...
      (500+ karakter)
Kunci: dokumenrahasia
```

**Output Enkripsi:**
```
Result: (Teks panjang terenkripsi dengan scrollbar)
```

---

### Contoh 5: Nomor Kartu atau PIN

**Skenario**: Enkripsi informasi sensitif

**Input Enkripsi:**
```
Teks: Kartu Kredit: 1234-5678-9012-3456
      CVV: 123
      Expired: 12/25
Kunci: secure@2024
```

**Output Enkripsi:**
```
Result: (Hasil enkripsi yang aman)
```

---

## 🎯 Use Cases Praktis

### 1. Komunikasi Aman
- Enkripsi pesan sebelum dikirim via email/chat
- Bagikan kunci secara terpisah (telepon, SMS)
- Penerima dekripsi dengan kunci yang sama

### 2. Penyimpanan Data Sensitif
- Enkripsi data sebelum disimpan di cloud
- Enkripsi backup file penting
- Enkripsi catatan pribadi

### 3. Sharing Kredensial
- Bagikan password dengan aman
- Enkripsi API keys
- Enkripsi token akses

### 4. Dokumentasi Rahasia
- Enkripsi dokumen penting
- Enkripsi catatan meeting
- Enkripsi research notes

### 5. Testing & Development
- Enkripsi test data
- Enkripsi configuration files
- Enkripsi environment variables

---

## 🔑 Tips Memilih Kunci yang Kuat

### ✅ Kunci yang Baik:
```
- MySecureP@ssw0rd2024!
- Th1s_Is_A_Str0ng_K3y
- C0mpl3x!K3y#2024
- SecureKey@123!XYZ
```

### ❌ Kunci yang Lemah:
```
- 123456
- password
- qwerty
- admin
```

### 📋 Rekomendasi:
1. **Panjang**: Minimal 12 karakter
2. **Kombinasi**: Huruf besar, kecil, angka, simbol
3. **Unik**: Jangan gunakan kata umum
4. **Random**: Semakin random semakin baik
5. **Memorable**: Tapi tetap kompleks

---

## 🧪 Testing Examples

### Test 1: Basic Encryption
```
Input:
  Teks: "Hello World"
  Kunci: "test123"

Expected Output:
  ✅ Enkripsi berhasil
  ✅ Hasil dalam format Base64
  ✅ Bisa di-copy
```

### Test 2: Decryption Success
```
Input:
  Teks: (hasil enkripsi dari Test 1)
  Kunci: "test123"

Expected Output:
  ✅ Dekripsi berhasil
  ✅ Hasil: "Hello World"
```

### Test 3: Wrong Key
```
Input:
  Teks: (hasil enkripsi dari Test 1)
  Kunci: "wrongkey"

Expected Output:
  ❌ Error: "Kunci dekripsi salah"
```

### Test 4: Empty Input
```
Input:
  Teks: (kosong)
  Kunci: "test123"

Expected Output:
  ❌ Error: "Teks dan kunci harus diisi"
```

### Test 5: Special Characters
```
Input:
  Teks: "!@#$%^&*()_+-=[]{}|;:',.<>?/~`"
  Kunci: "special@123"

Expected Output:
  ✅ Enkripsi berhasil
  ✅ Dekripsi mengembalikan karakter yang sama
```

### Test 6: Unicode Characters
```
Input:
  Teks: "こんにちは 世界 🌍 مرحبا بالعالم"
  Kunci: "unicode123"

Expected Output:
  ✅ Enkripsi berhasil
  ✅ Dekripsi mengembalikan karakter yang sama
```

---

## 📊 Comparison Table

| Fitur | Website Ini | Enkripsi Manual |
|-------|-------------|-----------------|
| Kemudahan | ⭐⭐⭐⭐⭐ | ⭐⭐ |
| Keamanan | ⭐⭐⭐⭐⭐ | ⭐⭐⭐ |
| Kecepatan | ⭐⭐⭐⭐⭐ | ⭐⭐ |
| UI/UX | ⭐⭐⭐⭐⭐ | ⭐ |
| Copy Feature | ✅ | ❌ |
| Responsive | ✅ | ❌ |
| Error Handling | ✅ | ❌ |

---

## 🎓 Untuk Presentasi Tugas Kuliah

### Demo Script:

**1. Pembukaan (30 detik)**
```
"Selamat pagi/siang, saya akan mempresentasikan 
Website Enkripsi & Dekripsi dengan UI/UX yang proporsional."
```

**2. Penjelasan Fitur (1 menit)**
```
"Website ini memiliki 2 fitur utama:
1. Enkripsi - mengamankan teks dengan AES-256-CBC
2. Dekripsi - mengembalikan teks asli dengan kunci yang benar"
```

**3. Demo Enkripsi (1 menit)**
```
- Buka halaman /crypto
- Masukkan teks: "Ini adalah tugas kuliah saya"
- Masukkan kunci: "tugaskuliah2024"
- Klik Enkripsi
- Tunjukkan hasil dan copy button
```

**4. Demo Dekripsi (1 menit)**
```
- Paste hasil enkripsi
- Masukkan kunci yang sama
- Klik Dekripsi
- Tunjukkan hasil yang sama dengan teks asli
```

**5. Demo Error Handling (30 detik)**
```
- Coba dekripsi dengan kunci salah
- Tunjukkan error message yang jelas
```

**6. Tunjukkan Responsive (30 detik)**
```
- Resize browser window
- Tunjukkan tampilan mobile
- Tunjukkan semua elemen tetap accessible
```

**7. Penjelasan Teknis (1 menit)**
```
"Teknologi yang digunakan:
- Backend: PHP dengan CodeIgniter 4
- Enkripsi: AES-256-CBC (standar militer)
- Frontend: Bootstrap 5 + Custom CSS
- UI/UX: Gradient design, animations, responsive"
```

**8. Penutup (30 detik)**
```
"Terima kasih. Ada pertanyaan?"
```

---

## 🎨 Screenshot Descriptions

### 1. Homepage
- Header dengan title dan subtitle
- Dua panel side-by-side (desktop)
- Gradient background
- Info cards di bawah

### 2. Enkripsi Process
- Form terisi dengan teks
- Loading state saat proses
- Alert sukses
- Hasil enkripsi dengan copy button

### 3. Dekripsi Process
- Form terisi dengan teks terenkripsi
- Loading state saat proses
- Alert sukses
- Hasil dekripsi

### 4. Error State
- Alert error dengan pesan jelas
- Form tetap terisi
- User bisa retry

### 5. Mobile View
- Layout stacked vertical
- Full width components
- Touch-friendly buttons
- Semua fitur accessible

---

## 📱 QR Code untuk Demo

Jika ingin membuat QR code untuk akses cepat:

```
URL: http://localhost:8080/crypto
atau
URL: http://[your-ip]:8080/crypto
```

Scan QR code untuk akses dari mobile device!

---

## 🎉 Kesimpulan

Website Enkripsi & Dekripsi ini:
- ✅ Mudah digunakan
- ✅ Aman dengan AES-256-CBC
- ✅ UI/UX yang menarik
- ✅ Responsive di semua device
- ✅ Lengkap dengan dokumentasi
- ✅ Siap untuk presentasi tugas kuliah!

**Selamat mencoba dan semoga sukses! 🚀**
