<?php

namespace App\Services;

use App\Models\Document;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentVaultService
{
    private string $cipher;

    public function __construct()
    {
        $this->cipher = config('jurilingua.vault.cipher', 'aes-256-cbc');
    }

    /**
     * Store an uploaded file securely in the vault.
     *
     * Encrypts the file content with a per-file AES key and stores it
     * outside the web root in storage/app/vault/.
     */
    public function store(UploadedFile $file, User $user): Document
    {
        // Validate file type
        $this->validateFile($file);

        // Generate per-file encryption key
        $encryptionKey = random_bytes(32); // AES-256

        // Read and encrypt file content
        $plainContent = file_get_contents($file->getRealPath());
        $encryptedContent = $this->encrypt($plainContent, $encryptionKey);

        // Generate unique filename (UUID — never use original filename for storage)
        $storedFilename = Str::uuid()->toString() . '.enc';
        $storedPath = 'vault/' . date('Y/m') . '/' . $storedFilename;

        // Store encrypted content outside web root
        Storage::disk('local')->put($storedPath, $encryptedContent);

        // Calculate checksum of original file for integrity verification
        $checksum = hash('sha256', $plainContent);

        // Create document record
        return Document::create([
            'user_id' => $user->id,
            'original_filename' => $file->getClientOriginalName(),
            'stored_path' => $storedPath,
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
            'encryption_key' => base64_encode($encryptionKey), // Will be encrypted by model cast
            'checksum_sha256' => $checksum,
        ]);
    }

    /**
     * Retrieve and decrypt a document from the vault.
     *
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function retrieve(Document $document, User $requester): StreamedResponse
    {
        // Authorization check: only document owner or assigned editor can download
        $this->authorizeAccess($document, $requester);

        $encryptedContent = Storage::disk('local')->get($document->stored_path);
        $encryptionKey = base64_decode($document->encryption_key);
        $plainContent = $this->decrypt($encryptedContent, $encryptionKey);

        // Verify integrity
        $checksum = hash('sha256', $plainContent);
        if ($checksum !== $document->checksum_sha256) {
            throw new \RuntimeException('Document integrity check failed. File may be corrupted.');
        }

        return response()->streamDownload(function () use ($plainContent) {
            echo $plainContent;
        }, $document->original_filename, [
            'Content-Type' => $document->mime_type,
            'Content-Disposition' => 'attachment; filename="' . $document->original_filename . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Encrypt content using AES-256-CBC.
     */
    private function encrypt(string $data, string $key): string
    {
        $ivLength = openssl_cipher_iv_length($this->cipher);
        $iv = random_bytes($ivLength);

        $encrypted = openssl_encrypt($data, $this->cipher, $key, OPENSSL_RAW_DATA, $iv);

        if ($encrypted === false) {
            throw new \RuntimeException('Encryption failed.');
        }

        // Prepend IV to ciphertext for storage
        return base64_encode($iv . $encrypted);
    }

    /**
     * Decrypt content using AES-256-CBC.
     */
    private function decrypt(string $data, string $key): string
    {
        $data = base64_decode($data);
        $ivLength = openssl_cipher_iv_length($this->cipher);
        $iv = substr($data, 0, $ivLength);
        $ciphertext = substr($data, $ivLength);

        $decrypted = openssl_decrypt($ciphertext, $this->cipher, $key, OPENSSL_RAW_DATA, $iv);

        if ($decrypted === false) {
            throw new \RuntimeException('Decryption failed. Invalid key or corrupted data.');
        }

        return $decrypted;
    }

    /**
     * Validate the uploaded file against allowed types and size.
     */
    private function validateFile(UploadedFile $file): void
    {
        $maxSize = config('jurilingua.vault.max_file_size', 20 * 1024 * 1024);
        $allowedExtensions = config('jurilingua.vault.allowed_extensions', ['docx']);

        $extension = strtolower($file->getClientOriginalExtension());

        if (!in_array($extension, $allowedExtensions, true)) {
            throw new \InvalidArgumentException(
                'File type not allowed. Only ' . implode(', ', $allowedExtensions) . ' files are accepted.'
            );
        }

        if ($file->getSize() > $maxSize) {
            throw new \InvalidArgumentException(
                'File size exceeds the maximum allowed size of ' . ($maxSize / 1024 / 1024) . ' MB.'
            );
        }
    }

    /**
     * Check if user is authorized to access the document.
     */
    private function authorizeAccess(Document $document, User $requester): void
    {
        // Admin always has access
        if ($requester->isAdmin()) {
            return;
        }

        // Document owner has access
        if ($document->user_id === $requester->id) {
            return;
        }

        // Editor assigned to the order has access
        if ($requester->isEditor()) {
            $order = $document->order;
            if ($order && $order->editor && $order->editor->user_id === $requester->id) {
                return;
            }
        }

        abort(403, 'You are not authorized to access this document.');
    }
}
