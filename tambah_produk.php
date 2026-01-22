<?php
include('koneksi.php');

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_produk'];
    $deskripsi = $_POST['deskripsi'];
    $harga_beli = $_POST['harga_beli'];
    $harga_jual = $_POST['harga_jual'];
    
    // Proses Upload ke folder 'gambar'
    $gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    
    // Pastikan folder 'gambar' sudah Anda buat di dalam folder proyek
    move_uploaded_file($tmp_name, "gambar/" . $gambar);

    // Query menggunakan kolom 'gambar_produk' dan variabel '$koneksi'
    $query = mysqli_query($koneksi, "INSERT INTO produk (nama_produk, deskripsi, harga_beli, harga_jual, gambar_produk) 
              VALUES ('$nama', '$deskripsi', '$harga_beli', '$harga_jual', '$gambar')");

    if ($query) {
        // DIUBAH: Kembali ke index.php
        echo "<script>alert('Data Berhasil Disimpan'); window.location='index.php';</script>";
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>
    <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; padding-top: 50px; }
        .card { border-radius: 10px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .btn-danger { background-color: #d93025; border: none; }
        .btn-danger:hover { background-color: #b3261e; }
        .form-label { font-weight: 500; color: #495057; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card p-4">
                <h5 class="text-center text-danger fw-bold mb-4">Tambah Produk</h5>
                
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" placeholder="Masukkan nama produk" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <input type="text" name="deskripsi" class="form-control" placeholder="Deskripsi singkat">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Harga Beli</label>
                        <input type="number" name="harga_beli" class="form-control" placeholder="0">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Harga Jual</label>
                        <input type="number" name="harga_jual" class="form-control" placeholder="0">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Gambar Produk</label>
                        <input type="file" name="gambar" class="form-control" required>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-secondary px-4">Kembali</a>
                        <button type="submit" name="simpan" class="btn btn-danger px-4">Simpan Produk</button>
                    </div>
                </form>
                
            </div>
        </div>
    </div>
</div>

<script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>