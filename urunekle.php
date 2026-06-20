<?php
include("dbcon.php");
//ad, kod, fiyat, tur
$ad="";
$kod="";
$fiyat=0;
//$tur="";

//soldakiler en yukarıda tanımladıklarımız . sağdakiler formdan gelen 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ad = $_POST["ad"];
    $kod = $_POST["kod"];
    $fiyat = $_POST["fiyat"];
    //$tur = $_POST["tur"];

    // Kullanıcıyı veritabanına ekle
    //Soldaki değerler, veritabanındaki sütun adları, sağdaki değerler ise formdan gelen kullanıcının verileridir.
    $database->insert("urunler", [
        "ad" => $ad,
        "kod" => $kod,
        "fiyat" =>$fiyat,
        //"tur_id" => $tur
    ]);

    $urun_id = $database->id(); // Eklenen kullanıcının ID'si

    // Başarıyla ekleme işlemi
    if ($urun_id > 0) {
        header("Location: urunler.php?snc=ekleme_basarili");
    } else {
        header("Location: urunler.php?snc=ekleme_basarisiz");
    }
}
?>