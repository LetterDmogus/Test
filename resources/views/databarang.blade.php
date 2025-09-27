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
        <h2 class="text-white mb-4">Data Barang</h2>
        <div class="table-responsive rounded-3 overflow-hidden shadow">
            <table border="1" width="100%" align="center" class="table table-dark table-striped table-hover mb-0">
                <tr>
                    <th width="10%">No</th>
                    <th width="20%">Nama Barang</th>
                    <th width="15%">Harga</th>
                    <th width="15%">Kategori</th>
                    <th width="15%">Foto</th>
                    <th width="10%">Stok</th>
                    <th width="15%">Aksi</th>
                </tr>
                <?= $no = 0 ?>
                <?php foreach ($barang as $row): ?>
                <?= $no++ ?>
                <tr title="This item has an id of <?= $row->id?>">
                    <td align="center"><?php echo $no; ?></td>
                    <td><?php echo $row->Nama_barang; ?></td>
                    <td><?php echo $row->Harga; ?></td>
                    <td><?php echo $row->Kategori; ?></td>
                    <td><img width="50%"
                            src="{{ $row->Foto ? asset('storage/' . $row->Foto) : asset(path: 'storage/images/Default.png') }}">
                    </td>
                    <td><?php echo $row->Stok; ?></td>
                    <td><a href="delete/<?php echo $row->id; ?>/barang">Delete</a> / <a href="edit/<?php echo $row->id; ?>">Edit</a>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
        <a href="{{ route('home') }}"><button class="btn btn-primary btn-danger">Kembali</button></a>
        <a href="/tambah"><button class="btn btn-primary">Tambah</button></a>
    </div>
</body>

</html>
