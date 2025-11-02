<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('head') ?>
<title>Enkripsi & Dekripsi - BookTrack</title>
<style>
  .crypto-card {
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
    transition: all 0.3s ease;
  }

  .crypto-card:hover {
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
  }

  .method-badge {
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    border: 2px solid transparent;
  }

  .method-badge:hover {
    transform: scale(1.05);
  }

  .method-badge.active {
    border-color: #5D87FF;
    background-color: #5D87FF !important;
    color: white !important;
  }

  .result-box {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    padding: 24px;
    color: white;
    min-height: 150px;
    word-wrap: break-word;
    position: relative;
    overflow: hidden;
  }

  .result-box::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.05);
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .result-box:hover::before {
    opacity: 1;
  }

  .copy-btn {
    position: absolute;
    top: 12px;
    right: 12px;
    background: rgba(255, 255, 255, 0.2);
    border: none;
    color: white;
    padding: 8px 12px;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s ease;
  }

  .copy-btn:hover {
    background: rgba(255, 255, 255, 0.3);
  }

  .input-area {
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    transition: all 0.3s ease;
  }

  .input-area:focus {
    border-color: #5D87FF;
    box-shadow: 0 0 0 0.2rem rgba(93, 135, 255, 0.15);
  }

  .action-btn {
    padding: 12px 32px;
    font-size: 1rem;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s ease;
  }

  .action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
  }

  .info-badge {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
  }

  .shift-input {
    max-width: 100px;
    border: 2px solid #e0e0e0;
    border-radius: 6px;
    padding: 8px;
    transition: all 0.3s ease;
  }

  .shift-input:focus {
    border-color: #5D87FF;
    outline: none;
  }

  .tab-content {
    animation: fadeIn 0.4s ease;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .icon-box {
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 24px;
    margin-bottom: 12px;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
  <!-- Header -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <h2 class="mb-2 fw-bold">
            <i class="ti ti-lock text-primary"></i> Enkripsi & Dekripsi
          </h2>
          <p class="text-muted mb-0">Tools untuk mengenkripsi dan mendekripsi teks dengan berbagai metode</p>
        </div>
        <div>
          <span class="info-badge">
            <i class="ti ti-shield-check"></i> Secure
          </span>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <div class="row">
    <!-- Enkripsi Section -->
    <div class="col-lg-6 mb-4">
      <div class="card crypto-card h-100">
        <div class="card-body">
          <div class="d-flex align-items-center mb-4">
            <div class="icon-box bg-success-subtle text-success">
              <i class="ti ti-lock"></i>
            </div>
            <div class="ms-3">
              <h4 class="mb-1 fw-bold">Enkripsi</h4>
              <p class="text-muted mb-0 small">Ubah teks biasa menjadi teks terenkripsi</p>
            </div>
          </div>

          <!-- Metode Enkripsi -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Pilih Metode:</label>
            <div class="d-flex flex-wrap gap-2">
              <span class="method-badge bg-primary-subtle text-primary active" data-method="base64" data-target="encrypt">
                Base64
              </span>
              <span class="method-badge bg-info-subtle text-info" data-method="caesar" data-target="encrypt">
                Caesar Cipher
              </span>
              <span class="method-badge bg-warning-subtle text-warning" data-method="rot13" data-target="encrypt">
                ROT13
              </span>
              <span class="method-badge bg-danger-subtle text-danger" data-method="aes" data-target="encrypt">
                AES-256
              </span>
            </div>
          </div>

          <!-- Caesar Shift Input (Hidden by default) -->
          <div id="encrypt-shift-container" class="mb-3" style="display: none;">
            <label class="form-label fw-semibold">Caesar Shift:</label>
            <input type="number" id="encrypt-shift" class="form-control shift-input" value="3" min="1" max="25">
            <small class="text-muted">Nilai pergeseran (1-25)</small>
          </div>

          <!-- Input Text -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Teks Asli:</label>
            <textarea id="plaintext" class="form-control input-area" rows="5" placeholder="Masukkan teks yang ingin dienkripsi..."></textarea>
          </div>

          <!-- Encrypt Button -->
          <button type="button" class="btn btn-primary w-100 action-btn" onclick="encryptText()">
            <i class="ti ti-lock me-2"></i>Enkripsi Sekarang
          </button>

          <!-- Result -->
          <div id="encrypt-result" class="mt-4" style="display: none;">
            <label class="form-label fw-semibold">Hasil Enkripsi:</label>
            <div class="result-box position-relative">
              <button class="copy-btn" onclick="copyText('encrypt-output')">
                <i class="ti ti-copy"></i> Salin
              </button>
              <div id="encrypt-output" class="pe-5"></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Dekripsi Section -->
    <div class="col-lg-6 mb-4">
      <div class="card crypto-card h-100">
        <div class="card-body">
          <div class="d-flex align-items-center mb-4">
            <div class="icon-box bg-warning-subtle text-warning">
              <i class="ti ti-lock-open"></i>
            </div>
            <div class="ms-3">
              <h4 class="mb-1 fw-bold">Dekripsi</h4>
              <p class="text-muted mb-0 small">Ubah teks terenkripsi kembali ke teks asli</p>
            </div>
          </div>

          <!-- Metode Dekripsi -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Pilih Metode:</label>
            <div class="d-flex flex-wrap gap-2">
              <span class="method-badge bg-primary-subtle text-primary active" data-method="base64" data-target="decrypt">
                Base64
              </span>
              <span class="method-badge bg-info-subtle text-info" data-method="caesar" data-target="decrypt">
                Caesar Cipher
              </span>
              <span class="method-badge bg-warning-subtle text-warning" data-method="rot13" data-target="decrypt">
                ROT13
              </span>
              <span class="method-badge bg-danger-subtle text-danger" data-method="aes" data-target="decrypt">
                AES-256
              </span>
            </div>
          </div>

          <!-- Caesar Shift Input (Hidden by default) -->
          <div id="decrypt-shift-container" class="mb-3" style="display: none;">
            <label class="form-label fw-semibold">Caesar Shift:</label>
            <input type="number" id="decrypt-shift" class="form-control shift-input" value="3" min="1" max="25">
            <small class="text-muted">Nilai pergeseran (1-25)</small>
          </div>

          <!-- Input Text -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Teks Terenkripsi:</label>
            <textarea id="ciphertext" class="form-control input-area" rows="5" placeholder="Masukkan teks yang ingin didekripsi..."></textarea>
          </div>

          <!-- Decrypt Button -->
          <button type="button" class="btn btn-warning w-100 action-btn" onclick="decryptText()">
            <i class="ti ti-lock-open me-2"></i>Dekripsi Sekarang
          </button>

          <!-- Result -->
          <div id="decrypt-result" class="mt-4" style="display: none;">
            <label class="form-label fw-semibold">Hasil Dekripsi:</label>
            <div class="result-box position-relative" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
              <button class="copy-btn" onclick="copyText('decrypt-output')">
                <i class="ti ti-copy"></i> Salin
              </button>
              <div id="decrypt-output" class="pe-5"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Info Cards -->
  <div class="row mt-4">
    <div class="col-md-3 mb-3">
      <div class="card crypto-card border-primary">
        <div class="card-body text-center">
          <i class="ti ti-file-code fs-1 text-primary mb-2"></i>
          <h6 class="fw-semibold">Base64</h6>
          <p class="text-muted small mb-0">Encoding sederhana untuk data binary</p>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="card crypto-card border-info">
        <div class="card-body text-center">
          <i class="ti ti-rotate fs-1 text-info mb-2"></i>
          <h6 class="fw-semibold">Caesar Cipher</h6>
          <p class="text-muted small mb-0">Enkripsi substitusi klasik dengan pergeseran</p>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="card crypto-card border-warning">
        <div class="card-body text-center">
          <i class="ti ti-letter-case fs-1 text-warning mb-2"></i>
          <h6 class="fw-semibold">ROT13</h6>
          <p class="text-muted small mb-0">Caesar cipher dengan shift 13</p>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="card crypto-card border-danger">
        <div class="card-body text-center">
          <i class="ti ti-shield-lock fs-1 text-danger mb-2"></i>
          <h6 class="fw-semibold">AES-256</h6>
          <p class="text-muted small mb-0">Enkripsi tingkat militer yang aman</p>
        </div>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  let encryptMethod = 'base64';
  let decryptMethod = 'base64';

  // Handle method selection
  document.querySelectorAll('.method-badge').forEach(badge => {
    badge.addEventListener('click', function() {
      const method = this.dataset.method;
      const target = this.dataset.target;

      // Remove active class from siblings
      this.parentElement.querySelectorAll('.method-badge').forEach(b => {
        b.classList.remove('active');
      });

      // Add active class to clicked badge
      this.classList.add('active');

      // Update method variable
      if (target === 'encrypt') {
        encryptMethod = method;
        // Show/hide shift input for Caesar cipher
        document.getElementById('encrypt-shift-container').style.display =
          method === 'caesar' ? 'block' : 'none';
      } else {
        decryptMethod = method;
        // Show/hide shift input for Caesar cipher
        document.getElementById('decrypt-shift-container').style.display =
          method === 'caesar' ? 'block' : 'none';
      }
    });
  });

  // Encrypt function
  async function encryptText() {
    const plaintext = document.getElementById('plaintext').value;

    if (!plaintext.trim()) {
      showAlert('Mohon masukkan teks yang ingin dienkripsi!', 'warning');
      return;
    }

    const formData = new FormData();
    formData.append('plaintext', plaintext);
    formData.append('method', encryptMethod);

    if (encryptMethod === 'caesar') {
      formData.append('shift', document.getElementById('encrypt-shift').value);
    }

    try {
      const response = await fetch('<?= base_url('admin/crypto/encrypt') ?>', {
        method: 'POST',
        body: formData
      });

      const data = await response.json();

      if (data.success) {
        document.getElementById('encrypt-output').textContent = data.encrypted;
        document.getElementById('encrypt-result').style.display = 'block';
        showAlert('Enkripsi berhasil!', 'success');
      } else {
        showAlert(data.message || 'Enkripsi gagal!', 'danger');
      }
    } catch (error) {
      showAlert('Terjadi kesalahan: ' + error.message, 'danger');
    }
  }

  // Decrypt function
  async function decryptText() {
    const ciphertext = document.getElementById('ciphertext').value;

    if (!ciphertext.trim()) {
      showAlert('Mohon masukkan teks yang ingin didekripsi!', 'warning');
      return;
    }

    const formData = new FormData();
    formData.append('ciphertext', ciphertext);
    formData.append('method', decryptMethod);

    if (decryptMethod === 'caesar') {
      formData.append('shift', document.getElementById('decrypt-shift').value);
    }

    try {
      const response = await fetch('<?= base_url('admin/crypto/decrypt') ?>', {
        method: 'POST',
        body: formData
      });

      const data = await response.json();

      if (data.success) {
        document.getElementById('decrypt-output').textContent = data.decrypted;
        document.getElementById('decrypt-result').style.display = 'block';
        showAlert('Dekripsi berhasil!', 'success');
      } else {
        showAlert(data.message || 'Dekripsi gagal!', 'danger');
      }
    } catch (error) {
      showAlert('Terjadi kesalahan: ' + error.message, 'danger');
    }
  }

  // Copy to clipboard function
  function copyText(elementId) {
    const text = document.getElementById(elementId).textContent;
    navigator.clipboard.writeText(text).then(() => {
      showAlert('Teks berhasil disalin!', 'success');
    }).catch(err => {
      showAlert('Gagal menyalin teks!', 'danger');
    });
  }

  // Show alert function
  function showAlert(message, type) {
    // Create alert element
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3`;
    alertDiv.style.zIndex = '9999';
    alertDiv.style.minWidth = '300px';
    alertDiv.innerHTML = `
      ${message}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    document.body.appendChild(alertDiv);

    // Auto remove after 3 seconds
    setTimeout(() => {
      alertDiv.remove();
    }, 3000);
  }
</script>
<?= $this->endSection() ?>
