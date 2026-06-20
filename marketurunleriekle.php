<?php
include("dbcon.php");
//market_id, urun_id, adet, eklenme_tarihi
$market_id="";
$urun_id="";
$adet="";
$eklenme_tarihi="";

//soldakiler en yukarıda tanımladıklarımız . sağdakiler formdan gelen 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $market_id= $_POST["market_id"];
    $urun_id= $_POST["urun_id"];
    $adet= $_POST["adet"]; 
    $eklenme_tarihi= $_POST["eklenme_tarihi"];

    // Kullanıcıyı veritabanına ekle
    //Soldaki değerler, veritabanındaki sütun adları, sağdaki değerler ise formdan gelen kullanıcının verileridir.
    $database->insert("market_urunleri", [
        "market_id" => $market_id,
        "urun_id" => $urun_id,
        "adet" =>$adet,
        "eklenme_tarihi" => $eklenme_tarihi
    ]);

    $market_urunleri_id = $database->id(); // Eklenen kullanıcının ID'si

    // Başarıyla ekleme işlemi
    if ($market_urunleri_id > 0) {
        header("Location: market_urunleri.php?snc=ekleme_basarili");
    } else {
        header("Location: market_urunleri.php?snc=ekleme_basarisiz");
    }
}
?>