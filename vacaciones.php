
<?php

require 'connection.php';

$id = $_POST['id_empleado'];

$stmt = $pdo->prepare("SELECT nombre, apellido, fechaIngreso FROM empleados WHERE id = ?");
$stmt->execute([$id]);
$empleado = $stmt->fetch();

$fechaIngreso = new DateTime($empleado['fechaIngreso']);
$hoy = new DateTime();

$mesesTrabajados = $fechaIngreso->diff($hoy)->m +
        ($fechaIngreso->diff($hoy)->y * 12);

$diasVacaciones = $mesesTrabajados;

echo "<div class='alert alert-info'>
        <strong>{$empleado['nombre']} {$empleado['apellido']}</strong><br>
        Días de vacaciones aprobados: {$diasVacaciones}
      </div>";
?>