<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    die("Produk tidak ditemukan.");
}

$id = $_GET['id'];
$query = $conn->prepare("
    SELECT a.*, k.nama AS kategori 
    FROM acara a 
    JOIN kategori k ON a.kategori_id = k.id 
    WHERE a.id = ?
");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();
$produk = $result->fetch_assoc();

if (!$produk) {
    die("Produk tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($produk['nama']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="card p-4 shadow-sm">
        <div class="row">
            <div class="col-md-5">
                <?php if (!empty($produk['foto'])): ?>
                    <img src="image/<?= htmlspecialchars($produk['foto']) ?>" alt="Foto Produk" class="img-fluid w-100" style="object-fit:cover; height:300px;">
                <?php else: ?>
                    <div class="bg-light border d-flex align-items-center justify-content-center" style="height:300px;">
                        <span class="text-muted">Gambar belum tersedia</span>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-md-7">
                <h3><?= htmlspecialchars($produk['nama']) ?></h3>
                <p class="text-muted">Kategori: <?= htmlspecialchars($produk['kategori']) ?></p>
                <h4 class="text-success">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></h4>

                <p>Status: 
                    <?php if (!empty($produk['status'])): ?>
                        <span class="text-success"><?= htmlspecialchars($produk['status']) ?></span>
                    <?php else: ?>
                        <span class="text-muted">Tidak tersedia</span>
                    <?php endif; ?>
                </p>

                <!-- FORM TAMBAH KE KERANJANG -->
                <form action="cart/add-to-cart.php" method="POST">
                    <input type="hidden" name="product_id" value="<?= $produk['id'] ?>">

                    <div class="mb-3">
                        <label for="booking_date" class="form-label">Masukkan tanggal yang ingin Anda book</label>
                        <input type="date" id="booking_date" name="booking_date" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary">+ Tambah ke Keranjang</button>
                </form>

                <a href="index.php" class="d-block mt-3 text-decoration-none">← Kembali ke Halaman Utama</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
