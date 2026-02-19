<?php
$nota = 4;
if ($nota >= 6) {
    echo "aprovado";
} else {
    echo "reprovado";
}
echo "<br>";
for ($i= 1; $i <= 10; $i++){
    echo "numero " . $i . " ==> ";
    if (($i % 2) == 0) {
        echo "reprovado" . "<br>";
    } else {
        echo "aprovado" . "<br>";
    }
}
?>