<html>

<head>
    <meta charset="UTF-8">
    <title>NPIA</title>
    <link rel="stylesheet" href="/Mart/css/style.css<?php echo "?t=" . time(); ?>">
    <script src="/Mart/js/script.js<?php echo "?t=" . time(); ?>"></script>
    <script src="/Mart/js/angular.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Manrope:wght@300;400;600;700;800&display=swap" rel="stylesheet">
</head>

<?php include("template/" . (isset($_GET["T"]) ? $_GET["T"] : "def") . ".php"); ?>

</html>