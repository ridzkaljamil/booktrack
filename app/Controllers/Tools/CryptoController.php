<?php

namespace App\Controllers\Tools;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class CryptoController extends BaseController
{
    public function index()
    {
        return view('tools/crypto/index');
    }

    public function encrypt()
    {
        // Get the input text
        $plaintext = $this->request->getPost('plaintext');
        $method = $this->request->getPost('method');

        if (empty($plaintext)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Teks tidak boleh kosong!'
            ]);
        }

        try {
            $encrypted = '';

            switch ($method) {
                case 'base64':
                    $encrypted = base64_encode($plaintext);
                    break;

                case 'caesar':
                    $shift = (int) $this->request->getPost('shift') ?: 3;
                    $encrypted = $this->caesarCipher($plaintext, $shift);
                    break;

                case 'rot13':
                    $encrypted = str_rot13($plaintext);
                    break;

                case 'aes':
                    $encrypter = \Config\Services::encrypter();
                    $encrypted = base64_encode($encrypter->encrypt($plaintext));
                    break;

                default:
                    $encrypted = base64_encode($plaintext);
            }

            return $this->response->setJSON([
                'success' => true,
                'encrypted' => $encrypted,
                'method' => $method
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    public function decrypt()
    {
        // Get the input text
        $ciphertext = $this->request->getPost('ciphertext');
        $method = $this->request->getPost('method');

        if (empty($ciphertext)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Teks terenkripsi tidak boleh kosong!'
            ]);
        }

        try {
            $decrypted = '';

            switch ($method) {
                case 'base64':
                    $decrypted = base64_decode($ciphertext);
                    break;

                case 'caesar':
                    $shift = (int) $this->request->getPost('shift') ?: 3;
                    $decrypted = $this->caesarCipher($ciphertext, -$shift);
                    break;

                case 'rot13':
                    $decrypted = str_rot13($ciphertext);
                    break;

                case 'aes':
                    $encrypter = \Config\Services::encrypter();
                    $decrypted = $encrypter->decrypt(base64_decode($ciphertext));
                    break;

                default:
                    $decrypted = base64_decode($ciphertext);
            }

            if ($decrypted === false) {
                throw new \Exception('Dekripsi gagal. Pastikan teks dan metode enkripsi benar.');
            }

            return $this->response->setJSON([
                'success' => true,
                'decrypted' => $decrypted,
                'method' => $method
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Caesar Cipher Implementation
     */
    private function caesarCipher($text, $shift)
    {
        $result = '';
        $shift = $shift % 26; // Normalize shift

        for ($i = 0; $i < strlen($text); $i++) {
            $char = $text[$i];

            if (ctype_alpha($char)) {
                $ascii = ord($char);
                $base = ctype_upper($char) ? ord('A') : ord('a');
                $result .= chr((($ascii - $base + $shift + 26) % 26) + $base);
            } else {
                $result .= $char;
            }
        }

        return $result;
    }
}
