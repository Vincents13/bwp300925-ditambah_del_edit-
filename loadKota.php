
<?php

require_once("koneksi.php");

if (isset($_REQUEST["kode"])) {
    $kueri = "select * from kota where provinsi_kode=:param";
    $stmt = $conn->prepare($kueri);
    $stmt->bindParam(":param", $_REQUEST["kode"]);

    if ($stmt->execute()) {
        $res = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($res as $baris) {
            echo "<option value='" . $baris["kota_kode"] . "'>" . $baris["kota_nama"] . "</option>";
        }
    }
}

?>
