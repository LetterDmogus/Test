<html>

<head>
    <title>Edit</title>
    <link rel="icon" href="{{ asset('storage/favicon.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>

<body class="bg-dark">
    <div class="container mt-5">
        <h2 class="text-white mb-4">Edit User</h2>
        <form action="/edituser" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" value="<?= $data->id ?>" name="id">
            <div class="mb-3">
                <label for="username" class="form-label text-white">Nama</label>
                <input type="text" class="form-control" id="username" name="username"
                    value="<?= $data->username ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label text-white">email</label>
                <input type="email" class="form-control" id="email" name="email"
                    value="<?= $data->email ?>" required>
            </div>
            <div class="mb-3">
                <label for="tanggal_lahir" class="form-label text-white">Tanggal Lahir</label>
                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="<?= $data->tanggal_lahir ?>"
                    required>
            </div>
            <div class="mb-3">
                <label for="no_telp" class="form-label text-white">No Telp</label>
                <input type="phone" class="form-control" id="no_telp" name="no_telp"
                    value="<?= $data->no_telp ?>" required>
            </div>
            <div class="mb-3">
                <label for="alamat" class="form-label text-white">Alamat</label>
                <input type="text" class="form-control" id="alamat" name="alamat"
                    value="<?= $data->alamat ?>" required>
            </div>
            <div class="mb-3">
                <label for="level" class="form-label text-white">level</label>
                <select class="form-control" id="level" name="level" required>
                    <option value="<?= $data->level ?>"><?= $level[$data->level - 1]->name ?></option>
                    <?php foreach($level as $i): ?>
                    <?php if($i->id != $data->level): ?>
                    <option value="<?= $i->id ?>"><?= $i->name ?></option>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
        <a href="/user"><button class="btn btn-primary btn-danger">Kembali</button></a>
    </div>
</body>

</html>
