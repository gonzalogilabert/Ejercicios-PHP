<?php
$entero = 100; 
$flotante = 45.99; 
$cadena = "Clase de PHP Básico"; 
$booleano = false; 

echo "<h2>1. Tipos de Variables y var_dump()</h2>";
var_dump($entero); 
echo "<br>";
var_dump($flotante);
echo "<br>";
var_dump($cadena);
echo "<br>";
var_dump($booleano);
echo "<br>";

echo "<hr>";

// 2. Array Asociativo

$persona = [
    "nombre" => "Gonzalo Gilabert",
    "edad" => 22,
    "ciudad" => "Sevilla"
];

echo "<h2>2. Array Asociativo (Información de Persona)</h2>";
echo "Nombre: " . $persona["nombre"] . "<br>";
echo "Edad: " . $persona["edad"] . "<br>";
echo "Ciudad: " . $persona["ciudad"] . "<br>";

echo "<hr>";

//3. Constante

define("DAW", "Programación PHP");

echo "<h2>3. Constante</h2>";
echo "El nombre del curso es: " . DAW . "<br>";

echo "<hr>";

// 4. Función para Sumar Elementos de un Array

function sumarElementos(array $numeros): int {
    
    return array_sum($numeros); 
}

echo "<h2>4. Función para Sumar Array</h2>";
echo "El array de números es: [" . implode(", ", $numeros_ejemplo) . "]<br>";
echo "La suma de los elementos del array es: " . $resultado_suma . "<br>"; 

echo "<hr>";

// 5. Variable con valor null y verificación
$variable_nula = null; 
$es_nulo = is_null($variable_nula);

echo "<h2>5. Verificación de Null</h2>";
echo "La variable \$variable_nula contiene el valor: **" . var_export($variable_nula, true) . "**<br>";
echo "Resultado de **is_null()**: " . ($es_nulo ? "TRUE" : "FALSE") . "<br>";
?>