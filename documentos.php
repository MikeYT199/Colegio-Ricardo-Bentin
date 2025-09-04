<?php
// 🔧 Mostrar errores (para depuración mientras pruebas)
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'includes/header.php';
require_once 'includes/db.php'; // Conexión a la BD
?>

<main style="padding:40px; background:#f9f9f9; min-height:100vh;">
    <h2 style="text-align:center; color:#0074E4; margin-bottom:40px;">
        Documentos Institucionales
    </h2>

    <div style="max-width:900px; margin:auto; background:white; padding:30px; border-radius:12px; box-shadow:0 4px 8px rgba(0,0,0,0.1);">
        <?php
        try {
            $stmt = $pdo->query("SELECT * FROM documentos ORDER BY fecha_subida DESC");
        } catch (Exception $e) {
            echo "<p style='color:red; text-align:center;'>Error al obtener documentos: " . $e->getMessage() . "</p>";
            exit;
        }

        if ($stmt->rowCount() > 0):
            while ($doc = $stmt->fetch(PDO::FETCH_ASSOC)):
                $archivo = htmlspecialchars($doc['archivo']);
                $titulo  = htmlspecialchars($doc['titulo']);
                $ruta    = "uploads/documentos/" . $archivo;

                // ✅ Construir URL absoluta para Google Docs Viewer
                $protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
                $host = $_SERVER['HTTP_HOST'];
                $url_absoluta = $protocolo . "://" . $host . "/" . $ruta;
                ?>
                
                <div style="margin-bottom:50px; padding:20px; border:1px solid #ddd; border-radius:10px;">
                    <h3 style="color:#333;"><?= $titulo ?></h3>
                    
                    <!-- 📄 Vista previa del documento -->
                    <iframe 
                        src="https://docs.google.com/gview?url=<?= urlencode($url_absoluta) ?>&embedded=true" 
                        style="width:100%; height:600px; border:none;">
                    </iframe>

                    <p style="margin-top:15px; text-align:right;">
                        <a href="<?= $ruta ?>" download 
                           style="background:#0074E4; color:white; padding:8px 16px; border-radius:6px; text-decoration:none;">
                           📥 Descargar
                        </a>
                    </p>
                </div>

            <?php endwhile;
        else: ?>
            <p style="text-align:center; font-size:18px; color:#555;">
                No hay documentos disponibles en este momento.
            </p>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
