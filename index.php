<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Project/PHP/PHPProject.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>Sistema de Gestión de Colaboradores </title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <style>
            body {
                background-color: lightgrey;
                padding: 20px;
            }
            .tabla {
                background: white ;
                padding: 50px;
                border-radius: 10px;
                max-width: 900px;
                margin: auto;
            }
            .table-container {
                max-height: 400px;
                overflow-y: auto;
                margin-bottom: 20px;
            }
            
            .btn-group-custom {
                display: flex;
                gap: 10px;
                margin-top: 15px;
            }
        </style>
        <?php
        require 'connection.php';
        $stmt = $pdo->query("SELECT * FROM empleados;");
        $empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>



        <div class="tabla">
            <h3 class="mb-4 text-primary">Gestión de Colaboradores</h3>

            <div class="table-container border rounded">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Ingreso</th>
                            <th>Departamento</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($empleados as $empleado): ?>
                            <tr class="fila-empleado" data-id="<?= $empleado['id'] ?>" style="cursor: pointer">
                                <td><?= $empleado['id'] ?></td>
                                <td><?= htmlspecialchars($empleado['nombre']) ?></td>
                                <td><?= htmlspecialchars($empleado['apellido']) ?></td>
                                <td><?= $empleado['fechaIngreso'] ?></td>
                                <td><span class="badge bg-info text-dark"><?= htmlspecialchars($empleado['departamento']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex align-items-center justify-content-between border-top pt-3">
                <div class="btn-group-custom">
                    <button id="btnCalcular" class="btn btn-primary" disabled>
                        Calcular Aguinaldo
                    </button>

                    <form id="formVacaciones" class="d-inline">
                        <input type="hidden" name="id_empleado" id="inputEmpleado">
                        <button type="submit" class="btn btn-success">
                            Solicitar Vacaciones
                        </button>
                    </form>
                </div>
                <small class="text-muted italic">Seleccione una fila para activar acciones</small>
            </div>

            <div id="resultadoAguinaldo" class="mt-3"></div>
            <div id="resultadoVacaciones" class="mt-2"></div>
        </div>

        <script>

            //scrip para seleccional a la persona y que se mantenga seleccionada
            let empleadoSeleccionado = null;


            document.querySelectorAll('.fila-empleado').forEach(function (fila) {
                fila.addEventListener('click', function () {

                    document.querySelectorAll('.fila-empleado').forEach(function (f) {
                        f.classList.remove('table-primary');
                    });


                    this.classList.add('table-primary');
                    empleadoSeleccionado = this.dataset.id;


                    document.getElementById('btnCalcular').disabled = false;
                });
            });

            // script para calcular el aguinaldo y qeu de el resultado
            document.getElementById('btnCalcular').addEventListener('click', function () {
                if (!empleadoSeleccionado)
                    return;

                fetch('aguinaldo.php?id=' + empleadoSeleccionado)
                        .then(function (response) {
                            return response.text();
                        })
                        .then(function (data) {
                            document.getElementById('resultadoAguinaldo').innerHTML =
                                    '<div class="alert alert-info py-2">' + data + '</div>';
                        });
            });

            // sript de vaciaciones (un ayuda de IA porque no lo estaba logrando)
            document.getElementById('formVacaciones').addEventListener('submit', function (vacaciones) {
                vacaciones.preventDefault();
                if (!empleadoSeleccionado)
                    return;
                let formData = new FormData();
                formData.append('id_empleado', empleadoSeleccionado);
                fetch('vacaciones.php', {
                    method: 'POST',
                    body: formData
                })
                        .then(function (response) {
                            return response.text();
                        })
                        .then(function (data) {
                            document.getElementById('resultadoVacaciones').innerHTML =
                                    '<div class="alert alert-success py-2">' + data + '</div>';
                        });

            });
        </script>

    </body>
</html>