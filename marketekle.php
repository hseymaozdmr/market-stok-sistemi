<?php
include("dbcon.php");
//ad, adres, telefon, eposta
$ad="";
$adres="";
$telefon="";
$eposta="";

//soldakiler en yukarıda tanımladıklarımız . sağdakiler formdan gelen 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ad = $_POST["ad"];
    $adres = $_POST["adres"];
    $telefon = $_POST["telefon"];
    $eposta = $_POST["eposta"];

    // Kullanıcıyı veritabanına ekle
    //Soldaki değerler, veritabanındaki sütun adları, sağdaki değerler ise formdan gelen kullanıcının verileridir.
    $database->insert("marketler", [
        "ad" => $ad,
        "adres" => $adres,
        "telefon" =>$telefon,
        "eposta" => $eposta
    ]);

    $market_id = $database->id(); // Eklenen kullanıcının ID'si

    // Başarıyla ekleme işlemi
    if ($market_id > 0) {
        header("Location: marketler.php?snc=ekleme_basarili");
    } else {
        header("Location: marketler.php?snc=ekleme_basarisiz");
    }
}
?>