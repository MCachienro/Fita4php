<?php
session_start();

if (isset($_POST['frase1'])) {
    $_SESSION['frase1'] = $_POST['frase1'];
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>ENREGISTRA FRASE 2</title>
</head>
<body>
    <h1>ENREGISTRA FRASE 2</h1>
    <form action="ex42pag3.php" method="post">
        <label for="frase2">Introdueix una altra frase:</label><br>
        <input type="text" name="frase2" id="frase2" required>
        <br><br>
        <input type="submit" value="Comparar">
    </form>
</body>
</html>
