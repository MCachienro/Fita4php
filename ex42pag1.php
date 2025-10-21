<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>ENREGISTRA FRASE</title>
</head>
<body>
    <h1>ENREGISTRA FRASE</h1>
    <form action="ex42pag2.php" method="post">
        <label for="frase1">Introdueix una frase:</label><br>
        <input type="text" name="frase1" id="frase1" required>
        <br><br>
        <input type="submit" value="Enviar">
    </form>
</body>
</html>
