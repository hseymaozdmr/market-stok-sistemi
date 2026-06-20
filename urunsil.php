<?php

include("dbcon.php");
if(isset($_GET["id"])){
    $data = $database->delete ("urunler", ["id"=>$_GET["id"]]);
    if (($data->rowCount())>0){
        header("Location:urunler.php?snc=silme_basarili");
    }else{
        header("Location:urunler.php?snc=silme_hatali");
    }
}

?>