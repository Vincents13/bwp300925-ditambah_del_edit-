<?php
//kita disini akan mendapatkan username
//cari kelengkapan data sesuai username yang dikirimkan
require_once('koneksi.php');
if(isset($_REQUEST["username"])){
    $kueri= "delete from member where username = :param";
    $stmt = $conn->prepare($kueri);
    $stmt->bindParam(":param",$_REQUEST["username"]);
    if($stmt->execute()){

        echo json_encode(["mgs" => "sukses"]);
    }else{
        echo json_encode(["mgs" => "gagal"]);
    }
}
?>