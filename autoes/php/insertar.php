<?php
//Array con las sexo esperados
$sexo_esperadas = array('hombre', 'mujer');
$pretende_comprar_esperadas = array('Coche', 'Moto');
$dni = filter_input(INPUT_POST, 'dni', FILTER_SANITIZE_SPECIAL_CHARS);
$nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_SPECIAL_CHARS);
$apellido = filter_input(INPUT_POST, 'apellido', FILTER_SANITIZE_SPECIAL_CHARS);
            
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$email = filter_var($email, FILTER_VALIDATE_EMAIL); // Validar
            
$contrasena = filter_input(INPUT_POST, 'contrasena', FILTER_SANITIZE_SPECIAL_CHARS);
$sexo = filter_input(INPUT_POST, 'sexo', FILTER_SANITIZE_SPECIAL_CHARS);
$pretende_comprar = filter_input(INPUT_POST, 'vehiculos', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);









if(empty($dni) || !preg_match("/^[XYZ]?\d{7,8}[A-Z]{1}$/", $dni) || strlen($dni) > 9){
    $errores[] = "<p style='color:red;'>ERROR: El dni no debe de estar vacío y debe ser un dni real.</p>" . "<br>";
}

if(empty($nombre) || strlen($nombre) > 20){
    $errores[] = "<p style='color:red;'>ERROR: El nombre no debe de estar vacío y menor que 20 caracteres.</p>" . "<br>";
}

if(empty($apellido) || strlen($apellido) > 40){
    $errores[] = "<p style='color:red;'>ERROR: El apellido no debe de estar vacío y menor que 40 caracteres.</p>" . "<br>";
}

if(empty($email)){
    $errores[] = "<p style='color:red;'>ERROR: El email no debe de estar vacío.</p>" . "<br>";
}

if(empty($contrasena) || strlen($apellido) > 9){
    $errores[] = "<p style='color:red;'>ERROR: El contrasena no debe de estar vacío y mayor que 9 caracteres.</p>" . "<br>";
}

if(empty($sexo) || !in_array($sexo, $sexo_esperadas)){
    $errores[] = "<p style='color:red;'>ERROR: El sexo no debe de estar vacío y debe ser hombre o mujer.</p>" . "<br>";
}

if(empty($pretende_comprar) || !empty(array_diff($pretende_comprar,$pretende_comprar_esperadas))){
    $errores[] = "<p style='color:red;'>ERROR: El vehiculos no debe de estar vacío y debe ser moto y/o coche.</p>" . "<br>";
}else{
  $pretende_comprar = implode(",",$pretende_comprar);  
}

if(empty($errores)){

    try{

        $base = new PDO('mysql:host=localhost; dbname=autoses','root','Chelsea.fc1');
        $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $base->exec("SET CHARACTER SET utf8");

        $sql="INSERT INTO cliente (dni,nombre,apellido,email,contrasena,sexo,pretende_comprar)"
                        . "VALUES(:dni,:nombre,:apellido,:email,SHA2(:contrasena,256),:sexo,:pretende_comprar)";

        $resultado=$base->prepare($sql);
        $resultado->execute(array(":dni"=>$dni, ":nombre"=>$nombre, ":apellido"=>$apellido,
            ":email"=>$email, ":contrasena"=>$contrasena, ":sexo"=>$sexo,
            ":pretende_comprar"=>$pretende_comprar));

        session_start();
        $_SESSION["nombre"]=$nombre;
        header("location:../indexLogin.php");
       //Realizamos una consulta
    } catch (Exception $e) {
        die("Error " . $e->getMessage());
    }
}else{
    
    foreach($errores as $error){
        echo $error;
    }
    
}

