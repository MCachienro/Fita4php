<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pàgina2</title>
</head>
<body>
    
    <?php
    session_start();
    $_SESSION["ocult"] = $_POST["ocult"];
    ?>
    <p>NOMBRE ENREGISTRAT: <?php echo $_SESSION["ocult"]; ?></p>
    <a href="ex41pagina3.php">Endevinar</a>

</body>
</html>