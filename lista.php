<?php
$sql= "SELECT * FROM estudiantes ORDER BY id DESC";
$consulta= $conexion->query($sql);
$estudiantes= $consulta->fetchAll();
?>
<h2>Estudiantes registrados</h2>

<p class="descripcion">
    Listado de estudiantes almacenados en la base de datos.
</p>

<div class="tabla-contenedor">

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Curso</th>
                <th>Correo electronico</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($estudiantes) > 0): ?>

                <?php foreach ($estudiantes as $estudiante): ?>
                    <tr>
                        <td>
                            <?php echo htmlspecialchars($estudiante["nombre"], ENT_QUOTES, "UTF-8"); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($estudiante["apellido"], ENT_QUOTES, "UTF-8"); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($estudiante["curso"], ENT_QUOTES, "UTF-8"); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($estudiante["email"], ENT_QUOTES, "UTF-8"); ?>
                        </td>

                    </tr>

                <?php endforeach; ?>
            <?php else: ?>

                <tr>
                    <td colspan="4" class="sin-registros">
                        Todavia no hay estudiantes registrados.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<p class="total">
    Total de estudiantes:
    <strong><?php echo count($estudiantes); ?></strong>
</p>