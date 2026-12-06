<?php
    require_once "conexion.php";

    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        header("Location: index.php");
        exit();
    }

    $nombre = trim($_POST["nombre"] ?? "");
    $apellido = trim($_POST["apellido"] ?? "");
    $curso = trim($_POST["curso"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if (
        $nombre == "" ||
        $apellido == "" ||
        $curso == "" ||
        $email == ""
    ) {
        header("Location: index.php?estado=datos_invalidos");

        exit();
    }

    $patron = "/^[\p{L}\p{M}]+(?:[ '-][\p{L}\p{M}]+)*$/u";

    if(
        !preg_match($patron, $nombre) ||
        !preg_match($patron, $apellido)
    ){
        header("Location: index.php?estado=datos_invalidos");

        exit();
    }

    if(
        strlen($nombre) > 100 ||
        strlen($apellido) > 100||
        strlen($curso) > 100 ||
        strlen($email) > 150 
    ){
        header("Location: index.php?estado=datos_invalidos");

        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: index.php?estado=datos_invalidos");

        exit();
    }
    
    try {
        $sql = "INSERT INTO estudiantes
            (nombre, apellido, curso, email)
            VALUES
            (:nombre, :apellido, :curso, :email)"; 

        $consulta = $conexion->prepare($sql);

        $consulta->execute([
            ":nombre" => $nombre,
            ":apellido" => $apellido, 
            "curso" => $curso,
            ":email" => $email
        ]); 

        header("Location: index.php?estado=exito");

        exit();

    } 
        catch (PDOExeception $erorr) {
            error_log($error->getMessage());

            header("Location: index.php?estado=error");

            exit();

    }

    ?>