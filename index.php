<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <title>Encrypt/Decrypt PDF</title>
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
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="decrypt.php">Decrypt</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="encrypt.php">Encrypt</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <header class="bg-light">
        <div class="p-2 mx-5">
            <h5 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Dashboard</h5>
        </div>
    </header>
    <div class="container-fluid">
        <div class="col-lg-5 mx-auto my-5 border shadow p-3 border rounded-3">
            <h3>Selamat Datang</h3>
            <p>Dashboard Web enkripsi dan dekripsi File PDF dengan menggunan algoritma AES 256 CBC. AES-256-CBC singkatan dari "Advanced Encryption Standard 256-bit key Cipher Block Chaining (CBC) mode.</p>
        </div>
    </div>
    <footer class="bg-light text-center py-3 mt-auto">
        <p class="mb-0">© 2024 PDF Kripto. All rights reserved.</p>
    </footer>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>