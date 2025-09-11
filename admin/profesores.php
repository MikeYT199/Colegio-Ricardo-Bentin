<?php
session_start();
require_once '../includes/db.php';
include "includes/header.php";

#poner la ruta de estilo que esta en css
echo '<link rel="stylesheet" href="../assets/css/Adprofesores.css">';

// 🔐 Verificar login (solo admin)
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// 📌 Variables
$editando = false;
$profesor = [
    'id' => '',
    'nombre' => '',
    'especialidad' => '',
    'cumpleanios' => '',
    'foto' => '',
    'email' => '',
    'telefono' => ''
];

// 📌 AGREGAR PROFESOR
if (isset($_POST['guardar'])) {
    $nombre       = $_POST['nombre'];
    $especialidad = $_POST['especialidad'];
    $cumpleanios  = $_POST['cumpleanios'];
    $email        = $_POST['email'];
    $telefono     = $_POST['telefono'];

    // Subida de foto
    $foto = null;
    if (!empty($_FILES['foto']['name'])) {
        $foto = 'profesor_' . time() . '_' . basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/profesores/" . $foto);
    }

    $sql = "INSERT INTO profesores (nombre, especialidad, cumpleanios, foto, email, telefono)
            VALUES (:nombre, :especialidad, :cumpleanios, :foto, :email, :telefono)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nombre'       => $nombre,
        ':especialidad' => $especialidad,
        ':cumpleanios'  => $cumpleanios,
        ':foto'         => $foto,
        ':email'        => $email,
        ':telefono'     => $telefono
    ]);
    header("Location: profesores.php");
    exit;
}

// 📌 CARGAR PROFESOR PARA EDITAR
if (isset($_GET['editar'])) {
    $id = (int) $_GET['editar'];
    $stmt = $pdo->prepare("SELECT * FROM profesores WHERE id = ?");
    $stmt->execute([$id]);
    $profesor = $stmt->fetch(PDO::FETCH_ASSOC);
    $editando = true;
}

// 📌 ACTUALIZAR PROFESOR
if (isset($_POST['actualizar'])) {
    $id          = $_POST['id'];
    $nombre      = $_POST['nombre'];
    $especialidad= $_POST['especialidad'];
    $cumpleanios = $_POST['cumpleanios'];
    $email       = $_POST['email'];
    $telefono    = $_POST['telefono'];

    // Si sube nueva foto
    if (!empty($_FILES['foto']['name'])) {
        $foto = 'profesor_' . time() . '_' . basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/profesores/" . $foto);

        $sql = "UPDATE profesores 
                SET nombre=:nombre, especialidad=:especialidad, cumpleanios=:cumpleanios, foto=:foto, email=:email, telefono=:telefono
                WHERE id=:id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nombre'       => $nombre,
            ':especialidad' => $especialidad,
            ':cumpleanios'  => $cumpleanios,
            ':foto'         => $foto,
            ':email'        => $email,
            ':telefono'     => $telefono,
            ':id'           => $id
        ]);
    } else {
        $sql = "UPDATE profesores 
                SET nombre=:nombre, especialidad=:especialidad, cumpleanios=:cumpleanios, email=:email, telefono=:telefono
                WHERE id=:id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nombre'       => $nombre,
            ':especialidad' => $especialidad,
            ':cumpleanios'  => $cumpleanios,
            ':email'        => $email,
            ':telefono'     => $telefono,
            ':id'           => $id
        ]);
    }

    header("Location: profesores.php");
    exit;
}

// 📌 ELIMINAR PROFESOR
if (isset($_GET['eliminar'])) {
    $id = (int) $_GET['eliminar'];
    $pdo->prepare("DELETE FROM profesores WHERE id = ?")->execute([$id]);
    header("Location: profesores.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Profesores</title>
</head>
<body>
    <h1>Gestión de Profesores</h1>

    <h2><?= $editando ? "Editar Profesor" : "Agregar Profesor" ?></h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $profesor['id'] ?>">
        <input type="text" name="nombre" placeholder="Nombre completo" value="<?= $profesor['nombre'] ?>" required><br>
        <input type="text" name="especialidad" placeholder="Especialidad" value="<?= $profesor['especialidad'] ?>"><br>
        <input type="date" name="cumpleanios" value="<?= $profesor['cumpleanios'] ?>"><br>
        <?php if ($editando && $profesor['foto']): ?>
            <img src="../uploads/profesores/<?= $profesor['foto'] ?>" width="80"><br>
        <?php endif; ?>
        <input type="file" name="foto" accept="image/*"><br>
        <input type="email" name="email" placeholder="Correo electrónico" value="<?= $profesor['email'] ?>"><br>
        <input type="text" name="telefono" placeholder="Teléfono" value="<?= $profesor['telefono'] ?>"><br>
        <button type="submit" name="<?= $editando ? 'actualizar' : 'guardar' ?>">
            <?= $editando ? "Actualizar" : "Guardar" ?>
        </button>
    </form>

    <h2>Lista de Profesores</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>Foto</th>
            <th>Nombre</th>
            <th>Especialidad</th>
            <th>Cumpleaños</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Acciones</th>
        </tr>
        <?php
        $stmt = $pdo->query("SELECT * FROM profesores ORDER BY nombre");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                <td>";
            if ($row['foto']) {
                echo "<img src='../uploads/profesores/{$row['foto']}' width='60'>";
            }
            echo "</td>
                <td>{$row['nombre']}</td>
                <td>{$row['especialidad']}</td>
                <td>{$row['cumpleanios']}</td>
                <td>{$row['email']}</td>
                <td>{$row['telefono']}</td>
                <td>
                    <a href='?editar={$row['id']}'>✏️ Editar</a> | 
                    <a href='?eliminar={$row['id']}' onclick='return confirm(\"¿Seguro?\")'>🗑 Eliminar</a>
                </td>
            </tr>";
        }
        
        
        ?>
    </table>
    <?php include "includes/footer.php"; ?>
</body>
</html>
