<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'includes/header.php';
require_once 'includes/db.php';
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

                if (file_exists($ruta)) {
                    $protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
                    $host = $_SERVER['HTTP_HOST'];
                    $url_absoluta = $protocolo . "://" . $host . "/" . $ruta;
                    $iframe_id = 'iframe_' . md5($archivo);
                    ?>
                    <div style="margin-bottom:50px; padding:20px; border:1px solid #ddd; border-radius:10px;">
                        <h3 style="color:#333;"><?= $titulo ?></h3>
                        <div style="margin-bottom:10px; text-align:right;">
                            <a href="<?= $url_absoluta ?>" target="_blank" style="margin-right:10px; background:#eee; color:#0074E4; padding:7px 14px; border-radius:6px; text-decoration:none;">🔗 Abrir en otra ventana</a>
                            <a href="<?= $url_absoluta ?>" download style="margin-right:10px; background:#0074E4; color:white; padding:7px 14px; border-radius:6px; text-decoration:none;">📥 Descargar</a>
                            <button type="button" onclick="zoomIframe('<?= $iframe_id ?>', 100)" style="margin-right:5px; background:#28a745; color:white; border:none; padding:7px 14px; border-radius:6px; cursor:pointer;">＋ Acercar</button>
                            <button type="button" onclick="zoomIframe('<?= $iframe_id ?>', -100)" style="background:#dc3545; color:white; border:none; padding:7px 14px; border-radius:6px; cursor:pointer;">－ Alejar</button>
                        </div>
                        <iframe 
                            id="<?= $iframe_id ?>"
                            src="https://docs.google.com/viewer?url=<?= urlencode($url_absoluta) ?>&embedded=true" 
                            style="width:100%; height:600px; border:none; transition:height 0.2s;">
                        </iframe>
                    </div>
                    <?php
                } else {
                    echo "<p style='color:red; text-align:center;'>El archivo $titulo no está disponible en el servidor.</p>";
                }
            endwhile;
        else: ?>
            <p style="text-align:center; font-size:18px; color:#555;">
                No hay documentos disponibles en este momento.
            </p>
        <?php endif; ?>
    </div>
</main>

<script>
function zoomIframe(id, delta) {
    var iframe = document.getElementById(id);
    var current = parseInt(iframe.style.height) || 600;
    var next = current + delta;
    if(next < 200) next = 200;
    if(next > 2000) next = 2000;
    iframe.style.height = next + "px";
}
</script>

<?php include 'includes/footer.php'; ?>
