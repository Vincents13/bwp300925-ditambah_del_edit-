<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
</head>

<body>
    <div style="width: 100%; height: 50px; background: black;color: white;">menubar</div>
    <div style="width: 100%; height: 250px; background: purple; color: white;">HIGHLIGHT</div>
    <div style="width: 10%; height: 300px; background: yellow;float: left;">
        <div id="menu1" style="margin-top: 10px;width: 80%; height: 50px; background:pink; color: black;">
            MENU 1
        </div>

        <div id="menu2" style="margin-top: 10px;width: 80%; height: 50px; background:pink; color: black;">
            MENU 2
        </div>
        <div id="menu3" style="margin-top: 10px;width: 80%; height: 50px; background:pink; color: black;">
            MENU 3
        </div>
        <div class="menu" style="margin-top: 10px;width: 80%; height: 50px; background:pink; color: black;">
            MENU 4
        </div>
        <div class="menu" style="margin-top: 10px;width: 80%; height: 50px; background:pink; color: black;">
            MENU 5
        </div>
    </div>
    <div id="wrapper" style="width: 90%; height: 300px; background: blue;float: left;">

    </div>

    <script>
        $(document).ready(function() {
            $("#menu1").click(function() {
                $.post("page2.php", function(hasil) {
                    $("#wrapper").html(hasil);
                });
            });
            $("#menu2").click(function() {
                $.post("page3.php", function(hasil) {
                    $("#wrapper").html(hasil);
                });
            });
            $("#menu3").click(function() {
                $.post("readme.txt", function(hasil) {
                    $("#wrapper").html(hasil);
                });
            });

        })
    </script>

</body>

</html>