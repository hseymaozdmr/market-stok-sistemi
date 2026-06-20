<?php include("dbcon.php") ?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Market Yönetimi - Market Sistemi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include("menu.php") ?>
    
    <main class="main-content">
        <h1>Marketler Yönetimi</h1>
        
        <?php
        if (isset($_GET['snc'])) {
            if ($_GET['snc'] == 'ekleme_basarili') {
                echo '<div class="alert alert-success">Market başarıyla eklendi.</div>';
            } elseif ($_GET['snc'] == 'ekleme_basarisiz') {
                echo '<div class="alert alert-danger">Market eklenirken bir hata oluştu!</div>';
            } elseif ($_GET['snc'] == 'silme_basarili') {
                echo '<div class="alert alert-success">Market başarıyla silindi.</div>';
            } elseif ($_GET['snc'] == 'silme_hatali') {
                echo '<div class="alert alert-danger">Market silinirken bir hata oluştu!</div>';
            }
        }
        ?>

        <h3>Yeni Market Ekle</h3>
        <form action="marketekle.php" method="post">
            <label for="ad">Market Adı:</label>
            <input type="text" id="ad" name="ad" placeholder="Örn: Kadıköy Merkez Şubesi" required>
            
            <label for="adres">Adres:</label>
            <input type="text" id="adres" name="adres" placeholder="Örn: Caferağa Mah. Modayolu No:10" required>
            
            <label for="telefon">Telefon:</label>
            <input type="text" id="telefon" name="telefon" placeholder="Örn: 02161234567" required>
            
            <label for="eposta">E-Posta:</label>
            <input type="email" id="eposta" name="eposta" placeholder="Örn: kadikoy@market.com" required>
            
            <div>
                <input type="submit" value="Kaydet">
                <input type="reset" value="Temizle">
            </div>
        </form>

        <?php 
            $marketler = $database->select("marketler", "*");
            echo "<h4>Kayıtlı Marketler</h4>";
            
            if (!empty($marketler)) {
                echo "<table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Market Adı</th>
                        <th>Adres</th>
                        <th>Telefon</th>
                        <th>E-Posta</th>
                        <th>Aksiyon</th>
                    </tr>
                </thead>
                <tbody>";

                foreach ($marketler as $market) {
                    echo "<tr>";
                    echo "<td>" . $market["id"] . "</td>";
                    echo "<td>" . $market["ad"] . "</td>"; 
                    echo "<td>" . $market["adres"] . "</td>";
                    echo "<td>" . $market["telefon"] . "</td>";
                    echo "<td>" . $market["eposta"] . "</td>";
                    echo "<td><a href='marketsil.php?id=" . $market["id"] . "'>Sil</a></td>";
                    echo "</tr>";
                }

                echo "</tbody>
                </table>";
            } else {
                echo "<p style='color: var(--text-secondary);'>Sistemde kayıtlı market bulunmuyor.</p>";
            }
        ?>
    </main>
</body>
</html>