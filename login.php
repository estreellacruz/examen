<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Sistema de Alumnos</title>
    <link href="" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h2 class="">Iniciar Sesión</h2>
                        <?php
                        require_once 'includes/Database.php';
                        require_once 'includes/Auth.php';

                        $auth = new Auth();

                        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                            $username = $_POST['username'] ?? '';
                            $password = $_POST['password'] ?? '';

                            if ($auth->login($username, $password)) {
                                header('Location: index.php');
                                exit;
                            } else {
                                echo '<div class="alert alert-danger">Usuario o contraseña incorrectos</div>';
                            }
                        }
                        ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label for="username" class="form-label">Usuario</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Iniciar Sesión</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src=""></script>
</body>
</html>