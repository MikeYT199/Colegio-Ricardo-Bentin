<?php
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}
?>

<header style="background:#0074E4; padding:10px;">
    <nav>
        <ul style="list-style:none; display:flex; gap:15px; color:#fff;">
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
