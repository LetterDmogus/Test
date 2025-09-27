<html>

<head>
    <title>Data Barang</title>
    <link rel="icon" href="{{ asset('storage/favicon.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>

<body class="bg-dark">
    <div class="container mt-3">
        @include('partial.title')
        <h2 class="text-white mb-4">Data User</h2>
        <div class="table-responsive rounded-3 overflow-hidden shadow">
            <table border="1" width="100%" align="center" class="table table-dark table-striped table-hover mb-0">
                <tr>
                    <th width="10%">No</th>
                    <th width="20%">Nama</th>
                    <th width="20%">Email</th>
                    <th width="20%">Tanggal Lahir</th>
                    <th width="15%">Level</th>
                    <th width="15%">Aksi</th>
                </tr>
                <?= $no = 0 ?>
                <?php foreach ($user as $row): ?>
                <?= $no++ ?>
                <tr>
                    <td align="center"><?php echo $no; ?></td>
                    <td><?php echo $row->username; ?></td>
                    <td><?php echo $row->email; ?></td>
                    <td><?php echo $row->tanggal_lahir; ?></td>
                    <td><?php echo $row->level; ?></td>
                    <td><a href="delete/<?php echo $row->id; ?>/amigos">Delete</a> / <a href="edituser/<?php echo $row->id; ?>">Edit</a>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
        <a href="{{ route('home') }}"><button class="btn btn-primary btn-danger">Kembali</button></a>
        <a href="/tambahuser"><button class="btn btn-primary">Tambah</button></a>
    </div>
</body>

</html>
