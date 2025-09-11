<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}
include 'includes/header.php';
?>

<main class="container mt-5">
    <div class="card shadow-lg border-0">
        <div class="card-body text-center">
            <h1 class="display-4 mb-3">Bienvenido, <span class="text-primary"><?php echo htmlspecialchars($_SESSION['usuario']); ?></span></h1>
            <p class="lead">Este es tu panel de control.</p>
            <hr>
            <div class="row justify-content-center mt-4">
                <div class="col-md-3 mb-3">
                    <div class="card bg-light h-100">
                        <div class="card-body">
                            <h5 class="card-title">Usuarios</h5>
                            <p class="card-text">Gestiona los usuarios del sistema.</p>
                            <a href="usuarios.php" class="btn btn-outline-primary btn-sm">Ver usuarios</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-light h-100">
                        <div class="card-body">
                            <h5 class="card-title">Documentos</h5>
                            <p class="card-text">Consulta y administra los documentos.</p>
                            <a href="documentos.php" class="btn btn-outline-success btn-sm">Ver documentos</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-light h-100">
                        <div class="card-body">
                            <h5 class="card-title">Estudiantes</h5>
                            <p class="card-text">Administra la información de los estudiantes.</p>
                            <a href="estudiantes.php" class="btn btn-outline-info btn-sm">Ver estudiantes</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-light h-100">
                        <div class="card-body">
                            <h5 class="card-title">Profesores</h5>
                            <p class="card-text">Gestiona los datos de los profesores.</p>
                            <a href="profesores.php" class="btn btn-outline-warning btn-sm">Ver profesores</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-light h-100">
                        <div class="card-body">
                            <h5 class="card-title">Cursos</h5>
                            <p class="card-text">Administra los cursos y asignaturas.</p>
                            <a href="cursos.php" class="btn btn-outline-secondary btn-sm">Ver cursos</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-light h-100">
                        <div class="card-body">
                            <h5 class="card-title">Actividades</h5>
                            <p class="card-text">Gestiona las actividades del sistema.</p>
                            <a href="actividades.php" class="btn btn-outline-dark btn-sm">Ver actividades</a>
                        </div>
                    </div>
                </div>
                <!-- Puedes agregar más secciones según lo que el admin pueda administrar -->
            </div>
        </div>
    </div>
</main>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<?php include 'includes/footer.php'; ?>


