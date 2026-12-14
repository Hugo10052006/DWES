<?php
const PI = 3.14159265358979;
const E = 2.71828182845905;

$a = 12;
$b = 4;

echo "Suma: $a + $b = " . ($a + $b) . "<br>";
echo "Resta: $a - $b = " . ($a - $b) . "<br>";
echo "Multiplicación: $a * $b = " . ($a * $b) . "<br>";
echo "División: $a / $b = " . ($b != 0 ? $a / $b : "No se puede dividir entre 0") . "<br>";

echo "<br>Constantes:<br>";
echo "Número pi: " . PI . "<br>";
echo "Número e: " . E . "<br>";

echo "<br>Operaciones con las constantes:<br>";
echo "pi + e = " . (PI + E) . "<br>";
echo "pi - e = " . (PI - E) . "<br>";
echo "pi * e = " . (PI * E) . "<br>";
echo "pi / e = " . (PI / E) . "<br>";
?>
