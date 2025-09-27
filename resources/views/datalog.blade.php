<html>

<head>
    <title>Data Log</title>
    <link rel="icon" href="{{ asset('storage/favicon.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>

<body class="bg-dark">
    <div class="container mt-3">
        @include('partial.title')
        <h2 class="text-white mb-4">Data Log</h2>
        <div class="table-responsive rounded-3 overflow-hidden shadow">
            <table border="1" width="100%" align="center" class="table table-dark table-striped table-hover mb-0">
                <tr>
                    <th width="10%">No</th>
                    <th width="25%">User</th>
                    <th width="25%">Barang</th>
                    <th width="10%">Jumlah</th>
                    <th width="15%">Tanggal</th>
                    <th width="15%">Aksi</th>
                </tr>
                <?= $no = 0 ?>
                <?php foreach ($barang as $row): ?>
                <?= $no++ ?>
                <tr>
                    <td align="center"><?php echo $no; ?></td>
                    <td><?php echo $row->username; ?></td>
                    <td><?php echo $row->Nama_barang; ?></td>
                    <td><?php echo $row->amount; ?></td>
                    <td><?php echo $row->created_at; ?></td>
                    <td><a href="delete/<?php echo $row->id; ?>/log">Delete</a> / <a href="editlog/<?php echo $row->id; ?>">Edit</a>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
        <a href="{{ route('home') }}"><button class="btn btn-primary btn-danger">Kembali</button></a>
        <a href="/tambahlog"><button class="btn btn-primary">Tambah</button></a>
    </div>
</body>

</html>
