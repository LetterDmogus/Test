<html>

<head>
    <title>Edit</title>
    <link rel="icon" href="{{ asset('storage/favicon.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>

<body class="bg-dark">
    <div class="container mt-5">
        <h2 class="text-white mb-4">Edit Barang</h2>
        <form action="/edit" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" value="<?= $data->id ?>" name="id">
            <div class="mb-3">
                <label for="nama" class="form-label text-white">Nama</label>
                <input type="text" class="form-control" id="nama" name="barang"
                    value="<?= $data->Nama_barang ?>" required>
            </div>
            <div class="mb-3">
                <label for="harga" class="form-label text-white">Harga</label>
                <input step="1000" type="number" class="form-control" id="harga" name="harga"
                    value="<?= $data->Harga ?>" required>
            </div>
            <div class="mb-3">
                <label for="stok" class="form-label text-white">Stok</label>
                <input type="number" class="form-control" id="stok" name="stok" value="<?= $data->Stok ?>"
                    required>
            </div>
            <div class="mb-3">
                <label for="kategori" class="form-label text-white">Kategori</label>
                <select class="form-control" id="kategori" name="kategori" required>
                    <option value="<?= $data->Kategori ?>"><?= $data->Kategori ?></option>
                    <?php foreach($kategori as $i): ?>
                    <?php if($i->name != $data->Kategori): ?>
                    <option value="<?= $i->name ?>"><?= $i->name ?></option>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="Foto" class="text-white form-label">Foto</label>
                @if ($data->Foto)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $data->Foto) }}"
                            style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                    </div>
                @endif
                <input type="file" name="Foto" id="Foto" class="form-control" accept="image/*">
                <small class="text-muted">Leave empty if you don't want to change the photo</small>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
        <a href="/barang"><button class="btn btn-primary btn-danger">Kembali</button></a>
    </div>
</body>

</html>
