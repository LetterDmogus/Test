<html>

<head>
    <title>Edit</title>
    <link rel="icon" href="{{ asset('storage/favicon.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>

<body class="bg-dark">
    <div class="container mt-5">
        <h2 class="text-white mb-4">Edit Log</h2>
        <form action="/editlog" method="POST">
            @csrf
            <input type="hidden" value="<?= $log->id ?>" name="id">
            <div class="mb-3">
                <label for="username" class="form-label text-white">Nama User</label>
                <select class="form-control" id="username" name="username" required>
                    <option value="<?= $log->userid ?>"><?= $log->username ?></option>
                    <?php foreach($user as $i): ?>
                    <?php if($i->id != $log->userid): ?>
                    <option value="<?= $i->id ?>"><?= $i->username ?></option>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="amount" class="form-label text-white">Amount</label>
                <input type="number" class="form-control" id="amount" name="amount" value="<?= $log->amount ?>"
                    required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
        <a href="/barang"><button class="btn btn-primary btn-danger">Kembali</button></a>
    </div>
</body>

</html>
