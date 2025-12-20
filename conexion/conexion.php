<?php
$servidor="mysql:dbname=empresa;host=127.0.0.1";
$usuario ="root";
$password="Dylan072912.";

try{
    // array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8") para que reconozca los acentos
    // array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8" es opcional pero recomendado
    $pdo= new PDO($servidor, $usuario, $password ,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    echo "Conectado...";

}catch(PDOException $e){
    echo "mala conexion :( " .$e->getMessage(); #devuelveme el error que dio 

}