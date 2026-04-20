<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container-update">
        <h2>Update Data</h2>
        <form action="/update/{{$produk->id}}" method="post">
            @csrf
            <label for="nama_produk">Nama produk: </label>
            <input type="text" name="nama_produk" id="nama_produk" value = "{{$produk->nama_produk}}" required>
    
            <label for="merek">Merek: </label>
            <input type="text" name="merek" id="merek" value="{{$produk->merek}}" required>
    
            <label for="nama">Nama :</label>
            <input type="text" name="nama" id="nama" value="{{$produk->nama}}" required>
    
            <label for="tahun">Tahun: </label>
            <input type="number" name="tahun" id="tahun" value="{{$produk->tahun}}" required>
    
            <label for="harga">Harga: </label>
            <input type="number" name="harga" id="harga" value="{{$produk->harga}}" required>
    
            <label for="bbm">BBM: </label>
            <input type="text" name="bbm" id="bbm" value="{{$produk->bbm}}" required>
    
            <textarea name="deskripsi">{{ $produk->deskripsi }}</textarea>
    
            <button type="submit" >Edit</button>
        </form>
        <a href="/read">Kembali</a>
    </div>
</body>
</html>