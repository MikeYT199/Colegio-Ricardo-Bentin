<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header style="background:#0074E4; padding:10px; position:fixed; top:0; left:0; width:100%; z-index:1000; box-shadow:0 2px 5px rgba(0,0,0,0.2);">
    <div style="display:flex; align-items:center; justify-content:space-between; max-width:1200px; margin:auto;">

        <!-- Logo + Nombre -->
        <div style="display:flex; align-items:center; gap:10px; flex-shrink:0;">
            <img src="assets/img/iamge.png.png" alt="Escudo del colegio" style="
                height:50px;
                width:auto;
                border-radius:8px;
                border:2px solid white;
                background:white;
                animation:giro3d 5s linear infinite;
                transform-style:preserve-3d;
            " />
            <span style="color:white; font-weight:bold; font-size:1.1rem; white-space:nowrap;">
                I.E. Ricardo Bentín Grande
            </span>
        </div>

        <!-- Menú -->
        <nav>
            <ul style="list-style:none; display:flex; gap:25px; margin:0; padding:0; flex-wrap:wrap;">
                <li><a href="index.php" style="color:#fff; text-decoration:none; font-weight:500;">Inicio</a></li>
                <li><a href="gestpedagogica.php" style="color:#fff; text-decoration:none; font-weight:500;">Gest.Pedagógica</a></li>
                <li><a href="actividades.php" style="color:#fff; text-decoration:none; font-weight:500;">Actividades</a></li>
                <li><a href="profesores.php" style="color:#fff; text-decoration:none; font-weight:500;">Profesores</a></li>
                <li><a href="documentos.php" style="color:#fff; text-decoration:none; font-weight:500;">Documentos</a></li>
                <li><a href="admin/index.php" style="color:#fff; text-decoration:none; font-weight:500;">Iniciar Sesión</a></li>
            </ul>
        </nav>
    </div>
</header>

<!-- Estilo de animación -->
<style>
@keyframes giro3d {
  0% { transform: rotateX(0deg) rotateY(0deg); }
  50% { transform: rotateX(180deg) rotateY(180deg); }
  100% { transform: rotateX(360deg) rotateY(360deg); }
}

/* Para que el header fijo no tape el contenido */
body {
  padding-top: 80px; /* ajusta según la altura real del header */
}
</style>
