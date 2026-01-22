<?php
include('koneksi.php');

// Mengambil ID dari URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id='$id'");
$d = mysqli_fetch_array($query);

if (isset($_POST['update'])) {
    $nama = $_POST['nama_produk'];
    $deskripsi = $_POST['deskripsi'];
    $harga_beli = $_POST['harga_beli'];
    $harga_jual = $_POST['harga_jual'];
    
    // Perbaikan error "Undefined array key" dengan mengecek nama input file
    if ($_FILES['gambar']['name'] != "") {
        $gambar = $_FILES['gambar']['name'];
        $tmp_name = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp_name, "gambar/" . $gambar);
    } else {
        $gambar = $d['gambar_produk'];
    }

    // Perbaikan error "Unknown column 'gambar'" dengan menggunakan 'gambar_produk'
    $update = mysqli_query($koneksi, "UPDATE produk SET 
                nama_produk='$nama', 
                deskripsi='$deskripsi', 
                harga_beli='$harga_beli', 
                harga_jual='$harga_jual', 
                gambar_produk='$gambar' 
                WHERE id='$id'");

    if ($update) {
        // Pengalihan ke index.php sesuai struktur folder Anda
        echo "<script>alert('Perubahan Berhasil Disimpan'); window.location='index.php';</script>";
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; padding-top: 50px; }
        .card { border: none; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .btn-update { background-color: #ffc107; color: #000; border: none; font-weight: 500; }
        .img-preview { width: 100px; height: 100px; object-fit: contain; border: 1px solid #ddd; margin-bottom: 10px; background: #fff; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card p-4">
                <h5 class="text-center text-warning fw-bold mb-4">Edit Produk: <span class="text-lowercase"><?= $d['nama_produk']; ?></span></h5>
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" value="<?= $d['nama_produk']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <input type="text" name="deskripsi" class="form-control" value="<?= $d['deskripsi']; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga Beli</label>
                        <input type="number" name="harga_beli" class="form-control" value="<?= $d['harga_beli']; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga Jual</label>
                        <input type="number" name="harga_jual" class="form-control" value="<?= $d['harga_jual']; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-block">Gambar Produk</label>
                        <img src="gambar/<?= $d['gambar_produk']; ?>" class="img-preview rounded">
                        <input type="file" name="gambar" class="form-control">
                        <small class="text-danger" style="font-size: 0.75rem;">Abaikan jika tidak ingin mengubah gambar produk</small>
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <a href="index.php" class="btn btn-secondary btn-sm px-3">Kembali</a>
                        <button type="submit" name="update" class="btn btn-update btn-sm px-3">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>