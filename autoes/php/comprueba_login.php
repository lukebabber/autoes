<?php
//Saneo los datos POST
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$email = filter_var($email, FILTER_VALIDATE_EMAIL); // Validar
$contrasena = filter_input(INPUT_POST, 'contrasena', FILTER_SANITIZE_SPECIAL_CHARS);
try{
   $base = new PDO('mysql:host=localhost; dbname=autoses','root','Chelsea.fc1');
   $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
   $base->exec("SET CHARACTER SET utf8");
   if(!empty($email) && !empty($contrasena)){
        //Realizamos una consulta
        $consulta="SELECT * FROM cliente WHERE email=:email AND contrasena=SHA2(:contrasena,256)";
        //Preparamos la consulta en una variable
        $resultados= $base->prepare($consulta);
        $resultados->bindValue(":email",$email);
        $resultados->bindValue(":contrasena",$contrasena);
        $resultados->execute();
        $cliente = $resultados->fetchAll(PDO::FETCH_ASSOC);



        $num_registros = $resultados->rowCount();

        if($num_registros!=0){
            session_start();
            $_SESSION["nombre"]=$cliente[0]["nombre"];
            header("location:../indexLogin.php");


        }else {
             echo $contrasena; 
        }
   } else {
       echo $contrasena;  
   }
} catch (Exception $e) {
    die("Error " . $e->getMessage());
}

