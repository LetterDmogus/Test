<html>

<head>
    <title>Tambah</title>
    <link rel="icon" href="{{ asset('storage/favicon.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>

<body class="bg-dark">
    <div class="container mt-5">
        <h2 class="text-white mb-4">Tambah Log</h2>
        <form action="{{ route('tambahlog') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="namauser" class="form-label text-white">Nama User</label>
                <select class="form-control" id="namauser" name="namauser" required>
                    <?php foreach($user as $i): ?>
                    <option value="<?= $i->id ?>"><?= $i->username ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="namabarang" class="form-label text-white">Nama Barang</label>
                <select class="form-control" id="namabarang" name="namabarang" required>
                    <?php foreach($barang as $i): ?>
                    <option value="<?= $i->id ?>"><?= $i->Nama_barang ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="jumlah" class="form-label text-white">Jumlah</label>
                <input type="number" class="form-control" id="jumlah" name="jumlah" required>
            </div>
            <button type="submit" class="btn btn-primary">Tambah</button>
        </form>
        <a href="/log"><button class="btn btn-primary btn-danger">Kembali</button></a>
        
    </div>
</body>

</html>
