<?php
//Calculadora de Descuentos 

function calcularDescuento($precio, $categoria){

    $categoria = "electronica";

    switch ($categoria){
        case "electronica":
        $descuento = 0.15;
        break;

        case "ropa":
        $descuento = 0.10;
        break;

        case "alimentacion":
        $descuento = 0.05;
        break;

        default:
        $descuento = 1;

    }

 $precioFinal = $precio - ($precio * $descuento);
    return $precioFinal;
}
echo "El precio final con descuento es: " . calcularDescuento(200, "electronica");




//El Juego "FizzBuzz"

function fizzbuzz($numero){

if ($numero % 3 == 0 && $numero % 5 == 0){
    return "FizzBuzz";
} elseif ($numero % 3 == 0) {
    return "Fizz";
} elseif ($numero % 5 == 0) {
    return "Buzz";
} else {
    return $numero;
}

}
echo fizzbuzz(15);


//Validador de contrasena

function validarContrasena($contrasena) {

    if (strlen($contrasena) >= 8 && preg_match('/[A-Z]/', $contrasena) && preg_match('/[0-9]/', $contrasena)) {
        return "Contraseña FUERTE";
    } elseif (strlen($contrasena) >= 8 && (preg_match('/[A-Z]/', $contrasena) || preg_match('/[0-9]/', $contrasena))) {
        return "Contraseña MEDIA";
    } elseif (strlen($contrasena) < 8) {
        return "Contraseña DÉBIL";
    } else {
        return "Contraseña DÉBIL";
    }
}

echo validarContrasena("Oskar1234");


//Encontrar el valor maximo
function encontrarMayor($array) {
    $mayor = $array[0]; // Tomamos el primer valor del array

    foreach ($array as $numero) {
        if ($numero > $mayor) {
            $mayor = $numero;
        }
    }

    return $mayor;
}

echo "El número mayor es: " . encontrarMayor([3, 5, 7, 2, 8, -1]);


//Filtrar usuarios por criterio
$usuarios = [
    ['nombre' => 'Ana', 'edad' => 25, 'activo' => true],
    ['nombre' => 'Juan', 'edad' => 17, 'activo' => true],
    ['nombre' => 'Pedro', 'edad' => 35, 'activo' => false],
    ['nombre' => 'Sofía', 'edad' => 22, 'activo' => true]
];

function filtrarUsuarios($usuarios){
    return $usuarios['edad'] >= 18 && $usuarios['activo'] == true;
}

$mayores = array_filter($usuarios, "filtrarUsuarios");

foreach ($mayores as $usuario) {
    echo $usuario['nombre'] . "<br>";
}

