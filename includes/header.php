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

        <!-- Botón hamburguesa -->
        <button id="menu-toggle" style="display:none; background:none; border:none; cursor:pointer; padding:10px;">
            <span style="display:block; width:30px; height:4px; background:#fff; margin:6px 0; border-radius:2px;"></span>
            <span style="display:block; width:30px; height:4px; background:#fff; margin:6px 0; border-radius:2px;"></span>
            <span style="display:block; width:30px; height:4px; background:#fff; margin:6px 0; border-radius:2px;"></span>
        </button>

        <!-- Menú -->
        <nav id="main-nav">
            <ul style="list-style:none; display:flex; gap:25px; margin:0; padding:0; flex-wrap:wrap;">
                <li><a href="index.php" style="color:#fff; text-decoration:none; font-weight:500;">Inicio</a></li>
                <li><a href="gestpedagogica.php" style="color:#fff; text-decoration:none; font-weight:500;">Gest.Pedagógica</a></li>
                <li><a href="actividades.php" style="color:#fff; text-decoration:none; font-weight:500;">Actividades</a></li>
                <li><a href="nosotros.php" style="color:#fff; text-decoration:none; font-weight:500;">Nosotros</a></li>
                <li><a href="profesores.php" style="color:#fff; text-decoration:none; font-weight:500;">Profesores</a></li>
                <li><a href="documentos.php" style="color:#fff; text-decoration:none; font-weight:500;">Documentos</a></li>
                <li><a href="admin/index.php" style="color:#fff; text-decoration:none; font-weight:500;">Administración</a></li>
            </ul>
        </nav>
    </div>
</header>

<!-- Estilo de animación y responsive -->
<style>
@keyframes giro3d {
  0% { transform: rotateX(0deg) rotateY(0deg); }
  50% { transform: rotateX(180deg) rotateY(180deg); }
  100% { transform: rotateX(360deg) rotateY(360deg); }
}

body {
  padding-top: 80px;
}

/* Responsive */
@media (max-width: 800px) {
  #main-nav ul {
    flex-direction: column;
    gap: 0;
    padding: 0;
  }
  #main-nav {
    position: fixed;
    top: 0;
    left: -220px;
    width: 200px;
    height: 100vh;
    background: #0074E4;
    box-shadow: 2px 0 8px rgba(0,0,0,0.2);
    transition: left 0.3s;
    z-index: 2000;
    display: block;
  }
  #main-nav.open {
    left: 0;
  }
  #main-nav ul li {
    border-bottom: 1px solid rgba(255,255,255,0.1);
    margin: 0;
  }
  #main-nav ul li a {
    display: block;
    padding: 18px 20px;
    color: #fff;
    font-size: 1rem;
  }
  #menu-toggle {
    display: block !important;
  }
  /* Oculta el menú horizontal */
  #main-nav ul {
    display: block;
  }
  /* Oculta el menú si no está abierto */
  #main-nav:not(.open) {
    left: -220px;
  }
}

/* Oculta el botón hamburguesa en escritorio */
@media (min-width: 801px) {
  #menu-toggle {
    display: none !important;
  }
  #main-nav {
    position: static;
    width: auto;
    height: auto;
    background: none;
    box-shadow: none;
  }
  #main-nav ul {
    display: flex;
    flex-direction: row;
    gap: 25px;
  }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var menuToggle = document.getElementById('menu-toggle');
    var mainNav = document.getElementById('main-nav');
    menuToggle.addEventListener('click', function() {
        mainNav.classList.toggle('open');
    });
    // Opcional: cerrar menú al hacer click fuera
    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 800) {
            if (!mainNav.contains(e.target) && !menuToggle.contains(e.target)) {
                mainNav.classList.remove('open');
            }
        }
    });
});
</script>
