<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORMULARIO</title>

</head>
<link rel="stylesheet" href="style.css">

<body>
    <div name="formulario" class="formulario">
    
    <form action="" method="get">
        <h2>Formulario</h2><br>
        <label for="Nombre">Nombre:</label>
        <input type="text" name="Nombre"placeholder= " ingresar Nombre" ><br>

        <label for="Apellido">Apellido:</label>
        <input type="text"  name="Apellido" placeholder= " Ingresar Apellido"><br>

        <label for="Telefono">Telefono:</label>
        <input type="number" name="Telefono" name="Telefono" placeholder= "Ingresar Telefono" ><br>
        <label for="Correo">Correo:</label>
        <input type="email" name="Correo"placeholder= " Ingresar Correo"><br>
        
        <label for="Direccion">Direccion:</label>
        <input type="text" name="Direccion" placeholder= " Ingresar Direccion"><br>

        <button type="submit" name="registrar">REGISTRAR</button><br>


    </form>

<div class="resultado">
<?php

$Nombre = $_GET["Nombre"];
$Apellido = $_GET["Apellido"];
$Telefono = $_GET["Telefono"];
$Correo = $_GET["Correo"];
$Direccion = $_GET["Direccion"];
$errores = array();
 

if (empty($Nombre)){
    $errores[] = "El campo Nombre es obligatorio.";
}elseif(!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/",$Nombre)){
    $errores[] = "El campo Nombre solo puede contener letras.";
    
}

if (empty($Apellido)){
    $errores[] = "El campo Apellido es obligatorio.";

}elseif(!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/",$Apellido)){
    $errores[] = "El campo Apellido solo puede contener letras.";
    }

if (!filter_var($Correo,FILTER_VALIDATE_EMAIL)){
$errores[] = "El formato del correo es incorrecto."; }


if (empty($Telefono)){
    $errores[] = "El campo Telefono es obligatorio.";

}elseif(!preg_match("/^\+?[0-9]{7,15}$/",$Telefono)){
    $errores[] = "El Telefono es incorrecto.";
   
}

if (empty($Direccion)) {
        $errores[] = "El Campo Direccion es obligatorio";
    } elseif (!preg_match("/^[a-zA-Z0-9\s.,-]+$/", $Direccion)) {
        $errores[] = "La Direccion contiene caracteres no permitidos.";
    }

if (!empty($errores )){
    foreach ($errores as $error){
        echo "<p>$error</p>";
    }
   }else{
        echo "<h3>Datos Registrados:</h3>";
        echo "<p>Nombre: $Nombre</p>";
        echo "<p>Apellido: $Apellido</p>";
        echo "<p>Telefono: $Telefono</p>";
        echo "<p>Correo: $Correo</p>";
        echo "<p>Direccion: $Direccion</p>";
    }


?>



</div>

</body>
</html>