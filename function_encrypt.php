<?php
function encryptFile($filePath, $key) {
    $ivLength = openssl_cipher_iv_length('aes-256-cbc');
    $iv = openssl_random_pseudo_bytes($ivLength);
    $data = file_get_contents($filePath);
    
    $encryptedData = openssl_encrypt($data, 'aes-256-cbc', $key, 0, $iv);
    if ($encryptedData === false) {
        return false; // Kesalahan dalam enkripsi
    }
    
    $encryptedData = base64_encode($iv . $encryptedData);
    
    $encryptedFilePath = $filePath . '.enc';
    file_put_contents($encryptedFilePath, $encryptedData);
    
    return basename($encryptedFilePath);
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
            header("Location: encrypt.php?success=0&error=upload_failed&code=" . UPLOAD_ERR_INI_SIZE);
            exit;
        }

        $encryptedFileName = encryptFile($filePath, $key);
        if ($encryptedFileName) {
            $encryptedFilePath = 'uploads/' . $encryptedFileName;

            // Cek apakah file berhasil dienkripsi
            if (file_exists($encryptedFilePath) && filesize($encryptedFilePath) > 0) {
                header("Location: encrypt.php?success=1&file=$encryptedFilePath");
            } else {
                header("Location: encrypt.php?success=0&error=encryption_failed");
            }
        } else {
            header("Location: encrypt.php?success=0&error=encryption_failed");
        }
        exit;
    } else {
        header("Location: encrypt.php?success=0&error=upload_failed&code=" . $file['error']);
        exit;
    }
}
?>
