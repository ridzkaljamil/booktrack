<?= $this->extend('layouts/home_layout') ?>

<?= $this->section('head') ?>
<title>Enkripsi & Dekripsi - Crypto Tool</title>
<link rel="stylesheet" href="<?= base_url('assets/css/crypto.css'); ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="crypto-container">
    <!-- Header -->
    <div class="text-center mb-5">
        <h1 class="crypto-title">
            <i class="ti ti-lock"></i>
            Enkripsi & Dekripsi
        </h1>
        <p class="crypto-subtitle">Amankan pesan Anda dengan enkripsi AES-256-CBC</p>
    </div>

    <!-- Alert Container -->
    <div id="alertContainer"></div>

    <div class="row g-4">
        <!-- Enkripsi Section -->
        <div class="col-lg-6">
            <div class="crypto-card">
                <div class="card-header-custom">
                    <i class="ti ti-lock-plus"></i>
                    <h3>Enkripsi</h3>
                </div>
                <div class="card-body-custom">
                    <form id="encryptForm">
                        <div class="mb-3">
                            <label for="encryptText" class="form-label">Teks yang akan dienkripsi</label>
                            <textarea 
                                class="form-control crypto-textarea" 
                                id="encryptText" 
                                name="text" 
                                rows="5" 
                                placeholder="Masukkan teks yang ingin dienkripsi..."
                                required
                            ></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="encryptKey" class="form-label">Kunci Enkripsi</label>
                            <input 
                                type="password" 
                                class="form-control" 
                                id="encryptKey" 
                                name="key" 
                                placeholder="Masukkan kunci enkripsi..."
                                required
                            >
                            <small class="text-muted">Simpan kunci ini untuk dekripsi nanti</small>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1">
                                <i class="ti ti-lock"></i>
                                Enkripsi
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="clearEncrypt()">
                                <i class="ti ti-trash"></i>
                            </button>
                        </div>
                    </form>

                    <!-- Result -->
                    <div id="encryptResult" class="result-container mt-4" style="display: none;">
                        <label class="form-label">Hasil Enkripsi</label>
                        <div class="result-box">
                            <div class="result-text" id="encryptedText"></div>
                            <button class="btn-copy" onclick="copyToClipboard('encryptedText', 'encrypt')">
                                <i class="ti ti-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dekripsi Section -->
        <div class="col-lg-6">
            <div class="crypto-card">
                <div class="card-header-custom">
                    <i class="ti ti-lock-open"></i>
                    <h3>Dekripsi</h3>
                </div>
                <div class="card-body-custom">
                    <form id="decryptForm">
                        <div class="mb-3">
                            <label for="decryptText" class="form-label">Teks terenkripsi</label>
                            <textarea 
                                class="form-control crypto-textarea" 
                                id="decryptText" 
                                name="text" 
                                rows="5" 
                                placeholder="Masukkan teks terenkripsi..."
                                required
                            ></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="decryptKey" class="form-label">Kunci Dekripsi</label>
                            <input 
                                type="password" 
                                class="form-control" 
                                id="decryptKey" 
                                name="key" 
                                placeholder="Masukkan kunci dekripsi..."
                                required
                            >
                            <small class="text-muted">Gunakan kunci yang sama saat enkripsi</small>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success flex-grow-1">
                                <i class="ti ti-lock-open"></i>
                                Dekripsi
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="clearDecrypt()">
                                <i class="ti ti-trash"></i>
                            </button>
                        </div>
                    </form>

                    <!-- Result -->
                    <div id="decryptResult" class="result-container mt-4" style="display: none;">
                        <label class="form-label">Hasil Dekripsi</label>
                        <div class="result-box">
                            <div class="result-text" id="decryptedText"></div>
                            <button class="btn-copy" onclick="copyToClipboard('decryptedText', 'decrypt')">
                                <i class="ti ti-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Section -->
    <div class="info-section mt-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="info-card">
                    <i class="ti ti-shield-check"></i>
                    <h5>Keamanan Tinggi</h5>
                    <p>Menggunakan algoritma AES-256-CBC yang sangat aman</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card">
                    <i class="ti ti-key"></i>
                    <h5>Kunci Pribadi</h5>
                    <p>Hanya Anda yang memiliki kunci enkripsi dan dekripsi</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card">
                    <i class="ti ti-bolt"></i>
                    <h5>Cepat & Mudah</h5>
                    <p>Proses enkripsi dan dekripsi dalam hitungan detik</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Encrypt Form Handler
    document.getElementById('encryptForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        // Loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengenkripsi...';
        
        try {
            const response = await fetch('<?= base_url('crypto/encrypt') ?>', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                document.getElementById('encryptedText').textContent = data.result;
                document.getElementById('encryptResult').style.display = 'block';
                showAlert(data.message, 'success');
            } else {
                showAlert(data.message, 'danger');
            }
        } catch (error) {
            showAlert('Terjadi kesalahan: ' + error.message, 'danger');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    });

    // Decrypt Form Handler
    document.getElementById('decryptForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        // Loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mendekripsi...';
        
        try {
            const response = await fetch('<?= base_url('crypto/decrypt') ?>', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                document.getElementById('decryptedText').textContent = data.result;
                document.getElementById('decryptResult').style.display = 'block';
                showAlert(data.message, 'success');
            } else {
                showAlert(data.message, 'danger');
            }
        } catch (error) {
            showAlert('Terjadi kesalahan: ' + error.message, 'danger');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    });

    // Copy to Clipboard
    function copyToClipboard(elementId, type) {
        const text = document.getElementById(elementId).textContent;
        navigator.clipboard.writeText(text).then(() => {
            showAlert('Teks berhasil disalin ke clipboard!', 'info');
        }).catch(err => {
            showAlert('Gagal menyalin teks', 'danger');
        });
    }

    // Clear Functions
    function clearEncrypt() {
        document.getElementById('encryptForm').reset();
        document.getElementById('encryptResult').style.display = 'none';
    }

    function clearDecrypt() {
        document.getElementById('decryptForm').reset();
        document.getElementById('decryptResult').style.display = 'none';
    }

    // Show Alert
    function showAlert(message, type) {
        const alertContainer = document.getElementById('alertContainer');
        const alert = document.createElement('div');
        alert.className = `alert alert-${type} alert-dismissible fade show`;
        alert.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        alertContainer.appendChild(alert);
        
        // Auto dismiss after 5 seconds
        setTimeout(() => {
            alert.classList.remove('show');
            setTimeout(() => alert.remove(), 150);
        }, 5000);
    }
</script>
<?= $this->endSection() ?>
