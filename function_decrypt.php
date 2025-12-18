<?php
function decryptFile($encryptedFilePath, $key) {
    $data = file_get_contents($encryptedFilePath);
    if ($data === false) {
        return false; // Tidak dapat membaca file terenkripsi
    }

    $data = base64_decode($data);
    if ($data === false) {
        return false; // Kesalahan dalam decoding base64
    }

    $ivLength = openssl_cipher_iv_length('aes-256-cbc');
    $iv = substr($data, 0, $ivLength);
    $encryptedData = substr($data, $ivLength);

    $decryptedData = openssl_decrypt($encryptedData, 'aes-256-cbc', $key, 0, $iv);
    if ($decryptedData === false) {
        return false; // Kesalahan dalam dekripsi
    }

    $originalFilePath = str_replace('.enc', '', $encryptedFilePath);
    file_put_contents($originalFilePath, $decryptedData);
    
    return basename($originalFilePath);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $key = $_POST['key'];
    $file = $_FILES['file'];

    if ($file['error'] === UPLOAD_ERR_OK) {
        $uploadDirectory = __DIR__ . '/uploads/';
        if (!is_dir($uploadDirectory)) {
            mkdir($uploadDirectory, 0777, true);
        }
        
        $filePath = $uploadDirectory . basename($file['name']);
        if (!move_uploaded_file($file['tmp_name'], $filePath)) {
            header("Location: decrypt.php?success=0&error=upload_failed&code=" . UPLOAD_ERR_INI_SIZE);
            exit;
        }

        $decryptedFileName = decryptFile($filePath, $key);
        if ($decryptedFileName) {
            $decryptedFilePath = 'uploads/' . $decryptedFileName;

            // Cek apakah file berhasil didekripsi
            if (file_exists($decryptedFilePath) && filesize($decryptedFilePath) > 0) {
                header("Location: decrypt.php?success=1&file=$decryptedFilePath");
            } else {
                header("Location: decrypt.php?success=0&error=decryption_failed");
            }
        } else {
            header("Location: decrypt.php?success=0&error=decryption_failed");
        }
        exit;
    } else {
        header("Location: decrypt.php?success=0&error=upload_failed&code=" . $file['error']);
        exit;
    }
}
?>
