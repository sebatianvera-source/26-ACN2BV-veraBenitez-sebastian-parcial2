<?php
    $protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http'; 

    $BASE_URL = $protocolo . '://' . $_SERVER['HTTP_HOST'] . '/26-ACN2BV-veraBenitez-sebastian-parcial2/';

    $host = "localhost";
    $user = "root";
    $pass = "";
    $baseDeDatos = "storeDB";
    $puerto = "3306";

    $conexion = mysqli_connect($host, $user, $pass, $baseDeDatos, $puerto);

    if (!$conexion) {
        die("Error al conectar..." . mysqli_connect_error());
    }
?>