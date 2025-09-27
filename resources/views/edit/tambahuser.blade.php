<html>

<head>
    <title>Tambah</title>
    <link rel="icon" href="{{ asset('storage/favicon.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>

<body class="bg-dark">
    <div class="container mt-5">
        <h2 class="text-white mb-4">Tambah User</h2>
        <form action="{{ route('tambahuser') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nama" class="form-label text-white">Nama</label>
                <input type="text" class="form-control" id="nama" name="username" required>
            </div>
            <div class="mb-3">
                <label for="harga" class="form-label text-white">Password</label>
                <input type="text" class="form-control" id="harga" name="password" required>
            </div>
            <div class="mb-3">
                <label for="stok" class="form-label text-white">Email</label>
                <input type="email" class="form-control" id="stok" name="email" required>
            </div>
            <div class="mb-3">
                <label for="level" class="form-label text-white">Level</label>
                <select class="form-control" id="level" name="level" required>
                    <?php foreach($level as $i): ?>
                    <option value="<?= $i->id ?>"><?= $i->name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Tambah</button>
        </form>
        <a href="/user"><button class="btn btn-primary btn-danger">Kembali</button></a>

    </div>
</body>

</html>
