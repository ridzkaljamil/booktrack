<?php

namespace App\Controllers\Crypto;

use App\Controllers\BaseController;

class CryptoController extends BaseController
{
    public function index(): string
    {
        return view('crypto/index');
    }

    public function encrypt()
    {
        $text = $this->request->getPost('text');
        $key = $this->request->getPost('key');

        if (empty($text) || empty($key)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Teks dan kunci enkripsi harus diisi!'
            ]);
        }

        try {
            // Generate IV (Initialization Vector)
            $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
            
            // Hash the key to ensure it's the right length
            $hashedKey = hash('sha256', $key, true);
            
            // Encrypt the text
            $encrypted = openssl_encrypt($text, 'aes-256-cbc', $hashedKey, 0, $iv);
            
            // Combine IV and encrypted text, then encode to base64
            $result = base64_encode($iv . $encrypted);

            return $this->response->setJSON([
                'success' => true,
                'result' => $result,
                'message' => 'Teks berhasil dienkripsi!'
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan saat enkripsi: ' . $e->getMessage()
            ]);
        }
    }

    public function decrypt()
    {
        $encryptedText = $this->request->getPost('text');
        $key = $this->request->getPost('key');

        if (empty($encryptedText) || empty($key)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Teks terenkripsi dan kunci dekripsi harus diisi!'
            ]);
        }

        try {
            // Decode from base64
            $decoded = base64_decode($encryptedText);
            
            if ($decoded === false) {
                throw new \Exception('Format teks terenkripsi tidak valid');
            }
            
            // Extract IV and encrypted text
            $ivLength = openssl_cipher_iv_length('aes-256-cbc');
            $iv = substr($decoded, 0, $ivLength);
            $encrypted = substr($decoded, $ivLength);
            
            // Hash the key to ensure it's the right length
            $hashedKey = hash('sha256', $key, true);
            
            // Decrypt the text
            $decrypted = openssl_decrypt($encrypted, 'aes-256-cbc', $hashedKey, 0, $iv);
            
            if ($decrypted === false) {
                throw new \Exception('Kunci dekripsi salah atau teks terenkripsi tidak valid');
            }

            return $this->response->setJSON([
                'success' => true,
                'result' => $decrypted,
                'message' => 'Teks berhasil didekripsi!'
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan saat dekripsi: ' . $e->getMessage()
            ]);
        }
    }
}
