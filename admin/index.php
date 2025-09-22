<?php
session_start();
require '../includes/db.php';

// Redirigir si ya está autenticado
if (isset($_SESSION['id_usuario'])) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $clave = $_POST['clave'];

    // Verificar si los campos no están vacíos
    if (empty($usuario) || empty($clave)) {
        $error = "Por favor, complete ambos campos.";
    } else {
        // Consulta para verificar el usuario admin en la base de datos
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = :usuario LIMIT 1");
        $stmt->execute(['usuario' => $usuario]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);


        // Verificar si el usuario existe y si la contraseña es correcta
        if ($user && isset($user['clave']) && password_verify($clave, $user['clave'])) {
            // Guardar los datos del admin en la sesión
            $_SESSION['id_usuario'] = $user['id']; 
            $_SESSION['usuario'] = $user['usuario'];
            $_SESSION['rol'] = $user['rol'];

            // Redirigir al dashboard
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Usuario o contraseña incorrectos";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Colegio</title>
    <link rel="stylesheet" href="../assets/css/index.css">
</head>
<body class="login-body">

    <div class="login-container">
        <h2 class="login-title">Iniciar Sesión</h2>

        <?php if (isset($error)): ?>
            <div class="login-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" class="login-form">
            <div class="form-group">
                <label for="usuario">Usuario</label>
                <input type="text" id="usuario" name="usuario" required>
            </div>
            <div class="form-group">
                <label for="clave">Contraseña</label>
                <input type="password" id="clave" name="clave" required>
            </div>
            <button type="submit" class="btn-login">Ingresar</button>
            <br>
            </br>
            <div>
                <a href="../index.php" class="btn-regresar">Regresar</a>
            </div>
        </form>
    </div>

</body>
</html>
