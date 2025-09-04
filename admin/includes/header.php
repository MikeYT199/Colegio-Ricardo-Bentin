<?php
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}
?>

<header style="background:#0074E4; padding:10px;">
    <nav>
        <ul style="list-style:none; display:flex; gap:15px; color:#fff;">
            <!-- No deberia Verificar el inicio de sesion como lo hace Usuarios.php? -->
            <li><a href="dashboard.php" style="color:#fff;">Inicio</a></li>
            <li><a href="actividades.php" style="color:#fff;">Actividades</a></li>
            <li><a href="documentos.php" style="color:#fff;">Documentos</a></li>
            <li><a href="profesores.php" style="color:#fff;">Profesores</a></li>

            <?php if ($_SESSION['rol'] === 'admin'): ?>
                <li><a href="usuarios.php" style="color:#fff;">Usuarios</a></li>
            <?php endif; ?>

            <li><a href="logout.php" style="color:#fff;">Cerrar Sesión</a></li>
        </ul>
    </nav>
</header>
