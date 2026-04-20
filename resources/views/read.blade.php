<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Read</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container-read">
        <div class="j-read">
            <h2>Daftar Produk</h2>
        </div>
        <div class="a-tambah">
            <a href="/create">+Tambah produk</a>
        </div>
        <table cellpadding="12" cellspacing="0">
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Merek</th>
                <th>Nama</th>
                <th>Tahun</th>
                <th>Harga</th>
                <th>BBM</th>
                <th>Deskripsi</th>
                <th>Opsi</th>
            </tr>
            <?php $i = 1;?>
            @foreach($produk as $p)
            <tr>
                <td><?=$i?></td>
                <td>{{$p->nama_produk}}</td>
                <td>{{$p->merek}}</td>
                <td>{{$p->nama}}</td>
                <td>{{$p->tahun}}</td>
                <td>{{$p->harga}}</td>
                <td>{{$p->bbm}}</td>
                <td>{{$p->deskripsi}}</td>
                <td class="pindah-halaman">
                    <a href="/update/{{$p->id}}" class="logo-edit">
                        <img src="../img/Edit.png" alt="">
                    </a>
                    <a href="/delete/{{$p->id}}" onclick = "return confirm('yakin ingin menghapus data ini?')" class="logo-hapus">
                        <img src="../img/Delete.png" alt="">
                    </a>
                </td>
            </tr>
            <?php $i++ ?>
            @endforeach
        </table>
    </div>
</body>
</html>