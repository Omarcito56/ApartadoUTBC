<?php

    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: GET, POST, PUT");
    header("Access-Control-Allow-Headers: Content-Type");

	//$host="localhost";
	//$port=3306;
	//$socket="";
	//$user="utbusinesscenter_bcUT";
	//$password="SIS01gojv!@";
	//$dbname="utbusinesscenter_dbBC";

	//$con = new mysqli($host, $user, $password, $dbname, $port, $socket)
	//	or die ('Could not connect to the database server' . mysqli_connect_error());

	//mysqli_set_charset($con,'utf8');

 	$usuario_bd = "utbusinesscenter_bcUT";
 	$pass = "SIS01gojv!@";
 	$servidor = "localhost";
 	$base = "utbusinesscenter_dbBC";

 	$conexion = mysqli_connect($servidor, $usuario_bd, $pass) or die ("No se ha podido conectar al servidor!");
 	
 	$conexion->set_charset("utf8");

 	$db = mysqli_select_db( $conexion, $base) or die ("No se ha podido conectar con la base de datos!");

?>
