<?php

require_once("koneksi.php");
if (isset($_REQUEST["status"])) {
    if ($_REQUEST["status"] == "INSERT") {
        $kueri = "insert into member (username,password,nama,alamat,kota) values(:param1,:param2,:param3,:param4,:param5)";
        $stmt = $conn->prepare($kueri);
        $stmt->bindParam(":param1", $_REQUEST["user"]);
        $stmt->bindParam(":param2", $_REQUEST["pass"]);
        $stmt->bindParam(":param3", $_REQUEST["nama"]);
        $stmt->bindParam(":param4", $_REQUEST["alamat"]);
        $stmt->bindParam(":param5", $_REQUEST["kota"]);
        if ($stmt->execute()) {
            echo "Data baru berhasil disimpan!";
        } else {
            echo "Gagal Simpan!";
        }
    }
}
