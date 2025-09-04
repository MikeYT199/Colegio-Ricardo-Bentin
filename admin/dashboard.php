<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}
include 'includes/header.php';
?>

<main>
    <h1>Bienvenido, <?php echo $_SESSION['usuario']; ?></h1>
    <p>Este es tu panel de control.</p>
</main>

<?php include 'includes/footer.php'; ?>
