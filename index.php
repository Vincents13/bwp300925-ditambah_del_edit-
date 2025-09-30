<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
</head>

<body>

</body>
<H1>registrasi</H1>
<?php require_once("koneksi.php"); ?>
<table>
    <tr>
        <td>Username</td>
        <td>:</td>
        <td><input type="text" name="edUser" id="edUser"></td>
        <td id="errorUser"></td>
    </tr>
    <tr>
        <td>Nama</td>
        <td>:</td>
        <td><input type="text" name="ednama" id="ednama"></td>
        <td></td>
    </tr>
    <tr>
        <td>Password</td>
        <td>:</td>
        <td><input type="password" name="edPass" id="edPass"></td>
        <td></td>
    </tr>
    <tr>
        <td>Alamat</td>
        <td>:</td>
        <td><input type="text" name="edAlamat" id="edAlamat"></td>
        <td></td>
    </tr>
    <tr>
        <td>Provinsi</td>
        <td>:</td>
        <td>
            <select name="cbProvinsi" id="cbProvinsi"></select>
        </td>
        <td></td>
    </tr>
    <tr>
        <td>Kota</td>
        <td>:</td>
        <td>
            <select name="cbKota" id="cbKota"></select>
        </td>
        <td></td>
    </tr>
    <tr>
        <td colspan="4"><input type="button" id="btnRegister" value="Sign Up"></td>
    </tr>
</table>
<br><br>
<div id="wrapper">

</div>
<script>
    function reloadTable() {
        $.post("daftarMember.php", function(hasil) {
            $("#wrapper").html(hasil);
        });
    }
    $(document).ready(function() {
        reloadTable();
        //load provinsi nya
        $.post("loadProvinsi.php", function(hasil) {
            $("#cbProvinsi").html(hasil);
        });

        $("#edUser").change(function() {
            kode = $("#edUser").val();

            $.post("cekUsername.php", {
                username: kode
            }, function(hasil) {
                $("#errorUser").html(hasil);
            });
        });
        $("#cbProvinsi").change(function() {
            provinsi = $("#cbProvinsi").val();
            $.post("loadKota.php", {
                kode: provinsi
            }, function(hasil) {
                $("#cbKota").html(hasil);
            });
        });

        $("#btnRegister").click(function() {
            p1 = $("#edUser").val();
            p2 = $("#edPass").val();
            p3 = $("#ednama").val();
            p4 = $("#edAlamat").val();
            p5 = $("#cbKota").val();
            $.post("simpan.php", {
                user: p1,
                pass: p2,
                nama: p3,
                alamat: p4,
                kota: p5,
                status: "INSERT"
            }, function(hasil) {
                reloadTable();
            });
        });

    });
</script>

</html>