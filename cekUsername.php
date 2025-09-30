<?php
require_once("koneksi.php");

if (isset($_REQUEST["username"])) {
    $kueri = "select * from member where username= :param";
    $stmt = $conn->prepare($kueri);
    $stmt->bindParam(":param", $_REQUEST["username"]);
    if ($stmt->execute()) {
        if ($stmt->rowCount() > 0) {
            echo "<label style='color: red;'>username sudah terdaftar</label>";
        } else {
            echo "<label style='color: green;'>username tersedia</label>";
        }
    }
}
