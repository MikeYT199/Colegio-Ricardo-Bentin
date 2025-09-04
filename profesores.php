<?php
include 'includes/header.php';
require_once 'includes/db.php'; // 🔗 Conexión a BD
?>

<main style="padding:40px; background:#f9f9f9; min-height:100vh;">
    <h2 style="text-align:center; color:#0074E4; margin-bottom:40px;">
        Nuestro Equipo de Profesores
    </h2>

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:20px; max-width:1000px; margin:auto;">
        <?php
        $stmt = $pdo->query("SELECT * FROM profesores ORDER BY nombre ASC");
        while ($prof = $stmt->fetch(PDO::FETCH_ASSOC)) {
            ?>
            <div style="background:white; padding:20px; border-radius:12px; box-shadow:0 4px 8px rgba(0,0,0,0.1); text-align:center;">
                <?php if ($prof['foto']): ?>
                    <img src="uploads/profesores/<?= htmlspecialchars($prof['foto']) ?>" 
                         alt="<?= htmlspecialchars($prof['nombre']) ?>" 
                         style="width:120px; height:120px; object-fit:cover; border-radius:50%; margin-bottom:15px;">
                <?php else: ?>
                    <img src="assets/img/default_user.png" 
                         alt="Sin foto" 
                         style="width:120px; height:120px; object-fit:cover; border-radius:50%; margin-bottom:15px;">
                <?php endif; ?>

                <h3 style="color:#0074E4; margin:10px 0;"><?= htmlspecialchars($prof['nombre']) ?></h3>
                <p style="color:#555; margin:5px 0;"><?= htmlspecialchars($prof['especialidad']) ?></p>
                <?php if ($prof['cumpleanios']): ?>
                    <p style="font-size:14px; color:#777;">🎂 Cumpleaños: <?= date("d/m", strtotime($prof['cumpleanios'])) ?></p>
                <?php endif; ?>
                <?php if ($prof['email']): ?>
                    <p style="font-size:14px; color:#555;">📧 <?= htmlspecialchars($prof['email']) ?></p>
                <?php endif; ?>
                <?php if ($prof['telefono']): ?>
                    <p style="font-size:14px; color:#555;">📞 <?= htmlspecialchars($prof['telefono']) ?></p>
                <?php endif; ?>
            </div>
            <?php
        }
        ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
