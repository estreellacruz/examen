<?php
require_once 'includes/Database.php';
require_once 'includes/Auth.php';
require_once 'includes/Student.php';

$auth = new Auth();
$auth->requireAuth();

$student = new Student();
$students = $student->getAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Alumnos</title>
    <link href="" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Sistema de Alumnos</a>
            <div class="navbar-nav ms-auto">
                <span class="nav-item nav-link text-light">Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre']); ?></span>
                <a class="nav-item nav-link" href="logout.php">Cerrar Sesión</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4"
        <div class="">
            <h2>Lista de Alumnos</h2>
            <a href="create.php" class="btn btn-success">Nuevo Alumno</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Matrícula</th>
                        <th>Nombre</th>
                        <th>Apellidos</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($student['matricula']); ?></td>
                        <td><?php echo htmlspecialchars($student['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($student['apellidos']); ?></td>
                        <td><?php echo htmlspecialchars($student['email']); ?></td>
                        <td><?php echo htmlspecialchars($student['telefono']); ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-primary">Editar</a>
                            <a href="delete.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro de eliminar este alumno?')">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>