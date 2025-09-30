<?php

require_once("koneksi.php");
$kueri = "select * from provinsi";
$stmt = $conn->prepare($kueri);
if ($stmt->execute()) {
    $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($res as $baris) {                  
        echo "<option value='" . $baris["provinsi_kode"] . "'>" . $baris["provinsi_nama"] . "</option>";
    }
}
