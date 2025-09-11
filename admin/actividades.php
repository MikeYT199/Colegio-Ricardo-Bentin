<?php
session_start();

// Verificar si hay sesión activa
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

require_once "../includes/db.php";
include "includes/header.php";

#poner la ruta de estilo que esta en css
echo '<link rel="stylesheet" href="../assets/css/Adactividades.css">';

// Procesar formulario de subida de actividad
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $tipo = $_POST['tipo']; // 'foto' o 'video'
    $archivo = $_FILES['archivo']['name'];
    $id_usuario = $_SESSION['id_usuario'];

    // Subir archivo a uploads/actividades
    $ruta_destino = "../uploads/actividades/" . basename($archivo);
    if (move_uploaded_file($_FILES['archivo']['tmp_name'], $ruta_destino)) {
        // Guardar en la BD
        $stmt = $pdo->prepare("INSERT INTO actividades (titulo, descripcion, tipo, archivo, id_usuario) 
                               VALUES (:titulo, :descripcion, :tipo, :archivo, :id_usuario)");
        $stmt->execute([
            ':titulo' => $titulo,
            ':descripcion' => $descripcion,
            ':tipo' => $tipo,
            ':archivo' => $archivo,
            ':id_usuario' => $id_usuario
        ]);
    } else {
        echo "<div class='alert alert-danger'>Error al subir el archivo</div>";
    }
}

// Mostrar actividades subidas
$stmt = $pdo->query("
    SELECT a.*, u.nombre AS usuario_nombre 
    FROM actividades a 
    LEFT JOIN usuarios u ON a.id_usuario = u.id
    ORDER BY a.fecha DESC
");
$actividades = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <h2>Formulario de Actividades</h2>
    <form action="actividades.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="titulo" class="form-label">Título de la Actividad</label>
            <input type="text" class="form-control" id="titulo" name="titulo" required>
        </div>
        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label for="tipo" class="form-label">Tipo</label>
            <select name="tipo" id="tipo" class="form-select" required>
                <option value="foto">Foto</option>
                <option value="video">Video</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="archivo" class="form-label">Archivo</label>
            <input type="file" class="form-control" id="archivo" name="archivo" required>
        </div>
        <br>
        <button type="submit" class="btn btn-primary">Agregar Actividad</button>
    </form>
</div>

<div class="container mt-5">
    <h3>Actividades Subidas</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Título</th>
                <th>Descripción</th>
                <th>Tipo</th>
                <th>Archivo</th>
                <th>Usuario</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($actividades as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['titulo']) ?></td>
                <td><?= htmlspecialchars($row['descripcion']) ?></td>
                <td><?= htmlspecialchars($row['tipo']) ?></td>
                <td>
                    <?php if ($row['tipo'] === 'foto'): ?>
                        <img src="../uploads/actividades/<?= htmlspecialchars($row['archivo']) ?>" width="100">
                    <?php else: ?>
                        <a href="../uploads/actividades/<?= htmlspecialchars($row['archivo']) ?>" target="_blank">Ver video</a>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['usuario_nombre'] ?? 'Sin asignar') ?></td>
                <td><?= htmlspecialchars($row['fecha']) ?></td>
                <td>
                    <a href="editar_actividad.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="eliminar_actividad.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que quieres eliminar esta actividad?')">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include "includes/footer.php"; ?>
