<?php

//  if-else
$numero = 5;
if ($numero > 0) {
    echo "El número $numero es positivo.\n\n";
} elseif ($numero < 0) {
    echo "El número $numero es negativo.\n\n";
} else {
    echo "El número es cero.\n\n";
}

//  for
echo "Números del 1 al 10:\n";
for ($i = 1; $i <= 10; $i++) {
    echo $i . " ";
}
echo "\n\n";

//  while
$contador = 1;
$suma = 0;
while ($contador <= 100) {
    $suma += $contador;
    $contador++;
}
echo "La suma de los números del 1 al 100 es: $suma\n\n";

//  switch
$dia_numero = 3;
switch ($dia_numero) {
    case 1:
        echo "Día $dia_numero: Lunes\n";
        break;
    case 2:
        echo "Día $dia_numero: Martes\n";
        break;
    case 3:
        echo "Día $dia_numero: Miércoles\n";
        break;
    case 4:
        echo "Día $dia_numero: Jueves\n";
        break;
    case 5:
        echo "Día $dia_numero: Viernes\n";
        break;
    case 6:
        echo "Día $dia_numero: Sábado\n";
        break;
    case 7:
        echo "Día $dia_numero: Domingo\n";
        break;
    default:
        echo "Número de día no válido.\n";
}
echo "\n";

//  array
$nombres = ["Ana", "Beto", "Carlos", "Diana"];
echo "Lista de nombres:\n";
foreach ($nombres as $nombre) {
    echo "Nombre: $nombre\n";
}

?>