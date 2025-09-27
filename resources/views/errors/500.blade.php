<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="icon" href="{{ asset('storage/favicon.png') }}" type="image/png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 Internal Server Error</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light d-flex justify-content-center align-items-center vh-100">
    <div class="text-center">
        <h1 class="display-1 fw-bold text-alert">500</h1>
        <p class="fs-4">Oops! Terjadi kesalahan pada server kami, harap coba lagi nanti!</p>
        <a href="{{ url('/') }}" class="btn btn-danger mt-3">Kembali ke Halaman Home</a>
    </div>
</body>
</html>