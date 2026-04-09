<?php

require 'connection.php';

$id = $_GET['id'];

$sql = "SELECT SUM(salario_reportado) as total 
        FROM salarios 
        WHERE id_empleado = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$resultado = $stmt->fetch();

$total = $resultado['total'] ?? 0;

$sqlMeses = "SELECT COUNT(*) as meses 
             FROM salarios 
             WHERE id_empleado = ?";

$stmt1 = $pdo->prepare($sqlMeses);
$stmt1->execute([$id]);
$meses = $stmt1->fetch()['meses'];

$aguinaldo = $total / 12;

$stmt2 = $pdo->prepare("SELECT nombre, apellido FROM empleados WHERE id = ?");
$stmt2->execute([$id]);
$empleado = $stmt2->fetch();

echo "<div class='alert alert-success'>
        <strong>{$empleado['nombre']} {$empleado['apellido']}</strong><br>
        Meses trabajados aplicables para aguinaldo: {$meses}<br>
        Aguinaldo: ₡" . number_format($aguinaldo) . "
      </div>";
?>




