<?php
session_start();
?>
<?php include 'includes/header.php'; ?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ricardo bentin Grande - Página Principal</title>
  <link rel="icon" href="assets/img/icom.ico" type="image/x-icon">
  <link rel="stylesheet" href="assets/css/style.css">
  <!-- Bootstrap CDN para diseño rápido -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Contenido Principal -->
 <!-- Contenido Principal -->
<div class="container mt-5 pt-5">

  <!-- Nombre del Año -->
  <section class="text-center my-4">
    <h2 class="fw-bold text-primary">“Año de la Recuperación y Consolidación de la Economía Peruana - 2025”</h2>
  </section>

<!-- Slider -->
<section style="max-width: 800px; margin: auto; text-align: center;">
  <div class="slider-container" style="position: relative;">

    <!-- Imagen -->
    <img id="slider-img" src="assets/img/slide1.jpg" alt="Vista del colegio"
      style="width: 100%; height: 400px; object-fit: cover; border-radius: 10px;">

    <!-- Botón Anterior -->
    <button id="prev" style="
      position: absolute; 
      top: 50%; 
      left: 10px; 
      transform: translateY(-50%); 
      background: rgba(0,0,0,0.5); 
      color: white; 
      border: none; 
      padding: 10px; 
      border-radius: 50%; 
      cursor: pointer;">&#10094;</button>

    <!-- Botón Siguiente -->
    <button id="next" style="
      position: absolute; 
      top: 50%; 
      right: 10px; 
      transform: translateY(-50%); 
      background: rgba(0,0,0,0.5); 
      color: white; 
      border: none; 
      padding: 10px; 
      border-radius: 50%; 
      cursor: pointer;">&#10095;</button>

  </div>
</section>

<script>
  // Lista de imágenes
  const imagenes = [
    "assets/img/slide1.jpg",
    "assets/img/slide2.jpg",
    "assets/img/slide3.jpg"
  ];

  let index = 0;
  const imgElement = document.getElementById("slider-img");

  // Cambiar automáticamente cada 3 segundos
  let autoSlide = setInterval(nextImage, 3000);

  function showImage(i) {
    index = (i + imagenes.length) % imagenes.length;
    imgElement.src = imagenes[index];
  }

  function nextImage() {
    showImage(index + 1);
  }

  function prevImage() {
    showImage(index - 1);
  }

  // Eventos botones
  document.getElementById("next").addEventListener("click", () => {
    nextImage();
    resetAutoSlide();
  });

  document.getElementById("prev").addEventListener("click", () => {
    prevImage();
    resetAutoSlide();
  });

  // Reinicia el autoSlide cuando el usuario hace click
  function resetAutoSlide() {
    clearInterval(autoSlide);
    autoSlide = setInterval(nextImage, 3000);
  }
</script>





  <!-- Charlas -->
  <section class="my-5">
    <h3 class="text-center text-primary fw-bold mb-4">Charlas y Actividades</h3>
    <div class="row mb-4">
      <div class="col-md-6">
        <img src="assets/img/siu.png" class="img-fluid rounded shadow" alt="Charla 1">
      </div>
      <div class="col-md-6 d-flex align-items-center">
        <p class="lead">Charla sobre innovación educativa y participación de los estudiantes en proyectos académicos.</p>
      </div>
    </div>
    <div class="row mb-4 flex-row-reverse">
      <div class="col-md-6">
        <img src="assets/img/doce.png" class="img-fluid rounded shadow" alt="Charla 2">
      </div>
      <div class="col-md-6 d-flex align-items-center">
        <p class="lead">Taller de liderazgo juvenil, fomentando la responsabilidad y la solidaridad.</p>
      </div>
    </div>
  </section>

  <!-- Reseña -->
  <section class="my-5">
    <h3 class="text-center text-primary fw-bold mb-4">Reseña Histórica</h3>
    <div class="row">
      <div class="col-md-6">
        <img src="assets/img/slide2.jpg" class="img-fluid rounded shadow" alt="Reseña">
      </div>
      <div class="col-md-6 d-flex align-items-center">
        <p class="lead">La Institución Educativa Ricardo Bentin Grande se fundó con el propósito de brindar
        educación de calidad, fomentando valores, cultura y excelencia académica.</p>
      </div>
    </div>
  </section>

  <!-- Misión y Visión -->
  <section class="my-5">
    <h3 class="text-center text-primary fw-bold mb-4">Misión y Visión</h3>
    <div class="row">
      <div class="col-md-6">
        <h4 class="fw-bold">Misión</h4>
        <p>Formar estudiantes íntegros, con valores sólidos, competencias académicas y capacidad crítica,
        para contribuir al desarrollo de la sociedad.</p>
      </div>
      <div class="col-md-6">
        <h4 class="fw-bold">Visión</h4>
        <p>Ser una institución líder en educación, reconocida por su excelencia, innovación pedagógica
        y compromiso con la comunidad.</p>
      </div>
    </div>
  </section>

  <!-- Foto al final -->
  <section class="text-center my-5">
    <img src="assets/img/slide3.jpg" class="img-fluid rounded shadow-lg" alt="Foto final">
  </section>
</div>

</body>
</html>


<?php include 'includes/footer.php'; ?>
