<?php 
// Incluir el encabezado y la conexión
include 'includes/header.php'; 
include 'includes/db.php';  // Incluyendo el archivo de conexión db.php
?>

<main style="padding:40px; background:#f9f9f9; min-height:100vh;">
    <h2 style="text-align:center; color:#0074E4; margin-bottom:40px;">
        Actividades
    </h2>

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:30px; max-width:1200px; margin:auto;">

        <?php
        // Consulta para obtener todas las actividades desde la base de datos
        $query = "SELECT * FROM actividades ORDER BY fecha DESC";
        $result = $pdo->query($query);

        // Comprobar si hay actividades
        if ($result->rowCount() > 0) {
            while ($actividad = $result->fetch(PDO::FETCH_ASSOC)) {
                // Ruta de la imagen
                $imagePath = 'uploads/actividades/' . $actividad['archivo'];
                $isImage = (strpos($actividad['archivo'], '.jpg') || strpos($actividad['archivo'], '.png') || strpos($actividad['archivo'], '.jpeg')) ? true : false;
                $isVideo = (strpos($actividad['archivo'], '.mp4') || strpos($actividad['archivo'], '.webm')) ? true : false;

                if ($isImage) {
                    // Mostrar imagen con enlace para abrir en una nueva pestaña
                    echo "<div style='background:white; border-radius:12px; overflow:hidden; box-shadow:0 4px 8px rgba(0,0,0,0.1); transition:transform 0.3s; padding:15px;'>";
                    echo "<a href='$imagePath' target='_blank' style='display:block;'>";
                    echo "<img src='$imagePath' alt='" . $actividad['titulo'] . "' style='width:100%; height:auto; max-height:300px; object-fit:contain;'>";
                    echo "</a>";
                    echo "<div style='padding:20px; text-align:center;'>";
                    echo "<h3 style='margin:0; color:#0074E4;'>" . $actividad['titulo'] . "</h3>";
                    echo "<p style='margin-top:10px; color:#333;'>" . $actividad['descripcion'] . "</p>";
                    echo "</div>";
                    echo "</div>";
                } elseif ($isVideo) {
                    // Mostrar video con opción de pantalla completa
                    echo "<div style='background:white; border-radius:12px; overflow:hidden; box-shadow:0 4px 8px rgba(0,0,0,0.1); transition:transform 0.3s; padding:15px;'>";
                    echo "<video controls style='width:100%; height:auto; background:#000; max-height:300px;'>";
                    echo "<source src='$imagePath' type='video/mp4'>";
                    echo "Tu navegador no soporta el formato de video.";
                    echo "</video>";
                    echo "<div style='padding:20px; text-align:center;'>";
                    echo "<h3 style='margin:0; color:#0074E4;'>" . $actividad['titulo'] . "</h3>";
                    echo "<p style='margin-top:10px; color:#333;'>" . $actividad['descripcion'] . "</p>";
                    echo "</div>";
                    echo "</div>";
                } else {
                    // Si no es ni imagen ni video, mostrar un mensaje
                    echo "<div style='background:white; border-radius:12px; overflow:hidden; box-shadow:0 4px 8px rgba(0,0,0,0.1); transition:transform 0.3s; padding:15px;'>";
                    echo "<img src='uploads/actividades/default.jpg' alt='Imagen no disponible' style='width:100%; height:auto; max-height:300px; object-fit:contain;'>";
                    echo "<div style='padding:20px; text-align:center;'>";
                    echo "<h3 style='margin:0; color:#0074E4;'>" . $actividad['titulo'] . "</h3>";
                    echo "<p style='margin-top:10px; color:#333;'>" . $actividad['descripcion'] . "</p>";
                    echo "</div>";
                    echo "</div>";
                }
            }
        } else {
            echo "<p style='text-align:center;'>No hay actividades disponibles.</p>";
        }
        ?>

    </div>
</main>

<?php include 'includes/footer.php'; ?>
