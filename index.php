<?php
// Ejercicio 1: Serie Fibonacci
// $n -->Esta variable servira como el limiite para nuestra serie fibonacci
/*
  La siguiente funcion funciona de la siguiente forma:
    - la funcion recibe un numero entero posisitivo que nos indica hasta que numero se desea generar la serie
    - se inicializan dos variables que representan los dos primeros numeros de la serie
    - se crea un array vacio que almacenara los numeros de la serie
    - se utiliza un bucle for para iterar desde el 0 hasta n
    - en cada iteacion, se agrega el primer numero al array
    - se calcula el siguiente numero de la serie sumando los dos numeros actuales
    - se actualizan las variables para que el primer numeros sea el siguiente y el segundo numero sea el numero siguiente
    - al finalizar el bucle se retorna el array con la serie de fibonacci generada
*/

function generarFibonaci($n)
{
  $num1 = 0;
  $num2 = 1;
  $fibonacci = [];
  for ($i = 0; $i <= $n; $i++) {
    $fibonacci[] = $num1;
    $nextNum = $num1 + $num2;
    $num1 = $num2;
    $num2 = $nextNum;
  }

  return $fibonacci;
}

print_r(generarFibonaci(10));

// Ejercicio 2: Determinar si un numero es primo

/*
  La siguiente funcion funciona de la siguiente forma:
    - la funcion recibe un numero entero positivo
    - se verifica si el numero es menor o igual a 1, en ese caso no es primo
    - se verifica si el numero es 2, en ese caso es primo
    - se verifica si el numero es par, haciendo una division modulo 2, si el residuo es 0, no es primo es par y por lo tanto divisible por 2
    - se utiliza un buce for para iterar desde 3 hasta la raiz cuadrada del numero (), incrementando de 2 en 2 para saltar los numeros pares, cosa que verificamos anteriormente
    - en cada iteracion se verfica si el numero es divisible por el mismo, si es asi no es primo
    - si no se encuentra ningun divisior, se concluye que el numero es primo
    - finalmente se llama la funcion con un numero de ejemplo y se imprime el resultado
*/

function esPrimo($num)
{
  if ($num <= 1) {
    return "Los números menores o iguales a 1 no son primos";
  }

  if ($num == 2) {
    return "2 es el uniico número par primo";
  }

  if ($num % 2 == 0) {
    return "$num es un número par, no es primo";
  }

  for ($i = 3; $i <= sqrt($num); $i += 2) {
    if ($num % $i == 0) {
      return "Es divisible por $i, no es primo";
    }
  }

  return "Es un número primo";
}

echo esPrimo(9)."\n";


// Ejercicio 3: Verificar si una palabra es palindrimo

/*
  - la funcion recibe un argumento $texto que es la palabra o frase a verificar
  - se utiliza strtolower para convertir todo el texto en minusculas y preg_replace para eliminar cualquier caracater que no sea una letra o numero
  - se utiliza strrev para obtener la version invertida del texto
  - se compara el texto original con su version en reversa, si son iguales se retorna "es un palindromo", de lo contrario se retorna "no es un palindromo"
  - finalmente se llama la funcion con una frase de ejemplo o texto y se imprime el resultado
*/


function esPalindromo($texto){
  $texto = strtolower(preg_replace("/[^A-za-z0-9]/", "", $texto));
  $reversa = strrev($texto);
  if($texto === $reversa){
    return "$texto -->> Es un palindromo";
  } else {
    return "$texto -->> No es un palindromo";
  }
}

echo esPalindromo("reconocer")."\n";
