<?php

session_start();

if(!isset($_SESSION["nombre"])){
   header("location:../../index.php"); 
}else{
   header("location:../../indexLogin.php");
}

