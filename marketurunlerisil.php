<?php

include("dbcon.php");
if(isset($_GET["id"])){
    $data = $database->delete ("market_urunleri", ["id"=>$_GET["id"]]);
    if (($data->rowCount())>0){
        header("Location:market_urunleri.php?snc=silme_basarili");
    }else{
        header("Location:market_urunleri.php?snc=silme_hatali");
    }
}

?>