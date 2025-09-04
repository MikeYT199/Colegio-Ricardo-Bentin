<?php include 'includes/header.php'; ?>

<main style="padding:40px; background:#f9f9f9; min-height:100vh;">
    <h2 style="text-align:center; color:#0074E4; margin-bottom:40px;">
        Actividades
    </h2>

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:30px; max-width:1000px; margin:auto;">

        <!-- Actividad 1 -->
        <div style="background:white; border-radius:12px; overflow:hidden; box-shadow:0 4px 8px rgba(0,0,0,0.1); transition:transform 0.3s;">
            <img src="assets/img/deportes.jpg" alt="Deportes" style="width:100%; height:180px; object-fit:cover;">
            <div style="padding:20px; text-align:center;">
                <h3 style="margin:0; color:#0074E4;">Deportes</h3>
                <p style="margin-top:10px; color:#333;">Fomentamos el trabajo en equipo y la disciplina a través de diversas disciplinas deportivas.</p>
            </div>
        </div>

        <!-- Actividad 2 -->
        <div style="background:white; border-radius:12px; overflow:hidden; box-shadow:0 4px 8px rgba(0,0,0,0.1); transition:transform 0.3s;">
            <img src="assets/img/cultura.jpg" alt="Cultura" style="width:100%; height:180px; object-fit:cover;">
            <div style="padding:20px; text-align:center;">
                <h3 style="margin:0; color:#0074E4;">Actividades Culturales</h3>
                <p style="margin-top:10px; color:#333;">Promovemos el arte, la música y el teatro para fortalecer la creatividad de nuestros estudiantes.</p>
            </div>
        </div>

        <!-- Actividad 3 -->
        <div style="background:white; border-radius:12px; overflow:hidden; box-shadow:0 4px 8px rgba(0,0,0,0.1); transition:transform 0.3s;">
            <img src="assets/img/excursion.jpg" alt="Excursiones" style="width:100%; height:180px; object-fit:cover;">
            <div style="padding:20px; text-align:center;">
                <h3 style="margin:0; color:#0074E4;">Excursiones</h3>
                <p style="margin-top:10px; color:#333;">Organizamos salidas educativas y recreativas que refuerzan el aprendizaje vivencial.</p>
            </div>
        </div>

    </div>
</main>

<?php include 'includes/footer.php'; ?>
