<?php 
define("DB_SERVER", "localhost");
define("DB_USER", "root");
define("DB_PASS", "");
define("DB_NAME", "escuelas");

try{
$conexion=new PDO(
    "mysql:host=" . DB_SERVER . 
    ";dbname=" . DB_NAME . 
    ";charset=utf8mb4" ,
    DB_USER,
    DB_PASS
);
$conexion->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);
$conexion->setAttribute(
    PDO::ATTR_DEFAULT_FETCH_MODE,
    PDO::FETCH_ASSOC
);

}catch(PDOException $error){
    echo"Error al conectar Base de Datos" .$error->getMessage();
    exit(); 
}
?>