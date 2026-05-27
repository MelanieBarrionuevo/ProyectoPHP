<?php
//1. Sintaxis y semantica activamos el modo tipado estricto de la version de PHP 8.x

declare(strict_types=1);

//verificamos los datos que llegan desde el formulario a traves del metodo POST
if($_SERVER ["REQUEST_METHOD"] == "POST"){
    //2. RECEPCION Y CONVERSION DE LOS TIPOS DE DATOS (CASTEO)
    $componenteRecibido = $_POST['componente'] ?? '';
    //convertimos al string en un numero entero
    $cantidad = (int) ($_POST['cantidad'] ?? 0);
    //checkbox
    $esInstitucional = isset($_POST['institucional']) ? true : false;

    //estructuras de control
    //vamos a utilizar una funcion que se llama math que es un equivalente a lo que hace un switch
    $precioUnitario = match($componenteRecibido) {
        'procesador' => 350.50,
        'ram' => 85.00,
        'almacenamiento' => 160.75,
        default => 0.00,
    };
    //calculo matematico con operadores y expresiones
    $subtotal = $precioUnitario * $cantidad;
    //descuento
    $descuento = 0.0;

    //if para la logia del negocio
    if($esInstitucional){
        $descuento = $subtotal - $descuento;
    }

    $totalPagar = $subtotal - $descuento;

    //imprimir la salida del html
}

?>