<?php include("dbcon.php") ?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Market Yönetim Sistemi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php 
include("menu.php");

// Veritabanı istatistikleri
$urun_sayisi = $database->count("urunler");
$market_sayisi = $database->count("marketler");
$stok_sayisi = $database->count("market_urunleri");
?>

<main class="main-content">
    <div class="welcome-banner">
        <h2>Market Yönetim Sistemine Hoş Geldiniz!</h2>
        <p>Bu panel üzerinden market şubelerinizi yönetebilir, ürünlerinizi listeleyebilir ve hangi şubenizde hangi üründen kaç adet bulunduğunu anlık olarak kontrol edebilirsiniz.</p>
    </div>

    <h1>Genel İstatistikler</h1>
    
    <div class="dashboard-grid">
        <div class="stat-card">
            <span class="stat-title">Toplam Ürün</span>
            <span class="stat-value"><?php echo $urun_sayisi; ?></span>
            <span class="stat-desc">Sistemdeki toplam kayıtlı ürün</span>
        </div>
        <div class="stat-card">
            <span class="stat-title">Toplam Market</span>
            <span class="stat-value"><?php echo $market_sayisi; ?></span>
            <span class="stat-desc">Kayıtlı aktif şube sayısı</span>
        </div>
        <div class="stat-card">
            <span class="stat-title">Stok Girdisi</span>
            <span class="stat-value"><?php echo $stok_sayisi; ?></span>
            <span class="stat-desc">Şubelerdeki toplam ürün ilişkisi</span>
        </div>
    </div>
</main>
</body>
</html>