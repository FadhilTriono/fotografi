<?php
session_start();
require "koneksi.php";
$queryProduk = mysqli_query($conn, "SELECT id, nama, harga, foto, detail FROM acara LIMIT 3");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ncun's | Home</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="fontawesome/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php require "navbar.php"; ?>

   <!-- Tentang Cun's Fotografi dengan Background Gambar -->
<div class="container-fluid py-5" 
     style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
            url('./image/banner foto.jpg'); 
            background-size: cover; 
            background-position: center;">
    <div class="container text-white text-center">
        <h3>Tentang Cun's Fotografi</h3>
        <p class="fs-5 text-white" style="text-align: justify;">
            Selamat datang di Cun's Fotografi, layanan fotografi profesional yang berbasis di Tambun Utara, Kabupaten Bekasi. Kami adalah tim fotografer yang berkomitmen untuk mengabadikan setiap momen penting dalam hidup Anda melalui karya visual yang penuh makna, estetika, dan emosi.<br><br>

            Didirikan atas dasar kecintaan terhadap dunia fotografi, Cun's Fotografi percaya bahwa setiap momen memiliki cerita yang layak dikenang. Kami hadir untuk membantu Anda menangkap momen-momen tersebut secara otentik dan profesional, agar dapat dinikmati kembali sepanjang masa.<br><br>

            <strong>Layanan Kami</strong><br>
            Kami menyediakan berbagai layanan fotografi yang meliputi:<br><br>

            📸 <strong>Fotografi Olahraga</strong><br>
            Kami mengabadikan energi dan semangat dalam berbagai aktivitas olahraga seperti:<br>
            – Lari/jogging<br>
            – Paddle<br>
            – Tracking/pendakian<br>
            – Mini Soccer<br>
            Momen-momen penuh aksi dan dinamika ini kami tangkap dalam frame yang tajam, dramatis, dan penuh cerita.<br><br>

            💍 <strong>Acara Spesial & Momen Romantis</strong><br>
            Momen istimewa seperti lamaran, prewedding, hingga pernikahan adalah peristiwa yang tidak akan terulang. Kami siap mendokumentasikan setiap detiknya dengan penuh perasaan dan sentuhan personal.<br><br>

            🎉 <strong>Acara & Event Penting</strong><br>
            Kami juga melayani dokumentasi untuk berbagai acara seperti ulang tahun, reuni, gathering perusahaan, wisuda, hingga peresmian acara tertentu. Cun's Fotografi memastikan setiap momen yang terjadi terekam dengan jelas dan emosional.
        </p>
    </div>
</div>
    
    <div class="container-fluid py-5">
        <div class="container text-center">
            <h3>Acara</h3>
            <div class="row mt-5">
                <?php while($data = mysqli_fetch_array($queryProduk)){ ?>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="image-box">
                            <img src="image/<?php echo $data['foto']; ?>" class="card-img-top" alt="...">
                        </div>
                        <div class="card-body">
                            <h4 class="card-title"><?php echo $data['nama']; ?></h4>
                            <p class="card-text"><?php echo $data['detail']; ?></p>
                            <p class="card-text text-harga">Rp.<?php echo $data['harga']; ?></p>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
            <a class="btn btn-outline-primary mt-3" href="produk.php">Lihat Lebih Banyak</a>
        </div>
    </div>

   

    <?php require "footer.php"; ?>
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="fontawesome/js/all.min.js"></script>
    <script src="./index.js"></script>
</body>
</html>
