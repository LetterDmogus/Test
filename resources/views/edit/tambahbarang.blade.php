<html>

<head>
    <title>Tambah</title>
    <link rel="icon" href="{{ asset('storage/favicon.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>

<body class="bg-dark">
    <div class="container mt-5">
        <h2 class="text-white mb-4">Tambah Barang</h2>
        <form action="{{ route('tambah') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="nama" class="form-label text-white">Nama</label>
                <input type="text" class="form-control" id="nama" name="barang" required>
            </div>
            <div class="mb-3">
                <label for="harga" class="form-label text-white">Harga</label>
                <input step="1000" type="number" class="form-control" id="harga" name="harga" required>
            </div>
            <div class="mb-3">
                <label for="stok" class="form-label text-white">Stok</label>
                <input type="number" class="form-control" id="stok" name="stok" required>
            </div>
            <div class="mb-3">
                <label for="kategori" class="form-label text-white">Kategori</label>
                <select class="form-control" id="kategori" name="kategori" required>
                    <?php foreach($kategori as $i): ?>
                    <option value="<?= $i->name ?>"><?= $i->name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="foto" class="form-label">Photo</label>
                <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary">Tambah</button>
        </form>
        <a href="/barang"><button class="btn btn-primary btn-danger">Kembali</button></a>

    </div>
</body>

</html>
