<?php
session_start();
if (!isset($_SESSION['text'])) $_SESSION['text'] = "";
if (isset($_GET['lletra'])) $_SESSION['text'] .= $_GET['lletra'];
if (isset($_GET['reset'])) $_SESSION['text'] = "";
?>
<!DOCTYPE html>
<html lang="ca">
<head>
<meta charset="UTF-8">
<title>Màquina de escriure virtual</title>
</head>
<body>
<h1>Màquina de escriure virtual</h1>
<input type="text" value="<?php echo htmlspecialchars($_SESSION['text']); ?>" readonly><br><br>
<?php
$abecedari = range('A', 'Z');
foreach ($abecedari as $lletra) {
    echo "<a href='?lletra=$lletra'>$lletra</a> ";
}
?>
<br><br>
<a href="?reset=1">Esborrar tot</a>
</body>
</html>
