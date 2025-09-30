<?php
//kita disini akan mendapatkan username
//cari kelengkapan data sesuai username yang dikirimkan
require_once('koneksi.php');
if(isset($_REQUEST["username"])){
    $kueri= "select * from member where username = :param";
    $stmt = $conn->prepare($kueri);
    $stmt->bindParam(":param",$_REQUEST["username"]);
    if($stmt->execute()){

        // karena ada banyak data yang mau dikembalikan
        // dan banyak data tersebut akan kita proses lagi
        
        $res =$stmt->fetch(PDO::FETCH_OBJ);

        echo json_encode($res);



    }else{
        echo json_encode(["mgs" => "gagal"]);
    }
}
?>