<?php
// /c:/xampp/htdocs/proyecto_colegio/nosotros.php
// Ajusta las rutas según la estructura de tu proyecto
require_once __DIR__ . '/includes/db.php';     // archivo de conexión a la db (p. ej. crea $conn o $pdo)
require_once __DIR__ . '/includes/header.php'; // header (nav, <head>, etc.)
?>

<main style="padding:40px; background:#f9f9f9; min-height:100vh;">
    <h2 style="text-align:center; color:#0074E4; margin-bottom:40px;">
        Nosotros
    </h2>

    <div style="max-width:800px; margin:auto; background:white; padding:30px; border-radius:12px; box-shadow:0 4px 8px rgba(0,0,0,0.1);">
        <h3 style="color:#0074E4; text-align:center; margin-bottom:20px;">Nuestra Misión</h3>
        <p style="font-size:1.1rem; line-height:1.6; text-align:justify;">
            En nuestro colegio, nos dedicamos a formar individuos íntegros y responsables, comprometidos con su comunidad y el mundo que les rodea. Nuestra misión es proporcionar una educación de calidad que fomente el desarrollo académico, social y emocional de nuestros estudiantes, preparándolos para enfrentar los desafíos del siglo XXI con confianza y ética.
        </p>

        <h3 style="color:#0074E4; text-align:center; margin:40px 0 20px;">Nuestra Visión</h3>
        <p style="font-size:1.1rem; line-height:1.6; text-align:justify;">
            Aspiramos a ser un referente en educación innovadora y inclusiva, reconocidos por nuestra excelencia académica y nuestro compromiso con la formación integral de nuestros estudiantes. Visualizamos un futuro donde nuestros egresados sean líderes en sus campos, agentes de cambio positivo en la sociedad y promotores de valores como la solidaridad, el respeto y la responsabilidad ambiental.
        </p>

        <h3 style="color:#0074E4; text-align:center; margin:40px 0 20px;">Nuestros Valores</h3>
        <ul style="font-size:1.1rem; line-height:1.6;">
            <li><strong>Respeto:</strong> Fomentamos un ambiente donde cada individuo es valorado y escuchado.</li>
            <li><strong>Responsabilidad:</strong> Promovemos la importancia de asumir las consecuencias de nuestras acciones.</li>
            <li><strong>Solidaridad:</strong> Cultivamos el sentido de comunidad y apoyo mutuo entre estudiantes,
                docentes y familias.</li>   
        </ul>
    </div>
</main> 
<?php



require_once __DIR__ . '/includes/footer.php'; // footer
?>
