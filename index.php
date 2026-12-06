<?php
require_once "conexion.php";

$estado = $_GET["estado"] ?? "";
$mensaje = "";

if ($estado == "exito") {
    $mensaje = "Estudiante registrado correctamente.";

} elseif ($estado == "datos_invalidos") {
    $mensaje = "Error: Verifica los datos ingresados.";

} elseif ($estado == "error") {
    $mensaje = "Ocurrio un error al registrar el estudiante.";

}

?>
<!DOCTYPE html>
<head>
    <meta chaset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistema Escolar</title>

    <link rel="stylesheet" href="estilos.css">

</head> 
<body>
    <header class="encabezado">

        <div class="contenedor">
            <h1>Sistema Escolar</h1>

            <p>Gestion y registro de estudiantes</p>
        </div>
    </header>

    <main class="contenedor">

        <section class="formulario">
            <h2>Registrar estudiante</h2>
            <p class="formulario">
                Completa los datos para registrar un nueve estudiante.
            </p>

            <?php if ($mensaje != ""): ?>

            <div class="mensaje <?php echo htmlspecialchars($estado); ?>">
                <?php echo htmlspecialchars($mensaje); ?>
            </div>

            <?php endif; ?>

            <form action="guardar.php" method="POST">
                <div class="grupo">
                    <label for="nombre">Nombre</label>

                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        placeholder="Ingresa el nombre"
                        maxlength="100"
                        required
                    >
            </div>

            <div class="grupo">

                <label for="apellido">Apellido</label>

                <input
                    type="text"
                    id="apellido"
                    name="apellido"
                    placeholder="Ingrase el apellido"
                    maxlenght="100"
                    required
                >
            </div>

            <div class="grupo">

                <label for="curso">Curso</label>

                <input 
                    type="text"
                    id="curso"
                    name="curso"
                    placeholder="Ejemplo: 5to A"
                    maxlength="100"
                    required
                > 
            </div>

            <div class="grupo">

                <label for="email">Correo electronico</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="ejemplo@gmail.com"
                    maxlenght="150"
                    required
                >
            </div>

            <button type="submit" class="boton">
                Registrar estudiante
            </button>

            </form>

        <section>
            <?php 
            require "lista.php"; 
            ?>
        </section>
    </main> 

    <footer>
        <p>
            Sistema Escolar = Laboratorio de Algoritmos y Estructuras de Datos
        </p>
    </footer>

</body>
</html>