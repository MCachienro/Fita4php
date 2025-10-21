<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pàgina3</title>
</head>
<body>

   
     <?php
    session_start();
    if (isset($_POST["endevina"])) {
        $endevina = $_POST["endevina"];
        $ocult = $_SESSION["ocult"];
        if ($endevina < $ocult) {
            echo "<p>El nombre és major</p>";
        } elseif ($endevina > $ocult) {
            echo "<p>El nombre és menor</p>";
        } else {
            echo "<p>Felicitats! Has encertat el nombre ocult: $ocult</p>";
            echo '<a href="ex41pag1.php">Jugar de nou</a>';
            // Unset the session variable to start a new game
            unset($_SESSION["ocult"]);
            exit; // Exit to prevent showing the form again
        }
    }
    ?>
    <form method="post">
        <label for="endevina">Endevina el nombre:</label>
        <input type="number" name="endevina" required>
        <input type="submit" value="Comprovar">
    </form>
    <a href="ex41pag1.php">Reiniciar el joc</a>
    

</body>
</html>