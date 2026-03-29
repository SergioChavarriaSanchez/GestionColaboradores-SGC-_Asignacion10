<?php
require_once "DatabaseConnection/connection.php";

//Variables generales
$aguinaldo = "";
$nombreCompletoAguinaldo = "";
$mesesAguinaldo = "";
$salarioMensualAguinaldo = "";
$totalSalariosAguinaldo = "";
$mostrarModalAguinaldo = false;

$mensajeVacaciones = "";
$nombreVacaciones = "";
$diasVacaciones = "";

//Cálculo del aguinaldo
if (isset($_POST["calcular_aguinaldo"])) {
    $idEmpleado = $_POST["id_empleado"];

    //Consulta para obtener datos del empleado y sus salarios
    $sqlAguinaldo = "SELECT e.nombre, e.apellido,
                            COUNT(s.id) AS meses,
                            AVG(s.salario_reportado) AS salario_mensual,
                            SUM(s.salario_reportado) AS total_salarios
                     FROM empleados e
                     INNER JOIN salarios s ON e.id = s.id_empleado
                     WHERE e.id = :id_empleado
                     GROUP BY e.id, e.nombre, e.apellido";

    $stmtAguinaldo = $conexion->prepare($sqlAguinaldo);
    $stmtAguinaldo->bindParam(":id_empleado", $idEmpleado);
    $stmtAguinaldo->execute();

    $resultadoAguinaldo = $stmtAguinaldo->fetch(PDO::FETCH_ASSOC);

    if ($resultadoAguinaldo) {
        $nombreCompletoAguinaldo = $resultadoAguinaldo["nombre"] . " " . $resultadoAguinaldo["apellido"];
        $mesesAguinaldo = $resultadoAguinaldo["meses"];
        $salarioMensualAguinaldo = number_format($resultadoAguinaldo["salario_mensual"], 2);
        $totalSalariosAguinaldo = number_format($resultadoAguinaldo["total_salarios"], 2);

        //El aguinaldo se calcula según los meses realmente registrados
        $aguinaldo = $resultadoAguinaldo["total_salarios"] / $resultadoAguinaldo["meses"];
        $aguinaldo = number_format($aguinaldo, 2);

        $mostrarModalAguinaldo = true;
    }
}

//Cálculo de vacaciones
if (isset($_POST["solicitar_vacaciones"])) {
    $idEmpleadoVacaciones = $_POST["empleado_vacaciones"];

    if ($idEmpleadoVacaciones != "") {
        $sqlVacaciones = "SELECT nombre, apellido, fecha_ingreso
                          FROM empleados
                          WHERE id = :id_empleado";

        $stmtVacaciones = $conexion->prepare($sqlVacaciones);
        $stmtVacaciones->bindParam(":id_empleado", $idEmpleadoVacaciones);
        $stmtVacaciones->execute();

        $empleadoVacaciones = $stmtVacaciones->fetch(PDO::FETCH_ASSOC);

        if ($empleadoVacaciones) {
            $nombreVacaciones = $empleadoVacaciones["nombre"] . " " . $empleadoVacaciones["apellido"];

            $fechaIngreso = new DateTime($empleadoVacaciones["fecha_ingreso"]);
            $fechaActual = new DateTime();

            $diferencia = $fechaIngreso->diff($fechaActual);
            $mesesTrabajados = ($diferencia->y * 12) + $diferencia->m;

            $diasVacaciones = $mesesTrabajados;
            $mensajeVacaciones = "Se aprobaron " . $diasVacaciones . " días de vacaciones para " . $nombreVacaciones . ".";
        }
    } else {
        $mensajeVacaciones = "Debe seleccionar un empleado.";
    }
}

//Consulta principal para mostrar empleados
$sql = "SELECT * FROM empleados";
$stmt = $conexion->query($sql);
$empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>SGC</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>

        <div class="contenedor">
            <h1>Sistema de Gestión de Colaboradores</h1>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Fecha de Ingreso</th>
                        <th>Departamento</th>
                        <th>Aguinaldo</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($empleados as $emp) { ?>
                        <tr>
                            <td><?php echo $emp["id"]; ?></td>
                            <td><?php echo $emp["nombre"]; ?></td>
                            <td><?php echo $emp["apellido"]; ?></td>
                            <td><?php echo $emp["fecha_ingreso"]; ?></td>
                            <td><?php echo $emp["departamento"]; ?></td>
                            <td>
                                <form method="POST" action="">
                                    <input type="hidden" name="id_empleado" value="<?php echo $emp["id"]; ?>">
                                    <button type="submit" name="calcular_aguinaldo">Calcular</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            <div class="form-vacaciones">
                <h2>Solicitar Vacaciones</h2>
                <?php if ($mensajeVacaciones != "") { ?>
                    <div class="resultado-vacaciones">
                        <p><?php echo $mensajeVacaciones; ?></p>
                    </div>
                <?php } ?>

                <form method="POST" action="">
                    <label for="empleado_vacaciones">Seleccione un empleado:</label>
                    <select name="empleado_vacaciones" id="empleado_vacaciones">
                        <option value="">-- Seleccione --</option>
                        <?php foreach ($empleados as $emp) { ?>
                            <option value="<?php echo $emp["id"]; ?>">
                                <?php echo $emp["nombre"] . " " . $emp["apellido"]; ?>
                            </option>
                        <?php } ?>
                    </select>

                    <button type="submit" name="solicitar_vacaciones">Solicitar Vacaciones</button>
                </form>
            </div>
        </div>

        <div class="modal" id="modalAguinaldo">
            <div class="modal-contenido">
                <span class="cerrar" id="cerrarModalAguinaldo">&times;</span>
                <h2>Detalle del Aguinaldo</h2>

                <p><strong>Empleado:</strong> <?php echo $nombreCompletoAguinaldo; ?></p>
                <p><strong>Meses tomados en cuenta:</strong> <?php echo $mesesAguinaldo; ?></p>
                <p><strong>Total de salarios reportados:</strong> ₡<?php echo $totalSalariosAguinaldo; ?></p>
                <p><strong>Aguinaldo calculado:</strong> ₡<?php echo $aguinaldo; ?></p>
            </div>
        </div>
        <script>
            const mostrarModalAguinaldo = <?php echo $mostrarModalAguinaldo ? "true" : "false"; ?>;
        </script>
        <script src="js/script.js"></script>
    </body>
</html>