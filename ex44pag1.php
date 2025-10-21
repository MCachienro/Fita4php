<?php
session_start();
if (!isset($_SESSION['text'])) $_SESSION['text'] = "";
if (isset($_POST['nou_text'])) {
    $_SESSION['text'] .= htmlspecialchars($_POST['nou_text']) . "\n\n";
}
?>
<!DOCTYPE html>
<html lang="ca"> 
<head>
<meta charset="UTF-8">
<title>Acumulador de text</title>
</head>
<body>
<h1>Acumulador de text</h1>
<form method="post" action="">
    <textarea name="nou_text" rows="4" cols="50"></textarea><br><br>
    <input type="submit" value="Enviar">
</form>
<h2>Text acumulat:</h2>
<pre><?php echo $_SESSION['text']; ?></pre>
</body>
</html>
