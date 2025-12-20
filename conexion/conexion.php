<?php
$servidor="mysql:dbname=empresa;host=127.0.0.1";
$usuario ="root";
$password="Dylan072912.";

try{
    $pdo= new PDO($servidor, $usuario, $password);
    echo "Conectado...";

}catch(PDOException $e){
    echo "mala conexion :( " .$e->getMessage(); #devuelveme el error que dio 

}