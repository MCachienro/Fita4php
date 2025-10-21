<?php
session_start();

echo "<h1>COINCIDÈNCIES</h1>";
echo '<a href="ex42pag1.php">Torna a la pàgina 1</a><br><br>';

if (isset($_SESSION['frase1']) && isset($_POST['frase2'])) {
    $frase1 = $_SESSION['frase1'];
    $frase2 = $_POST['frase2'];

    // Desmuntar les frases en paraules (separades per espais o signes de puntuació)
    $paraules1 = preg_split('/[\s,.\-!?:;]+/', strtolower(trim($frase1)));
    $paraules2 = preg_split('/[\s,.\-!?:;]+/', strtolower(trim($frase2)));

    // Buscar coincidències
    $coincidencies = array_intersect($paraules1, $paraules2);
    $coincidencies = array_filter($coincidencies); // Eliminar buits

    if (count($coincidencies) > 0) {
        foreach ($coincidencies as $paraula) {
            echo "La paraula <strong>$paraula</strong> està a les dues frases.<br>";
        }
    } else {
        echo "No hi ha cap coincidència.";
    }
} else {
    echo "Falten dades per comparar.";
}
?>
