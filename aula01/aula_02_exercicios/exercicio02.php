<?php
$nota1 = 4;
$nota2= 10;
$nota3 = 2;

echo "nota 1: " . $nota1 . "<br> Nota 2: " . $nota2 . "<br> Nota 3: " . $nota3 . "<br> <br>";
$media = ($nota1 + $nota2 + $nota3) / 3 ;

if($media >= 6) {
    $resultado = "aprovado";
} else {
    $resultado = "reprovado";
}

echo "media: " . $media . " - " . $resultado;
?>