<?php
require_once "../includes/db.php";


echo '<link rel="stylesheet" href="../assets/css/Adusuarios.css">';

session_start();

// --- Validación de acceso (solo admin puede entrar) ---
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// --- Crear usuario ---
if (isset($_POST['crear'])) {
    $nombre = $_POST['nombre'];
    $usuario = $_POST['usuario'];
    $clave = password_hash($_POST['clave'], PASSWORD_DEFAULT);
    $rol = $_POST['rol'];
    $estado = $_POST['estado'];

    $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, usuario, clave, rol, estado) VALUES (?,?,?,?,?)");
    $stmt->execute([$nombre, $usuario, $clave, $rol, $estado]);

    $_SESSION['mensaje'] = "Usuario creado con éxito";
    header("Location: usuarios.php");
    exit();
}

// --- Eliminar usuario ---
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id=?");
    $stmt->execute([$id]);

    $_SESSION['mensaje'] = "Usuario eliminado";
    header("Location: usuarios.php");
    exit();
}

// --- Editar usuario (cargar datos en formulario) ---
$editando = false;
if (isset($_GET['editar'])) {
    $editando = true;
    $id = $_GET['editar'];

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id=?");
    $stmt->execute([$id]);
    $usuarioEdit = $stmt->fetch(PDO::FETCH_ASSOC);
}

// --- Guardar edición ---
if (isset($_POST['actualizar'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $usuario = $_POST['usuario'];
    $rol = $_POST['rol'];
    $estado = $_POST['estado'];

    if (!empty($_POST['clave'])) {
        // Si ingresan nueva clave, actualizar también
        $clave = password_hash($_POST['clave'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE usuarios SET nombre=?, usuario=?, clave=?, rol=?, estado=? WHERE id=?");
        $stmt->execute([$nombre, $usuario, $clave, $rol, $estado, $id]);
    } else {
        // Sin cambiar clave
        $stmt = $pdo->prepare("UPDATE usuarios SET nombre=?, usuario=?, rol=?, estado=? WHERE id=?");
        $stmt->execute([$nombre, $usuario, $rol, $estado, $id]);
    }

    $_SESSION['mensaje'] = "Usuario actualizado con éxito";
    header("Location: usuarios.php");
    exit();
}

// --- Listar usuarios ---
$stmt = $pdo->query("SELECT * FROM usuarios ORDER BY id DESC");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include "includes/header.php"; ?>


<div class="container">
    <h2>Gestión de Usuarios</h2>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <p style="color:green;"><?php echo $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?></p>
    <?php endif; ?>

    <!-- Formulario de crear/editar -->
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $editando ? $usuarioEdit['id'] : ''; ?>">

        <label>Nombre:</label>
        <input type="text" name="nombre" required value="<?php echo $editando ? $usuarioEdit['nombre'] : ''; ?>">

        <label>Usuario:</label>
        <input type="text" name="usuario" required value="<?php echo $editando ? $usuarioEdit['usuario'] : ''; ?>">

        <label>Clave:</label>
        <input type="password" name="clave" <?php echo $editando ? '' : 'required'; ?>>
        <?php if ($editando): ?><small>(Déjelo vacío si no quiere cambiar la clave)</small><?php endif; ?>

        <label>Rol:</label>
        <select name="rol">
            <option value="admin" <?php echo $editando && $usuarioEdit['rol']=='admin' ? 'selected' : ''; ?>>Admin</option>
            <option value="docente" <?php echo $editando && $usuarioEdit['rol']=='docente' ? 'selected' : ''; ?>>Docente</option>
        </select>

        <label>Estado:</label>
        <select name="estado">
            <option value="activo" <?php echo $editando && $usuarioEdit['estado']=='activo' ? 'selected' : ''; ?>>Activo</option>
            <option value="inactivo" <?php echo $editando && $usuarioEdit['estado']=='inactivo' ? 'selected' : ''; ?>>Inactivo</option>
        </select>

        <button type="submit" name="<?php echo $editando ? 'actualizar' : 'crear'; ?>">
            <?php echo $editando ? 'Actualizar Usuario' : 'Crear Usuario'; ?>
        </button>
    </form>

    <hr>

    <!-- Tabla de usuarios -->
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Usuario</th>
            <th>Rol</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($usuarios as $u): ?>
            <tr>
                <td><?php echo $u['id']; ?></td>
                <td><?php echo $u['nombre']; ?></td>
                <td><?php echo $u['usuario']; ?></td>
                <td><?php echo $u['rol']; ?></td>
                <td><?php echo $u['estado']; ?></td>
                <td>
                    <a href="usuarios.php?editar=<?php echo $u['id']; ?>">✏ Editar</a> |
                    <a href="usuarios.php?eliminar=<?php echo $u['id']; ?>" onclick="return confirm('¿Seguro de eliminar?')">🗑 Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php include "includes/footer.php"; ?>
