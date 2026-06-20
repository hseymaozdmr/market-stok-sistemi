<?php include("dbcon.php") ?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ürün Yönetimi - Market Sistemi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include("menu.php") ?>
    
    <main class="main-content">
        <h1>Ürünler Yönetimi</h1>
        
        <?php
        if (isset($_GET['snc'])) {
            if ($_GET['snc'] == 'ekleme_basarili') {
                echo '<div class="alert alert-success">Ürün başarıyla eklendi.</div>';
            } elseif ($_GET['snc'] == 'ekleme_basarisiz') {
                echo '<div class="alert alert-danger">Ürün eklenirken bir hata oluştu!</div>';
            } elseif ($_GET['snc'] == 'silme_basarili') {
                echo '<div class="alert alert-success">Ürün başarıyla silindi.</div>';
            } elseif ($_GET['snc'] == 'silme_hatali') {
                echo '<div class="alert alert-danger">Ürün silinirken bir hata oluştu!</div>';
            }
        }
        ?>

        <h3>Yeni Ürün Ekle</h3>
        <form action="urunekle.php" method="post">
            <label for="ad">Ürün Adı:</label>
            <input type="text" id="ad" name="ad" placeholder="Örn: Süt 1L" required>
            
            <label for="kod">Ürün Kodu:</label>
            <input type="text" id="kod" name="kod" placeholder="Örn: URN-102" required>
            
            <label for="fiyat">Fiyat (TL):</label>
            <input type="text" id="fiyat" name="fiyat" placeholder="Örn: 24.50" required>
            
            <div>
                <input type="submit" value="Kaydet">
                <input type="reset" value="Temizle">
            </div>
        </form>

        <?php 
            $urunler = $database->select("urunler", "*");
            echo "<h4>Kayıtlı Ürünler</h4>";
            
            if (!empty($urunler)) {
                echo "<table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ürün Adı</th>
                        <th>Ürün Kodu</th>
                        <th>Fiyat</th>
                        <th>Aksiyon</th>
                    </tr>
                </thead>
                <tbody>";

                foreach ($urunler as $urun) {
                    echo "<tr>";
                    echo "<td>" . $urun["id"] . "</td>";
                    echo "<td>" . $urun["ad"] . "</td>"; 
                    echo "<td>" . $urun["kod"] . "</td>";
                    echo "<td>" . $urun["fiyat"] . " TL</td>";
                    echo "<td><a href='urunsil.php?id=" . $urun["id"] . "'>Sil</a></td>";
                    echo "</tr>";
                }

                echo "</tbody>
                </table>";
            } else {
                echo "<p style='color: var(--text-secondary);'>Sistemde kayıtlı ürün bulunmuyor.</p>";
            }
        ?>
    </main>
</body>
</html>