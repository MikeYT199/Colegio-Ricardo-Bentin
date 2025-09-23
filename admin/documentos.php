<?php
session_start();
require_once "../includes/db.php";


// Validar sesión
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'admin') {
    header("Location: index.php");
    exit();
}

// SUBIR DOCUMENTO
if (isset($_POST['subir'])) {
    $titulo = $_POST['titulo'];
    $archivo = $_FILES['archivo']['name'];

    // Carpeta de destino ABSOLUTA
    $carpetaDestino = realpath(__DIR__ . "/../uploads/documentos");
    if (!$carpetaDestino) {
        mkdir(__DIR__ . "/../uploads/documentos", 0777, true); // crea carpeta si no existe
        $carpetaDestino = realpath(__DIR__ . "/../uploads/documentos");
    }

    // Renombrar archivo para evitar duplicados
    $nombreLimpio = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $archivo);
    $nombreFinal = time() . "_" . $nombreLimpio;
    $ruta = $carpetaDestino . DIRECTORY_SEPARATOR . $nombreFinal;

    if (move_uploaded_file($_FILES['archivo']['tmp_name'], $ruta)) {
        $sql = "INSERT INTO documentos (titulo, archivo, id_usuario) 
                VALUES (:titulo, :archivo, :id_usuario)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titulo' => $titulo,
            ':archivo' => $nombreFinal,
            ':id_usuario' => $_SESSION['id_usuario']
        ]);
        $mensaje = "Documento subido correctamente ✅";
    } else {
        $mensaje = "Error al subir el documento ❌";
    }
}

// ELIMINAR DOCUMENTO
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];

    $stmt = $pdo->prepare("SELECT archivo FROM documentos WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $doc = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($doc) {
        $archivoRuta = __DIR__ . "/../uploads/documentos/" . $doc['archivo'];
        if (file_exists($archivoRuta)) unlink($archivoRuta);

        $stmt = $pdo->prepare("DELETE FROM documentos WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $mensaje = "Documento eliminado correctamente ✅";
    }
}

// LISTAR DOCUMENTOS
$stmt = $pdo->query("SELECT d.id, d.titulo, d.archivo, d.fecha_subida, u.nombre AS usuario 
                     FROM documentos d 
                     LEFT JOIN usuarios u ON d.id_usuario = u.id 
                     ORDER BY d.fecha_subida DESC");
$documentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include "includes/header.php"; ?>
<link rel="stylesheet" href="../assets/css/Addocumentos.css">

<div class="container">
    <h2>Gestión de Documentos</h2>
    <?php if (!empty($mensaje)) echo "<p class='msg'>$mensaje</p>"; ?>

    <!-- FORMULARIO SUBIR DOCUMENTO -->
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="text" name="titulo" placeholder="Título del documento" required>
        <input type="file" name="archivo" accept=".pdf,.doc,.docx" required>
        <button type="submit" name="subir">Subir Documento</button>
    </form>

    <h3>Lista de Documentos</h3>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Archivo</th>
            <th>Fecha</th>
            <th>Subido por</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($documentos as $doc): ?>
            <tr>
                <td><?= $doc['id'] ?></td>
                <td><?= htmlspecialchars($doc['titulo']) ?></td>
                <td><a href="../uploads/documentos/<?= $doc['archivo'] ?>" target="_blank">📄 Ver</a></td>
                <td><?= $doc['fecha_subida'] ?></td>
                <td><?= $doc['usuario'] ?? "Desconocido" ?></td>
                <td>
                    <a href="?eliminar=<?= $doc['id'] ?>" onclick="return confirm('¿Eliminar documento?')">🗑 Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php include 'includes/footer.php'; ?>




