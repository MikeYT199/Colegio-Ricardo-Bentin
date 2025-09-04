<?php include 'includes/header.php'; ?>

<main style="padding:40px; background:#f9f9f9; min-height:100vh;">
    <h2 style="text-align:center; color:#0074E4; margin-bottom:40px;">
        Gestión Pedagógica
    </h2>

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:30px; max-width:1000px; margin:auto;">
        
        <!-- Sección Inicial -->
        <a href="inicial.php" style="text-decoration:none; color:inherit;">
            <div style="background:white; border-radius:12px; overflow:hidden; box-shadow:0 4px 8px rgba(0,0,0,0.1); transition:transform 0.3s;">
                <img src="assets/img/inicial.jpg" alt="Nivel Inicial" style="width:100%; height:180px; object-fit:cover;">
                <div style="padding:20px; text-align:center;">
                    <h3 style="margin:0; color:#0074E4;">Nivel Inicial</h3>
                </div>
            </div>
        </a>

        <!-- Sección Primaria -->
        <a href="primaria.php" style="text-decoration:none; color:inherit;">
            <div style="background:white; border-radius:12px; overflow:hidden; box-shadow:0 4px 8px rgba(0,0,0,0.1); transition:transform 0.3s;">
                <img src="assets/img/primaria.jpg" alt="Nivel Primaria" style="width:100%; height:180px; object-fit:cover;">
                <div style="padding:20px; text-align:center;">
                    <h3 style="margin:0; color:#0074E4;">Nivel Primaria</h3>
                </div>
            </div>
        </a>

        <!-- Sección Secundaria -->
        <a href="secundaria.php" style="text-decoration:none; color:inherit;">
            <div style="background:white; border-radius:12px; overflow:hidden; box-shadow:0 4px 8px rgba(0,0,0,0.1); transition:transform 0.3s;">
                <img src="assets/img/secundaria.jpg" alt="Nivel Secundaria" style="width:100%; height:180px; object-fit:cover;">
                <div style="padding:20px; text-align:center;">
                    <h3 style="margin:0; color:#0074E4;">Nivel Secundaria</h3>
                </div>
            </div>
        </a>

    </div>
</main>

<?php include 'includes/footer.php'; ?>
