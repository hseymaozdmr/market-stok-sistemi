<?php include("dbcon.php") ?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Yönetimi - Market Sistemi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include("menu.php") ?>
    
    <main class="main-content">
        <h1>Market Ürünleri Stok Yönetimi</h1>
        
        <?php
        if (isset($_GET['snc'])) {
            if ($_GET['snc'] == 'ekleme_basarili') {
                echo '<div class="alert alert-success">Stok kaydı başarıyla eklendi.</div>';
            } elseif ($_GET['snc'] == 'ekleme_basarisiz') {
                echo '<div class="alert alert-danger">Stok kaydı eklenirken bir hata oluştu!</div>';
            } elseif ($_GET['snc'] == 'silme_basarili') {
                echo '<div class="alert alert-success">Stok kaydı başarıyla silindi.</div>';
            } elseif ($_GET['snc'] == 'silme_hatali') {
                echo '<div class="alert alert-danger">Stok kaydı silinirken bir hata oluştu!</div>';
            }
        }
        ?>

        <h3>Markete Ürün Ekle (Stok Tanımla)</h3>
        <form action="marketurunleriekle.php" method="post">
            <label for="market_id">Market Seç:</label>
            <select name="market_id" id="market_id" required>
            <?php
            $marketler = $database->select("marketler", "*");
            foreach ($marketler as $market) {
                echo '<option value="' . $market["id"] . '">' . $market["ad"] . '</option>';
            }
            ?>
            </select>
            
            <label for="urun_id">Ürün Seç:</label>
            <select name="urun_id" id="urun_id" required>
            <?php
            $urunler = $database->select("urunler", "*");
            foreach ($urunler as $urun) {
                echo '<option value="' . $urun["id"] . '">' . $urun["ad"] . '</option>';
            }
            ?></select>
            
            <label for="adet">Ürün Adedi (Stok):</label>
            <input type="text" id="adet" name="adet" placeholder="Örn: 150" required>
            
            <label for="eklenme_tarihi">Eklenme Tarihi:</label>
            <input type="date" id="eklenme_tarihi" name="eklenme_tarihi" value="<?php echo date('Y-m-d'); ?>" required>
            
            <div>
                <input type="submit" value="Kaydet">
                <input type="reset" value="Temizle">
            </div>
        </form>

        <?php 
            // İsimleri çözümlemek için market ve ürün listelerini çekelim
            $market_listesi = $database->select("marketler", ["id", "ad"]);
            $market_isimleri = [];
            foreach ($market_listesi as $m) {
                $market_isimleri[$m["id"]] = $m["ad"];
            }

            $urun_listesi = $database->select("urunler", ["id", "ad"]);
            $urun_isimleri = [];
            foreach ($urun_listesi as $u) {
                $urun_isimleri[$u["id"]] = $u["ad"];
            }

            $market_urunleri = $database->select("market_urunleri", "*");
            echo "<h4>Kayıtlı Stoklar</h4>";
            
            if (!empty($market_urunleri)) {
                echo "<table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Market Adı</th>
                        <th>Ürün Adı</th>
                        <th>Adet</th>
                        <th>Eklenme Tarihi</th>
                        <th>Aksiyon</th>
                    </tr>
                </thead>
                <tbody>";

                foreach ($market_urunleri as $m_urunler) {
                    $m_ad = isset($market_isimleri[$m_urunler["market_id"]]) ? $market_isimleri[$m_urunler["market_id"]] : "Bilinmeyen Market (ID: " . $m_urunler["market_id"] . ")";
                    $u_ad = isset($urun_isimleri[$m_urunler["urun_id"]]) ? $urun_isimleri[$m_urunler["urun_id"]] : "Bilinmeyen Ürün (ID: " . $m_urunler["urun_id"] . ")";
                    
                    echo "<tr>";
                    echo "<td>" . $m_urunler["id"] . "</td>";
                    echo "<td>" . $m_ad . "</td>"; 
                    echo "<td>" . $u_ad . "</td>";
                    echo "<td>" . $m_urunler["adet"] . " adet</td>";
                    echo "<td>" . date("d.m.Y", strtotime($m_urunler["eklenme_tarihi"])) . "</td>";
                    echo "<td><a href='marketurunlerisil.php?id=" . $m_urunler["id"] . "'>Sil</a></td>";
                    echo "</tr>";
                }

                echo "</tbody>
                </table>";
            } else {
                echo "<p style='color: var(--text-secondary);'>Sistemde kayıtlı stok girdisi bulunmuyor.</p>";
            }
        ?>
    </main>
</body>
</html>