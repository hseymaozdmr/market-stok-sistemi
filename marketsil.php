<?php

include("dbcon.php");
if(isset($_GET["id"])){
    $data = $database->delete ("marketler", ["id"=>$_GET["id"]]);
    if (($data->rowCount())>0){
        header("Location:marketler.php?snc=silme_basarili");
    }else{
        header("Location:marketler.php?snc=silme_hatali");
    }
}

?>