<?php
$num1 = 20;
$num2 = 7;

// Defina dos variables con valores numéricos y realice operaciones aritméticas básicas (suma, resta, multiplicación, división, módulo).
echo "Operaciones Aritméticas:\n";
echo "Suma ($num1 + $num2): " . ($num1 + $num2) . "\n";
echo "Resta ($num1 - $num2): " . ($num1 - $num2) . "\n";
echo "Multiplicación ($num1 * $num2): " . ($num1 * $num2) . "\n";
echo "División ($num1 / $num2): " . ($num1 / $num2) . "\n";
echo "Módulo ($num1 % $num2): " . ($num1 % $num2) . "\n\n";

// Use operadores de comparación para verificar si una variable es mayor, menor o igual que la otra.
echo "Operadores de Comparación:\n";
echo "$num1 > $num2: " . ($num1 > $num2 ? 'Verdadero' : 'Falso') . "\n";
echo "$num1 < $num2: " . ($num1 < $num2 ? 'Verdadero' : 'Falso') . "\n";
echo "$num1 == $num2: " . ($num1 == $num2 ? 'Verdadero' : 'Falso') . "\n\n";

// Usa un operador ternario para determinar si una variable es par o impar. 
$resultado_par_impar = ($num1 % 2 == 0) ? "El número $num1 es par." : "El número $num1 es impar.";
echo "Operador Ternario:\n";
echo $resultado_par_impar . "\n\n";

// Aplica operadores lógicos para verificar si ambas variables son mayores de 10 y muestra un mensaje dependiendo del resultado.
echo "Operadores Lógicos:\n";
if ($num1 > 10 && $num2 > 10) {
    echo "Ambas variables son mayores de 10.\n";
} else {
    echo "Al menos una de las variables no es mayor de 10.\n";
}
echo "\n";

// Implementa operadores de incremento y decremento y muestra cómo cambian los valores de las variables.
echo "Operadores de Incremento y Decremento:\n";
echo "Valor inicial de \$num1: $num1\n";
$num1++;
echo "Después de incremento (\$num1++): $num1\n";

echo "Valor inicial de \$num2: $num2\n";
$num2--;
echo "Después de decremento (\$num2--): $num2\n";

?>