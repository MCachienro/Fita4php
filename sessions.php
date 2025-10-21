<?php
session_start();

echo "<p>Usuari: ".$_SESSION["usuari"]."</p>";

if (isset($_POST['usuari'])) {
    $_SESSION['usuari'] = $_POST["usuari"];
}
?>

<p>Sessions...</p>

<a href="sem2.php">Pàgina2</a>
<form method="post">
    User: <input type="text" name="usuari">
    <input type="submit">
</form>