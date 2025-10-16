<?php
// 1. Declarar una variable llamada $nombre y asignarle el nombre
$nombre = "Gonzalo Gilabert"; 

// 2. Imprimir un saludo utilizando la función echo
echo "Hola, mi nombre es " . $nombre . ".<br>"; 

// 3. Definir una constante llamada PI con el valor 3.1416
define("PI", 3.1416); 

// 4. Mostrar el valor de la constante en pantalla
echo "El valor de la constante PI es: " . PI . ".<br>"; 

// 5. Demostrar que PHP es sensible a mayúsculas y minúsculas en variables
$prueba = "Variable con 'p' minúscula"; 
$Prueba = "Variable con 'P' mayúscula"; 
echo "El valor de \$prueba es: " . $prueba . ".<br>"; 
echo "El valor de \$Prueba es: " . $Prueba . ".<br>"; 
?>