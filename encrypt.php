<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <title>Encrypt PDF</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-white">
        <div class="container-fluid">
            <a class="navbar-brand mx-4" href="#">PDF Kripto</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="decrypt.php">Decrypt</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="encrypt.php">Encrypt</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <header class="bg-light">
        <div class="p-2 mx-5">
            <h5 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Encrypt</h5>
        </div>
    </header>

    <div class="container-fluid">
        <div class="col-lg-5 mx-auto my-5 border rounded-3 shadow">
            <form action="function_encrypt.php" method="post" enctype="multipart/form-data">
                <div class="row p-3">
                    <h4 class="mb-2 text-gray-800">Encrypt PDF</h4>
                    <div class="form-group mb-2">
                        <label for="encryptFile">Pilih File PDF</label>
                        <input type="file" id="encryptFile" class="form-control" name="file" accept=".pdf" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="encryptKey">Encryption Key</label>
                        <input type="text" id="encryptKey" class="form-control" name="key" required>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-outline-primary">Encrypt</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <footer class="bg-light text-center py-3 mt-auto">
        <p class="mb-0">© 2024 PDF Kripto. All rights reserved.</p>
    </footer>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
        <?php
        if (isset($_GET['success'])) {
            $success = $_GET['success'];
            if ($success == 1 && isset($_GET['file'])) {
                $filePath = $_GET['file'];
                echo "
                Swal.fire({
                    title: 'Success!',
                    text: 'File has been encrypted successfully.',
                    icon: 'success',
                    confirmButtonText: 'Download'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const a = document.createElement('a');
                        a.href = '$filePath';
                        a.download = '$filePath';
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                    }
                });
                ";
            } else {
                $error = isset($_GET['error']) ? $_GET['error'] : 'unknown_error';
                $code = isset($_GET['code']) ? $_GET['code'] : '';

                $errorMessage = '';

                switch ($error) {
                    case 'encryption_failed':
                        $errorMessage = 'Encryption failed. Please ensure the file is a valid PDF and the key is correct. Error code: ' . $code;
                        break;
                    case 'upload_failed':
                        $errorMessage = 'There was an error uploading the file. Error code: ' . $code;
                        break;
                    default:
                        $errorMessage = 'An unknown error occurred. Error code: ' . $code;
                        break;
                }

                echo "
                Swal.fire({
                    title: 'Error!',
                    text: '$errorMessage',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                ";
            }
        }
        ?>
    </script>
</body>

</html>
