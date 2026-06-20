<nav class="sidebar">
    <div class="sidebar-header">
        <h2>Market Paneli</h2>
    </div>
    <div class="sidebar-menu">
        <?php
        $current_page = basename($_SERVER['PHP_SELF']);
        ?>
        <a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">Ana Sayfa</a>
        <a href="urunler.php" class="<?php echo $current_page == 'urunler.php' ? 'active' : ''; ?>">Ürün Yönetimi</a>
        <a href="marketler.php" class="<?php echo $current_page == 'marketler.php' ? 'active' : ''; ?>">Market Yönetimi</a>
        <a href="market_urunleri.php" class="<?php echo $current_page == 'market_urunleri.php' ? 'active' : ''; ?>">Ürün-Market Stok</a>
    </div>
</nav>