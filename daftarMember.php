<?php
require_once("koneksi.php");

$kueri = "select username, nama, alamat, kota_nama 
              from member, kota
              where member.kota=kota.kota_kode";
$stmt = $conn->prepare($kueri);

if ($stmt->execute()) {
    $res = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<table cellpadding='5' cellspacing='0' border='1'>";
    echo "<tr><th>Username</th><th>Nama</th><th>Alamat</th><th>Kota</th><th>Action</th></tr>";

    foreach ($res as $baris) {
        echo "<tr>";
        echo "<td>" . $baris["username"] . "</td>";
        echo "<td>" . $baris["nama"] . "</td>";
        echo "<td>" . $baris["alamat"] . "</td>";
        echo "<td>" . $baris["kota_nama"] . "</td>";
        echo "<td>";
        echo "<input type='button' value='Edit' titip='".$baris["username"]."'>&nbsp;";
        echo "<input type='button' value='Del' titip='".$baris["username"]."'>";   
        echo "</td>";
        echo "</td>";
    }

    echo "</table>";

}
?>

<script>
    $(document).ready(function(){   
        $("input[value='Edit']").click(function(){
            kode = $(this).attr("titip");
            $.post("getData.php",{
                username: kode
            },function(hasil){
                obj = JSON.parse(hasil);
                $("#edUser").val(obj.username);
                $("#ednama").val(obj.nama);
                $("#edAlamat").val(obj.alamat);
                $("#cbKota").val(obj.kota);
            });
        });
        $("input[value='Del']").click(function(){
            kode = $(this).attr("titip");
            $.post("delete.php",{
                username: kode
            },function(hasil){
                obj = JSON.parse(hasil);
                if(obj.mgs == "sukses"){
                    reloadTable();
                }
            });
        });
    });


</script>